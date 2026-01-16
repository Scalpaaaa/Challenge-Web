<?php
namespace App\Controllers;

use App\Database\Database;

class AccountController extends Controller
{
    public function index()
    {
        // Démarrer la session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            // Rediriger vers la page de connexion si non connecté
            $this->redirect('/login');
            return;
        }

        // Récupérer les informations de l'utilisateur
        try {
            $user = Database::fetchOne(
                "SELECT id, email, firstname, lastname, phone, roles FROM users WHERE id = :id",
                ['id' => $_SESSION['user_id']]
            );

            if (!$user) {
                // Si l'utilisateur n'existe plus, détruire la session et rediriger
                session_destroy();
                $this->redirect('/login');
                return;
            }

            // Décoder les rôles JSON
            $roles = json_decode($user['roles'] ?? '[]', true) ?? [];
            $isPartner = in_array('ROLE_PARTNER', $roles);

            // Récupérer les réservations de l'utilisateur
            $reservationsUpcoming = [];
            $reservationsPast = [];
            
            try {
                // Réservations à venir
                $reservationsUpcomingData = Database::fetchAll(
                    "SELECT r.id, r.heure_debut, r.heure_fin, r.prix, r.status,
                            t.nom as terrain_nom, t.type as terrain_type, t.adresse as terrain_adresse, t.photo as terrain_photo
                     FROM reservations r
                     INNER JOIN terrains t ON r.terrain_id = t.id
                     WHERE r.user_id = :user_id 
                     AND r.status != 'annulee'
                     AND r.heure_debut >= NOW()
                     ORDER BY r.heure_debut ASC",
                    ['user_id' => $_SESSION['user_id']]
                );
                
                foreach ($reservationsUpcomingData as $res) {
                    $reservationsUpcoming[] = [
                        'id' => $res['id'],
                        'terrain_nom' => $res['terrain_nom'],
                        'terrain_type' => $res['terrain_type'],
                        'terrain_adresse' => $res['terrain_adresse'],
                        'terrain_photo' => $res['terrain_photo'],
                        'heure_debut' => $res['heure_debut'],
                        'heure_fin' => $res['heure_fin'],
                        'prix' => $res['prix'],
                        'status' => $res['status']
                    ];
                }
                
                // Réservations passées
                $reservationsPastData = Database::fetchAll(
                    "SELECT r.id, r.heure_debut, r.heure_fin, r.prix, r.status,
                            t.nom as terrain_nom, t.type as terrain_type, t.adresse as terrain_adresse, t.photo as terrain_photo
                     FROM reservations r
                     INNER JOIN terrains t ON r.terrain_id = t.id
                     WHERE r.user_id = :user_id 
                     AND r.status != 'annulee'
                     AND r.heure_debut < NOW()
                     ORDER BY r.heure_debut DESC
                     LIMIT 10",
                    ['user_id' => $_SESSION['user_id']]
                );
                
                foreach ($reservationsPastData as $res) {
                    $reservationsPast[] = [
                        'id' => $res['id'],
                        'terrain_nom' => $res['terrain_nom'],
                        'terrain_type' => $res['terrain_type'],
                        'terrain_adresse' => $res['terrain_adresse'],
                        'terrain_photo' => $res['terrain_photo'],
                        'heure_debut' => $res['heure_debut'],
                        'heure_fin' => $res['heure_fin'],
                        'prix' => $res['prix'],
                        'status' => $res['status']
                    ];
                }
            } catch (\Exception $e) {
                // Si la table n'existe pas ou erreur, on continue sans réservations
                error_log('Erreur récupération réservations: ' . $e->getMessage());
            }

            $this->view('account/index', [
                'user' => $user,
                'isPartner' => $isPartner,
                'reservationsUpcoming' => $reservationsUpcoming,
                'reservationsPast' => $reservationsPast
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, rediriger vers la connexion
            $this->redirect('/login');
        }
    }
}


