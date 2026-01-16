<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\MeetField;

$user = MeetField::getUserProfile();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte - MeetField</title>
    <link rel="stylesheet" href="/assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-white">

    <header class="account-header">
        <div class="container header-flex-account">
            <a href="index.php" class="logo-account">
                <img src="assets/img/generated-image-removebg-preview.png" alt="Logo">
                <span class="logo-text">MeetField</span>
            </a>

            <div class="header-slogan">
                <span class="text-blue">Réservez le lieu,</span> <span class="text-yellow">vivez le match</span>
            </div>

            <div class="header-right-account">
                <a href="#" class="btn-outline-oval">Ajouter votre club</a>
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20">
            </div>
        </div>
    </header>

    <div class="container account-layout">
        
        <div class="account-left">
            <h1>Salut, <span class="text-yellow"><?= $user['firstname'] ?> !</span></h1>
            
            <div class="mascot-wrapper">
                <img src="assets/img/account.png" alt="Mascotte ID" class="mascot-img">
            </div>
        </div>

        <div class="account-right">
            
            <h2 class="section-title">Informations personnelles</h2>
            <form class="info-grid">
                <input type="text" class="input-yellow" value="" placeholder="Nom">
                <input type="text" class="input-yellow" value="" placeholder="Prénom">
                <input type="text" class="input-yellow" value="" placeholder="Email">
                <input type="text" class="input-yellow" value="" placeholder="Téléphone">
            </form>

            <h2 class="section-title mt-large">Réservations</h2>
            
            <div class="tabs-account">
                <div class="tab-item active">A venir</div>
                <div class="tab-item">Passées</div>
            </div>
            
            <div class="reservations-list">
                <div class="reservation-card-empty"></div>
                <div class="reservation-card-empty"></div>
                <div class="reservation-card-empty"></div>
            </div>

        </div>
    </div>

</body>
</html>