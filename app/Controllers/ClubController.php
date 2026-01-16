<?php
namespace App\Controllers;

use App\Database\Database;

class ClubController extends Controller
{
    public function show()
    {
        $terrainId = $_GET['id'] ?? null;
        
        if (!$terrainId) {
            $this->redirect('/search');
            return;
        }

        try {
            // Récupérer les informations du terrain depuis la base de données
            // Utiliser SELECT * pour récupérer toutes les colonnes disponibles
            $terrain = Database::fetchOne(
                "SELECT * FROM terrains WHERE id = :id",
                ['id' => $terrainId]
            );
            
            // Normaliser les valeurs pour s'assurer qu'elles ne sont pas NULL
            // Utiliser nom_gerant au lieu de gerant selon le schéma de la base de données
            if ($terrain) {
                $terrain['surface'] = isset($terrain['surface']) && $terrain['surface'] !== null ? trim($terrain['surface']) : '';
                $terrain['nom_gerant'] = isset($terrain['nom_gerant']) && $terrain['nom_gerant'] !== null ? trim($terrain['nom_gerant']) : '';
                $terrain['telephone'] = isset($terrain['telephone']) && $terrain['telephone'] !== null ? trim($terrain['telephone']) : '';
            }

            if (!$terrain) {
                $this->view('club/show', [
                    'error' => 'Terrain non trouvé.'
                ]);
                return;
            }

            // Récupérer le prix selon le type de sport
            $prix = $terrain['prix'] ?? null;
            $typeNormalise = strtolower($terrain['type'] ?? '');
            if ($typeNormalise === 'tennis' && isset($terrain['prix_tennis'])) {
                $prix = $terrain['prix_tennis'];
            } elseif ($typeNormalise === 'padel' && isset($terrain['prix_paddle'])) {
                $prix = $terrain['prix_paddle'];
            } elseif (($typeNormalise === 'ping pong' || $typeNormalise === 'pingpong') && isset($terrain['prix_pingpong'])) {
                $prix = $terrain['prix_pingpong'];
            } elseif (($typeNormalise === 'football' || $typeNormalise === 'foot') && isset($terrain['prix_foot'])) {
                $prix = $terrain['prix_foot'];
            } elseif ($typeNormalise === 'badminton' && isset($terrain['prix_badminton'])) {
                $prix = $terrain['prix_badminton'];
            }

            // Parser les jours disponibles
            $joursDispos = [];
            if (!empty($terrain['jours_dispos'])) {
                $joursDispos = json_decode($terrain['jours_dispos'], true) ?? [];
            }

            // Générer le calendrier pour les 7 prochains jours (filtré selon les jours disponibles)
            $calendar = $this->generateCalendar($joursDispos);

            // Préparer les données pour la vue
            $club = [
                'id' => $terrain['id'],
                'name' => $terrain['nom'],
                'address' => $terrain['adresse'],
                'rating' => '4.5 (12 avis)', // Par défaut, peut être ajouté plus tard
                'image_hero' => $terrain['photo'] ?? 'https://images.unsplash.com/photo-1626202266854-47f98e64c235?q=80&w=1000&auto=format&fit=crop',
                'type' => $terrain['type'],
                'prix' => $prix,
                'is_indoor' => $terrain['is_indoor'] ?? false,
                'heure_ouverture' => $terrain['heure_ouverture'] ?? null,
                'heure_fermeture' => $terrain['heure_fermeture'] ?? null,
                'jours_dispos' => $joursDispos,
                'surface' => isset($terrain['surface']) && $terrain['surface'] !== '' ? trim($terrain['surface']) : null,
                'telephone' => isset($terrain['telephone']) && $terrain['telephone'] !== '' ? trim($terrain['telephone']) : null,
                'gerant' => isset($terrain['nom_gerant']) && $terrain['nom_gerant'] !== '' ? trim($terrain['nom_gerant']) : null
            ];
            
            // Debug: vérifier que les données sont bien récupérées
            error_log('Données terrain récupérées: ' . json_encode([
                'surface' => $club['surface'],
                'telephone' => $club['telephone'],
                'gerant' => $club['gerant'],
                'nom_gerant_db' => $terrain['nom_gerant'] ?? 'non défini'
            ]));

            // Récupérer les réservations existantes pour ce terrain
            $reservations = [];
            try {
                $reservationsData = Database::fetchAll(
                    "SELECT heure_debut, heure_fin, status 
                     FROM reservations 
                     WHERE terrain_id = :terrain_id 
                     AND status != 'annulee'
                     AND heure_debut >= NOW()",
                    ['terrain_id' => $terrainId]
                );
                
                foreach ($reservationsData as $res) {
                    $reservations[] = [
                        'heure_debut' => $res['heure_debut'],
                        'heure_fin' => $res['heure_fin'],
                        'status' => $res['status']
                    ];
                }
            } catch (\Exception $e) {
                // Si la table n'existe pas ou erreur, on continue sans réservations
                error_log('Erreur récupération réservations: ' . $e->getMessage());
            }

            // Générer les créneaux disponibles selon les jours et horaires de la base de données
            $slots = $this->generateSlots($terrain, $prix, $joursDispos, $reservations);

            // Vérifier si l'utilisateur est un partenaire
            $isPartner = $this->isPartner();

            $this->view('club/show', [
                'club' => $club,
                'slots' => $slots,
                'calendar' => $calendar,
                'terrain' => $terrain,
                'isPartner' => $isPartner,
                'reservations' => $reservations
            ]);
        } catch (\Exception $e) {
            $this->view('club/show', [
                'error' => 'Erreur lors du chargement du terrain : ' . $e->getMessage()
            ]);
        }
    }

    private function generateCalendar($joursDispos = [])
    {
        $calendar = [];
        $today = new \DateTime();
        
        // Mapper les jours en français vers les indices PHP (0=dimanche, 1=lundi, etc.)
        $joursMapping = [
            'dimanche' => 0,
            'lundi' => 1,
            'mardi' => 2,
            'mercredi' => 3,
            'jeudi' => 4,
            'vendredi' => 5,
            'samedi' => 6
        ];
        
        // Convertir les jours disponibles en indices
        $joursDisposIndices = [];
        foreach ($joursDispos as $jour) {
            $jourLower = strtolower($jour);
            if (isset($joursMapping[$jourLower])) {
                $joursDisposIndices[] = $joursMapping[$jourLower];
            }
        }
        
        // Si aucun jour n'est défini, afficher tous les jours
        $afficherTousLesJours = empty($joursDisposIndices);
        
        for ($i = 0; $i < 7; $i++) {
            $date = clone $today;
            $date->modify("+{$i} days");
            
            $jourIndex = (int)$date->format('w');
            $estDisponible = $afficherTousLesJours || in_array($jourIndex, $joursDisposIndices);
            
            $joursFr = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
            $moisFr = ['', 'Jan.', 'Fév.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];
            
            $calendar[] = [
                'day' => $joursFr[$jourIndex],
                'date' => $date->format('d'),
                'month' => $moisFr[(int)$date->format('n')],
                'active' => $i === 0 && $estDisponible,
                'date_full' => $date->format('Y-m-d'),
                'disponible' => $estDisponible,
                'jour_index' => $jourIndex
            ];
        }
        
        return $calendar;
    }

    private function generateSlots($terrain, $prix, $joursDispos = [], $reservations = [])
    {
        // Générer des créneaux basés sur les disponibilités de la base de données
        $slots = [];
        
        // Vérifier que les horaires sont définis dans la base de données
        if (empty($terrain['heure_ouverture']) || empty($terrain['heure_fermeture'])) {
            // Si pas d'horaires définis, retourner un tableau vide
            return [];
        }

        // Parser les heures d'ouverture et de fermeture depuis la base de données
        $heureOuvertureStr = $terrain['heure_ouverture'];
        $heureFermetureStr = $terrain['heure_fermeture'];
        
        // Convertir les heures en timestamps pour générer les créneaux
        $heureOuverture = strtotime($heureOuvertureStr);
        $heureFermeture = strtotime($heureFermetureStr);
        
        // Vérifier que les heures sont valides
        if ($heureOuverture === false || $heureFermeture === false) {
            return [];
        }
        
        // Vérifier que l'heure de fermeture est après l'heure d'ouverture
        if ($heureFermeture <= $heureOuverture) {
            return [];
        }

        // Générer des créneaux toutes les heures entre ouverture et fermeture
        // Ces créneaux seront filtrés côté client selon la date sélectionnée et les réservations
        $currentHour = $heureOuverture;
        $index = 0;
        
        while ($currentHour < $heureFermeture) {
            $heureDebut = date('H:i', $currentHour);
            $heureFin = date('H:i', $currentHour + 3600); // +1h
            
            // Vérifier que l'heure de fin ne dépasse pas l'heure de fermeture
            if ($currentHour + 3600 > $heureFermeture) {
                break;
            }
            
            $slots[] = [
                'image' => $terrain['photo'] ?? 'https://images.unsplash.com/photo-1626202266854-47f98e64c235?q=80&w=400&auto=format&fit=crop',
                'title' => $terrain['type'] . ($terrain['is_indoor'] ? ' • Intérieur' : ' • Extérieur') . ' - ' . $heureDebut . ' à ' . $heureFin,
                'price' => $prix ?? 0,
                'currency' => '€',
                'duration' => 60,
                'heure_debut' => $heureDebut,
                'heure_fin' => $heureFin,
                'index' => $index++,
                // Ajouter les informations de disponibilité depuis la base de données
                'jours_dispos' => $joursDispos,
                'heure_ouverture' => $heureOuvertureStr,
                'heure_fermeture' => $heureFermetureStr
            ];
            
            $currentHour += 3600; // +1h
        }
        
        return $slots;
    }
}


