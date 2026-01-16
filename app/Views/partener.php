<?php
require_once __DIR__ . '/vendor/autoload.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devenir Partenaire - MeetField</title>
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
                <a href="account.php" class="btn-primary-rounded">Mon compte</a>
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20">
            </div>
        </div>
    </header>

    <div class="container partner-layout">
        
        <div class="partner-form-column">
            
            <form class="partner-grid">
                <input type="text" class="input-blue" placeholder="Nom...">
                <select class="input-blue">
                    <option value="" disabled selected>Selection pour le type(s) de terrain</option>
                    <option>Tennis</option>
                    <option>Padel</option>
                    <option>Football</option>
                </select>

                <input type="text" class="input-blue" placeholder="Surface...">
                <input type="text" class="input-blue" placeholder="Taux horaires Tennis">

                <input type="text" class="input-blue" placeholder="Taux horaires Padel">
                <input type="text" class="input-blue" placeholder="Taux horaires Ping Pong">

                <input type="text" class="input-blue" placeholder="Adresse...">
                <input type="text" class="input-blue" placeholder="Téléphone...">

                <input type="text" class="input-blue" placeholder="Gérant...">
                <select class="input-blue">
                    <option value="" disabled selected>Sélection couverture terrains</option>
                    <option>Couvert</option>
                    <option>Extérieur</option>
                </select>

                <input type="file" class="input-blue" id="photo-upload">
                <label for="photo-upload" class="input-blue-label">Liens, photo principale</label>
                
                <div></div> 

                <div class="form-submit-area">
                    <button type="submit" class="btn-validate-yellow">Valider</button>
                </div>
            </form>

        </div>

        <div class="partner-visual-column">
            <div class="blue-frame-box">
                <img src="assets/img/partener.png" alt="Mascotte Pro" class="mascot-suit">
                <div class="brand-name-medium">MeetField</div>
                
                <div class="socials-medium">
                    <i class="fa-brands fa-instagram instagram-color"></i>
                    <i class="fa-brands fa-facebook facebook-color"></i>
                    <i class="fa-brands fa-twitter twitter-color"></i>
                    <i class="fa-brands fa-linkedin linkedin-color"></i>
                </div>
            </div>
        </div>

    </div>

    <footer>
        <div class="container footer-content">
            <div class="footer-links">
                <h4>À propos de MeetField</h4>
                <a href="about.php">Qui sommes-nous ?</a>
            </div>
            <div class="footer-socials">
                </div>
            <div class="footer-logo">
                 <img src="assets/img/generated-image-removebg-preview.png" alt="Logo" style="width:50px;">
                 <small>MeetField</small>
            </div>
        </div>
        <div class="app-tease">
            <h2>L'Application mobile arrive !</h2>
        </div>
    </footer>

</body>
</html>