<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\MeetField;

// 1. Récupération de l'ID (par défaut 1 si non spécifié)
$clubId = $_GET['id'] ?? 1;

// 2. Appel à la "BDD"
$club = MeetField::getClubDetails($clubId);
$slots = MeetField::getClubSlots($clubId);
$calendar = MeetField::getCalendar();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $club['name'] ?> - MeetField</title>
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-white">

    <header class="compact-header">
        <div class="container-fluid header-flex">
            <div class="header-left">
                <a href="index.php" class="logo-mini">
                    <img src="assets/img/generated-image-removebg-preview.png" alt="Logo">
                </a>
            </div>
            <div class="header-right">
                <a href="#" class="btn-outline-rounded">Ajouter votre club</a>
                <a href="#" class="btn-primary-rounded">Mon compte</a>
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20" class="flag">
            </div>
        </div>
    </header>

    <div class="container club-container">
        
        <div class="club-hero-grid">
            <div class="club-info-block">
                <h1><?= $club['name'] ?></h1>
                <p class="club-address"><?= $club['address'] ?></p>
                <div class="club-rating">
                    <i class="fa-solid fa-star text-yellow"></i> 
                    <span><?= $club['rating'] ?></span>
                    <a href="#" class="link-reviews">voir les avis</a>
                </div>
                <div class="map-placeholder-box"></div>
            </div>

            <div class="club-image-block">
                <img src="<?= $club['image_hero'] ?>" alt="<?= $club['name'] ?>">
            </div>
        </div>

        <div class="club-content-grid">
            
            <div class="sidebar-sports">
                <h3>Sport(s) disponible(s) dans le centre</h3>
                <div class="sports-mini-grid">
                    <?php foreach($club['sports'] as $sport): ?>
                    <div class="sport-mini-item">
                        <img src="<?= $sport['icon'] ?>" alt="<?= $sport['name'] ?>">
                        <span><?= $sport['name'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="main-slots-area">
                
                <h2>Calendrier et disponibilité(s)</h2>
                
                <div class="calendar-wrapper">
                    <div class="calendar-row">
                        <?php foreach($calendar as $day): ?>
                        <div class="calendar-day <?= $day['active'] ? 'active' : '' ?>">
                            <span class="day-name"><?= $day['day'] ?></span>
                            <div class="day-circle"><?= $day['date'] ?></div>
                            <span class="month-name"><?= $day['month'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="action-buttons-row">
                    <button class="btn-large-purple">Tous les créneaux disponibles</button>
                    <button class="btn-outline-time">23:00</button>
                </div>

                <div class="slots-list">
                    <?php foreach($slots as $slot): ?>
                    <div class="slot-card">
                        <div class="slot-img">
                            <img src="<?= $slot['image'] ?>" alt="Terrain">
                        </div>
                        <div class="slot-details">
                            <h4><?= $slot['title'] ?></h4>
                            </div>
                        <div class="slot-action">
                            <div class="price"><?= number_format($slot['price'], 2, ',', ' ') ?> <?= $slot['currency'] ?></div>
                            <button class="btn-book">Réservé</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </div>

</body>
</html>