<?php
namespace App\Controllers;

use App\Database\Database;

class ReservationController extends Controller
{
    public function create()
    {
        // Définir le header JSON dès le début
        header('Content-Type: application/json');
        
        // Démarrer la session si elle n'est pas déjà démarrée
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si l'utilisateur est connecté (utiliser user_id comme dans le reste de l'application)
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vous devez être connecté pour réserver.']);
            exit;
        }

        $userId = $_SESSION['user_id'];

        // Récupérer les données JSON (Car $_POST est vide avec fetch + application/json)
        $inputJSON = file_get_contents('php://input');
        $data = json_decode($inputJSON, true);
        
        // Vérifier si le JSON est valide
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['success' => false, 'message' => 'Données JSON invalides.']);
            exit;
        }

        // Vérification des champs obligatoires
        if (!isset($data['terrain_id'], $data['date'], $data['heure_debut'], $data['heure_fin'])) {
            echo json_encode([
                'success' => false, 
                'message' => 'Données incomplètes.',
                'debug' => [
                    'terrain_id' => $data['terrain_id'] ?? null,
                    'date' => $data['date'] ?? null,
                    'heure_debut' => $data['heure_debut'] ?? null,
                    'heure_fin' => $data['heure_fin'] ?? null
                ]
            ]);
            exit;
        }

        $terrainId = (int)$data['terrain_id'];
        $date = $data['date']; // Format YYYY-MM-DD
        $heureDebut = $data['heure_debut']; // Format HH:MM
        $heureFin = $data['heure_fin'];     // Format HH:MM

        // Créer les timestamps complets pour la base de données
        // Attention : Ton front envoie l'heure (ex: "10:00") séparée de la date.
        // Il faut les assembler pour créer un DATETIME ou TIMESTAMP complet.
        $debutComplet = $date . ' ' . $heureDebut . ':00';
        $finComplet   = $date . ' ' . $heureFin . ':00';

        try {
            // 3. Vérifier les chevauchements (Contrainte Cahier des charges : "Une réservation ne peut pas chevaucher une autre" )
            // On cherche s'il existe DÉJÀ une réservation validée sur ce créneau pour ce terrain
            $sqlConflict = "SELECT COUNT(*) as count 
                            FROM reservations 
                            WHERE terrain_id = :tid 
                            AND status != 'annulee'
                            AND (
                                (heure_debut < :fin AND heure_fin > :debut) -- Chevauchement classique
                            )";
            
            $conflict = Database::fetchOne($sqlConflict, [
                'tid' => $terrainId,
                'debut' => $debutComplet,
                'fin' => $finComplet
            ]);

            if ($conflict && $conflict['count'] > 0) {
                echo json_encode(['success' => false, 'message' => 'Ce créneau est déjà réservé.']);
                exit;
            }

            // Insérer la réservation
            $sqlInsert = "INSERT INTO reservations (user_id, terrain_id, heure_debut, heure_fin, prix, status) 
                          VALUES (:uid, :tid, :debut, :fin, :prix, 'confirmee')";

            Database::execute($sqlInsert, [
                'uid'   => $userId,
                'tid'   => $terrainId,
                'debut' => $debutComplet,
                'fin'   => $finComplet,
                'prix'  => $data['prix'] ?? 0
            ]);

            // Répondre Succès
            echo json_encode([
                'success' => true,
                'message' => 'Réservation effectuée avec succès !'
            ]);

        } catch (\Exception $e) {
            // Log l'erreur pour le débogage
            error_log('Erreur réservation: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            echo json_encode([
                'success' => false, 
                'message' => 'Erreur lors de la réservation : ' . $e->getMessage()
            ]);
        }
        exit;
    }
}