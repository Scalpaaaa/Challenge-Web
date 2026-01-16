<?php
namespace App\Controllers;

use App\Database\Database;

class SearchController extends Controller
{
    public function results()
    {
        // Récupérer les paramètres de recherche
        $city = trim($_GET['city'] ?? '');
        $sport = trim($_GET['sport'] ?? 'Tennis');
        $date = $_GET['date'] ?? date('Y-m-d');
        $time = $_GET['time'] ?? '10:00';

        // Construire la requête SQL pour filtrer les terrains
        $whereConditions = [];
        $params = [];

        // Filtrer par type de sport
        if (!empty($sport)) {
            $whereConditions[] = "LOWER(type) = LOWER(:sport)";
            $params['sport'] = $sport;
        }

        // Filtrer par ville (recherche dans l'adresse)
        if (!empty($city)) {
            $whereConditions[] = "LOWER(adresse) LIKE LOWER(:city)";
            $params['city'] = "%{$city}%";
        }

        // Construire la requête complète
        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
        
        try {
            // Récupérer les terrains correspondants
            $sql = "SELECT * FROM terrains {$whereClause} ORDER BY nom ASC";
            $terrains = Database::fetchAll($sql, $params);

            // Vérifier la disponibilité pour chaque terrain (vérifier les réservations)
            $terrainsDisponibles = [];
            
            // Construire le timestamp de début et de fin pour la recherche
            $datetimeDebut = $date . ' ' . $time . ':00';
            // Supposons une durée de réservation d'1h30 par défaut
            $datetimeFin = date('Y-m-d H:i:s', strtotime($datetimeDebut . ' +90 minutes'));
            
            // Récupérer le jour de la semaine pour la date recherchée
            $jourSemaine = strtolower(date('l', strtotime($date)));
            // Convertir en français
            $joursFr = [
                'monday' => 'lundi',
                'tuesday' => 'mardi',
                'wednesday' => 'mercredi',
                'thursday' => 'jeudi',
                'friday' => 'vendredi',
                'saturday' => 'samedi',
                'sunday' => 'dimanche'
            ];
            $jourSemaineFr = $joursFr[$jourSemaine] ?? $jourSemaine;
            
            foreach ($terrains as $terrain) {
                $terrainDisponible = true;
                
                // Vérifier les disponibilités (jours de la semaine et horaires)
                // Utiliser les colonnes jours_dispos, heure_ouverture et heure_fermeture
                if (!empty($terrain['jours_dispos'])) {
                    $joursDispos = json_decode($terrain['jours_dispos'], true);
                    if ($joursDispos && is_array($joursDispos)) {
                        // Vérifier si le jour recherché est dans les jours disponibles
                        $jourTrouve = false;
                        foreach ($joursDispos as $jour) {
                            if (strtolower($jour) === $jourSemaineFr) {
                                $jourTrouve = true;
                                break;
                            }
                        }
                        
                        if (!$jourTrouve) {
                            $terrainDisponible = false;
                        } else {
                            // Vérifier que l'heure recherchée est dans les horaires d'ouverture
                            if (!empty($terrain['heure_ouverture']) && !empty($terrain['heure_fermeture'])) {
                                $heureRecherchee = strtotime($time);
                                $heureOuverture = strtotime($terrain['heure_ouverture']);
                                $heureFermeture = strtotime($terrain['heure_fermeture']);
                                
                                if ($heureRecherchee < $heureOuverture || $heureRecherchee >= $heureFermeture) {
                                    $terrainDisponible = false;
                                }
                            }
                        }
                    }
                }
                // Si aucune disponibilité n'est définie, on considère le terrain comme disponible
                
                // Vérifier si le terrain est déjà réservé à cette date/heure
                if ($terrainDisponible) {
                    try {
                        $reservation = Database::fetchOne(
                            "SELECT id FROM reservations 
                             WHERE terrain_id = :terrain_id 
                             AND status != 'annulee'
                             AND (
                                 (heure_debut <= :datetime_debut AND heure_fin > :datetime_debut)
                                 OR (heure_debut < :datetime_fin AND heure_fin >= :datetime_fin)
                                 OR (heure_debut >= :datetime_debut AND heure_fin <= :datetime_fin)
                             )",
                            [
                                'terrain_id' => $terrain['id'],
                                'datetime_debut' => $datetimeDebut,
                                'datetime_fin' => $datetimeFin
                            ]
                        );
                        
                        // Si pas de réservation qui chevauche, le terrain est disponible
                        if (!$reservation) {
                            $terrainsDisponibles[] = $terrain;
                        }
                    } catch (\Exception $e) {
                        // Si la table reservations n'existe pas, on ajoute quand même le terrain
                        $terrainsDisponibles[] = $terrain;
                    }
                }
            }

            // Vérifier si l'utilisateur est un partenaire
            $isPartner = $this->isPartner();

            // Passer les données à la vue
            $this->view('search/results', [
                'terrains' => $terrainsDisponibles,
                'searchParams' => [
                    'city' => $city,
                    'sport' => $sport,
                    'date' => $date,
                    'time' => $time
                ],
                'totalResults' => count($terrainsDisponibles),
                'isPartner' => $isPartner
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, afficher la page avec une liste vide
            $this->view('search/results', [
                'terrains' => [],
                'searchParams' => [
                    'city' => $city,
                    'sport' => $sport,
                    'date' => $date,
                    'time' => $time
                ],
                'totalResults' => 0,
                'error' => 'Erreur lors de la recherche'
            ]);
        }
    }
}


