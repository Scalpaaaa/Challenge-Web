<?php
namespace App;

class MeetField
{
    /**
     * Retourne les statistiques pour la section "Chiffres clés" (Page Accueil)
     */
    public static function getStats()
    {
        return [
            ['icon' => '🏠', 'value' => '3000', 'label' => 'clubs partenaires'],
            ['icon' => '🏆', 'value' => '250 000', 'label' => 'joueurs'],
            ['icon' => '💶', 'value' => '6.3 Millions d\'€', 'label' => 'reversés aux clubs'],
            ['icon' => '⭐', 'value' => '4.8/5', 'label' => 'Noté sur Google'],
        ];
    }

    /**
     * Retourne la liste des sports (Page Accueil)
     */
    public static function getSports()
    {
        return [
            ['name' => 'Tennis', 'emoji' => '🎾', 'bg' => 'bg-purple-100'],
            ['name' => 'Ping Pong', 'emoji' => '🏓', 'bg' => 'bg-orange-100'],
            ['name' => 'Badminton', 'emoji' => '🏸', 'bg' => 'bg-yellow-100'],
            ['name' => 'Football', 'emoji' => '⚽', 'bg' => 'bg-blue-100'],
        ];
    }

    /**
     * SIMULATION BDD : Récupère les détails d'un club par son ID (Page Club)
     */
    public static function getClubDetails($id)
    {
        return [
            'id' => 1,
            'name' => 'Forest Hill Aquaboulevard De Paris',
            'address' => '4-6 Rue Louis Armand 75015 Paris',
            'rating' => '3,7 (820 avis)',
            'image_hero' => 'https://images.unsplash.com/photo-1626202266854-47f98e64c235?q=80&w=1000&auto=format&fit=crop',
            'sports' => [
                ['name' => 'Tennis', 'icon' => 'assets/img/generated-image (1)-Photoroom.png'],
                ['name' => 'Ping Pong', 'icon' => 'Assets/img/generated-image (2)-Photoroom.png'],
                ['name' => 'Padel', 'icon' => 'Assets/img/generated-image (3)-Photoroom.png']
            ]
        ];
    }

    /**
     * SIMULATION BDD : Récupère les créneaux disponibles (Page Club)
     */
    public static function getClubSlots($clubId)
    {
        return [
            [
                'image' => 'https://images.unsplash.com/photo-1574966735238-0b5c907a1b02?q=80&w=400&auto=format&fit=crop',
                'title' => '2 places | Intérieur | Green Set - 60 min',
                'price' => 40.00,
                'currency' => '€'
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1622163642998-1ea36746b689?q=80&w=400&auto=format&fit=crop',
                'title' => '4 places | Padel Extérieur - 90 min',
                'price' => 52.00,
                'currency' => '€'
            ],
             [
                'image' => 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?q=80&w=400&auto=format&fit=crop',
                'title' => '2 places | Extérieur | Terre Battue - 60 min',
                'price' => 35.00,
                'currency' => '€'
            ]
        ];
    }

    /**
     * Génère un calendrier factice pour l'affichage (Page Club)
     */
    public static function getCalendar()
    {
        return [
            ['day' => 'Mardi', 'date' => '13', 'month' => 'Jan.', 'active' => true],
            ['day' => 'Mercredi', 'date' => '14', 'month' => 'Jan.', 'active' => false],
            ['day' => 'Jeudi', 'date' => '15', 'month' => 'Jan.', 'active' => false],
            ['day' => 'Vendredi', 'date' => '16', 'month' => 'Jan.', 'active' => false],
            ['day' => 'Samedi', 'date' => '17', 'month' => 'Jan.', 'active' => false],
            ['day' => 'Dimanche', 'date' => '18', 'month' => 'Jan.', 'active' => false],
             ['day' => 'Lundi', 'date' => '19', 'month' => 'Jan.', 'active' => false],
        ];
    }

    /**
     * SIMULATION BDD : Infos de l'utilisateur connecté (Page Compte)
     */
    public static function getUserProfile()
    {
        return [
            'firstname' => 'Prénom',
            'lastname'  => 'Nom',
            'email'     => 'mon.email@exemple.com',
            'phone'     => '06 12 34 56 78'
        ];
    }

} // <--- C'EST ICI QUE LA CLASSE SE FERME !