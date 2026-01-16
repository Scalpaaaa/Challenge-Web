<?php
require_once __DIR__ . '/vendor/autoload.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qui sommes-nous ? - MeetField</title>
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <a href="account.php" class="btn-primary-rounded">Mon compte</a>
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20">
            </div>
        </div>
    </header>

    <div class="container about-layout">
        
        <div class="about-text-column">
            
            <p class="intro-text">
                MeetField est une plateforme en ligne qui simplifie la réservation de terrains de sport et de salles pour tous vos moments importants, du match entre amis à la grande réception.
            </p>

            <div class="text-block">
                <h3 class="title-yellow">Qui est MeetField ?</h3>
                <p>MeetField est né d'une idée simple : rendre l'accès aux lieux de sport et d'événementiel plus fluide, plus transparent et plus convivial.<br>
                L'équipe rassemble des passionnés de sport, de tech et d'organisation d'événements qui veulent moderniser la façon dont on réserve un terrain ou une salle.</p>
            </div>

            <div class="text-block">
                <h3 class="title-yellow">Notre mission</h3>
                <p>La mission de MeetField est de connecter en quelques clics celles et ceux qui disposent d'espaces (clubs, complexes, salles privées) avec celles et ceux qui en ont besoin pour jouer, s'entraîner ou célébrer.<br>
                L'objectif est de faire gagner du temps à tout le monde : moins d'appels, moins d'emails, une réservation claire, confirmée et centralisée en ligne.</p>
            </div>

            <div class="text-block">
                <h3 class="title-yellow">Nos engagements</h3>
                <p>MeetField s'engage à mettre en avant des lieux sérieux, bien équipés et clairement présentés pour éviter les mauvaises surprises le jour J.<br>
                La plateforme valorise la proximité, la transparence des informations (disponibilités, équipements, conditions) et une communication directe entre organisateurs et gestionnaires d'espaces.</p>
            </div>

            <div class="text-block">
                <h3 class="title-yellow">Pourquoi le nom MeetField ?</h3>
                <p>Le nom MeetField symbolise la rencontre entre des personnes et des lieux : "Meet" pour le lien humain, "Field" pour tous les terrains et espaces que vous pouvez réserver.<br>
                Chaque réservation doit devenir un moment à part, que ce soit un match improvisé, un entraînement régulier ou un événement dont on se souvient longtemps.</p>
            </div>

        </div>

        <div class="about-visual-column">
            <div class="mascot-large-wrapper">
                 <img src="assets/img/aboutus.png" alt="MeetField Tennis" class="mascot-tennis">
            </div>
            
            <div class="brand-name-large">MeetField</div>
            
            <div class="socials-large">
                <i class="fa-brands fa-instagram instagram-color"></i>
                <i class="fa-brands fa-facebook facebook-color"></i>
                <i class="fa-brands fa-twitter twitter-color"></i>
                <i class="fa-brands fa-linkedin linkedin-color"></i>
            </div>
        </div>

    </div>

    <footer>
        <div class="container footer-content">
            <div class="footer-links">
                <h4>À propos de MeetField</h4>
                <a href="about.php" style="font-weight:bold;">Qui sommes-nous ?</a>
            </div>
            <div class="footer-socials">
                </div>
            <div class="footer-logo">
                 <img src="assets/img/generated-image-removebg-preview.png" alt="Logo" style="width:50px;">
                 <small>MeetField</small>
            </div>
        </div>
    </footer>

</body>
</html>