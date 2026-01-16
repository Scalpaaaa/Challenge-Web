<?php
namespace App\Controllers;

use App\Database\Database;

class PartnerController extends Controller
{
    public function index()
    {
        // Démarrer la session si elle n'est pas déjà démarrée
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }

        // Vérifier si l'utilisateur est un partner
        try {
            $user = Database::fetchOne(
                "SELECT roles FROM users WHERE id = :id",
                ['id' => $_SESSION['user_id']]
            );

            if (!$user) {
                $this->redirect('/login');
                return;
            }

            $roles = json_decode($user['roles'] ?? '[]', true) ?? [];
            $isPartner = in_array('ROLE_PARTNER', $roles);

            if (!$isPartner) {
                $this->view('partner/index', [
                    'error' => 'Vous devez être partenaire pour ajouter un terrain. Veuillez vous inscrire en tant que partenaire.'
                ]);
                return;
            }
        } catch (\Exception $e) {
            $this->view('partner/index', [
                'error' => 'Erreur lors de la vérification des droits.'
            ]);
            return;
        }

        // Si c'est une requête POST, traiter l'ajout du terrain
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->addTerrain();
            return;
        }

        // Sinon, afficher le formulaire
        $this->view('partner/index');
    }

    private function addTerrain()
    {
        // Récupérer les données du formulaire
        $nom = substr(trim($_POST['nom'] ?? ''), 0, 255);
        $type = substr(trim($_POST['type'] ?? ''), 0, 255);
        $surface = substr(trim($_POST['surface'] ?? ''), 0, 255);
        $prix = $_POST['prix'] ?? '';
        $adresse = substr(trim($_POST['adresse'] ?? ''), 0, 255);
        $telephone = substr(trim($_POST['telephone'] ?? ''), 0, 50);
        $gerant = substr(trim($_POST['gerant'] ?? ''), 0, 255);
        $couverture = isset($_POST['couverture']) ? (int)$_POST['couverture'] : 0;
        $photo = substr(trim($_POST['photo'] ?? ''), 0, 500); // URLs peuvent être longues, on limite à 500

        // Validation des longueurs de champs
        if (strlen($nom) > 255) {
            $this->view('partner/index', [
                'error' => 'Le nom du terrain est trop long (maximum 255 caractères).'
            ]);
            return;
        }
        
        if (strlen($adresse) > 255) {
            $this->view('partner/index', [
                'error' => 'L\'adresse est trop longue (maximum 255 caractères).'
            ]);
            return;
        }
        
        if (strlen($photo) > 500) {
            $this->view('partner/index', [
                'error' => 'L\'URL de la photo est trop longue (maximum 500 caractères).'
            ]);
            return;
        }

        // Validation des champs obligatoires
        if (empty($nom) || empty($type) || empty($adresse) || empty($prix)) {
            $this->view('partner/index', [
                'error' => 'Veuillez remplir tous les champs obligatoires (Nom, Type, Adresse, Taux horaire).'
            ]);
            return;
        }

        // Validation du prix
        $prix = floatval($prix);
        if ($prix <= 0) {
            $this->view('partner/index', [
                'error' => 'Le taux horaire doit être supérieur à 0.'
            ]);
            return;
        }

        // Récupérer les disponibilités
        $jours = $_POST['jours'] ?? [];
        $heureOuverture = $_POST['heure_ouverture'] ?? '';
        $heureFermeture = $_POST['heure_fermeture'] ?? '';

        // Validation des disponibilités
        if (empty($jours)) {
            $this->view('partner/index', [
                'error' => 'Veuillez sélectionner au moins un jour de disponibilité.'
            ]);
            return;
        }

        if (empty($heureOuverture) || empty($heureFermeture)) {
            $this->view('partner/index', [
                'error' => 'Veuillez renseigner les horaires d\'ouverture et de fermeture.'
            ]);
            return;
        }

        // Vérifier que l'heure de fermeture est après l'heure d'ouverture
        if ($heureFermeture <= $heureOuverture) {
            $this->view('partner/index', [
                'error' => 'L\'heure de fermeture doit être après l\'heure d\'ouverture.'
            ]);
            return;
        }

        try {
            // Déterminer la colonne de prix selon le type de sport
            $colonnePrix = null;
            $typeNormalise = strtolower($type);
            if ($typeNormalise === 'tennis') {
                $colonnePrix = 'prix_tennis';
            } elseif ($typeNormalise === 'padel') {
                $colonnePrix = 'prix_paddle';
            } elseif ($typeNormalise === 'ping pong' || $typeNormalise === 'pingpong') {
                $colonnePrix = 'prix_pingpong';
            } elseif ($typeNormalise === 'football' || $typeNormalise === 'foot') {
                $colonnePrix = 'prix_foot';
            } elseif ($typeNormalise === 'badminton') {
                $colonnePrix = 'prix_badminton';
            }

            // Préparer les colonnes et valeurs pour l'insertion
            $colonnes = ['nom', 'type', 'adresse', 'is_indoor'];
            $valeurs = [':nom', ':type', ':adresse', ':is_indoor'];
            $params = [
                'nom' => $nom,
                'type' => $type,
                'adresse' => $adresse,
                'is_indoor' => $couverture
            ];

            // Ajouter la colonne de prix correspondante
            if ($colonnePrix) {
                $colonnes[] = $colonnePrix;
                $valeurs[] = ":{$colonnePrix}";
                $params[$colonnePrix] = $prix;
            } else {
                // Si le type n'est pas reconnu, utiliser la colonne prix générique
                $colonnes[] = 'prix';
                $valeurs[] = ':prix';
                $params['prix'] = $prix;
            }

            // Ajouter la photo si fournie
            if (!empty($photo)) {
                $colonnes[] = 'photo';
                $valeurs[] = ':photo';
                $params['photo'] = $photo;
            }

            // Ajouter les jours disponibles en JSON
            $joursDispos = json_encode($jours);
            $colonnes[] = 'jours_dispos';
            $valeurs[] = ':jours_dispos';
            $params['jours_dispos'] = $joursDispos;

            // Ajouter les horaires
            $colonnes[] = 'heure_ouverture';
            $valeurs[] = ':heure_ouverture';
            $params['heure_ouverture'] = $heureOuverture;

            $colonnes[] = 'heure_fermeture';
            $valeurs[] = ':heure_fermeture';
            $params['heure_fermeture'] = $heureFermeture;

            // Ajouter surface, telephone, nom_gerant si fournis (selon le schéma de la BDD)
            if (!empty($surface)) {
                $colonnes[] = 'surface';
                $valeurs[] = ':surface';
                $params['surface'] = $surface;
            }
            if (!empty($telephone)) {
                $colonnes[] = 'telephone';
                $valeurs[] = ':telephone';
                $params['telephone'] = $telephone;
            }
            if (!empty($gerant)) {
                $colonnes[] = 'nom_gerant'; // Utiliser nom_gerant selon le schéma de la BDD
                $valeurs[] = ':nom_gerant';
                $params['nom_gerant'] = $gerant;
            }

            // Construire et exécuter la requête INSERT
            $sql = "INSERT INTO terrains (" . implode(', ', $colonnes) . ") 
                    VALUES (" . implode(', ', $valeurs) . ")
                    RETURNING id";
            
            $terrain = Database::fetchOne($sql, $params);

            if (!$terrain || !isset($terrain['id'])) {
                throw new \Exception('Impossible de récupérer l\'ID du terrain inséré.');
            }

            // Afficher le formulaire avec un message de succès
            $this->view('partner/index', [
                'success' => true,
                'terrainId' => $terrain['id'],
                'message' => 'Terrain ajouté avec succès !'
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, afficher le message
            $this->view('partner/index', [
                'error' => 'Erreur lors de l\'ajout du terrain : ' . $e->getMessage()
            ]);
        }
    }
}


