<?php
require_once __DIR__ . '/vendor/autoload.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats - MeetField</title>
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="search-page-body">

    <header class="compact-header">
        <div class="container-fluid header-flex">
            <div class="header-left">
                <a href="index.php" class="logo-mini">
                    <img src="assets/img/generated-image-removebg-preview.png" alt="Logo">
                </a>
                
                <div class="compact-search">
                    <span class="search-pill-item">Paris</span>
                    <span class="divider">|</span>
                    <span class="search-pill-item">16/04/2006</span>
                    <span class="divider">|</span>
                    <span class="search-pill-item">10 : 00</span>
                </div>
            </div>

            <div class="header-right">
                <a href="#" class="btn-outline-rounded">Ajouter votre club</a>
                <a href="#" class="btn-primary-rounded">Mon compte</a>
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20" class="flag">
            </div>
        </div>
    </header>

    <div class="main-layout">
        
        <div class="results-column">
            
            <div class="breadcrumb">
                <i class="fa-solid fa-location-dot"></i>
                <span>Réservation de terrains de tennis à Paris</span>
            </div>
            <div class="breadcrumb-links">
                Accueil > Paris > <strong>Tennis</strong>
            </div>

            <div class="sport-selector">
                <button class="nav-arrow"><</button>
                <div class="sport-icon active">
                    <div class="icon-bg purple"><img src="assets/img/generated-image (1)-Photoroom.png" alt=""></div>
                    <span>Tennis</span>
                </div>
                <div class="sport-icon">
                    <div class="icon-bg"><img src="Assets/img/generated-image (2)-Photoroom.png" alt=""></div>
                    <span>Ping Pong</span>
                </div>
                <div class="sport-icon">
                    <div class="icon-bg"><img src="Assets/img/generated-image (3)-Photoroom.png" alt=""></div>
                    <span>Padel</span>
                </div>
                <div class="sport-icon">
                   <div class="icon-bg yellow"><img src="Assets/img/generated-image (4)-Photoroom.png" alt=""></div>
                   </div>
                <button class="nav-arrow">></button>
            </div>

            <div class="filters-row">
                <button class="filter-pill">Intérieur</button>
                <button class="filter-pill">Extérieur</button>
            </div>

            <div class="tabs-row">
                <div class="tab active">Terrains</div>
                <div class="tab">Salles</div>
            </div>

            <div class="cards-list">
    <a href="club.php?id=1" class="result-card-link">
        <div class="result-card-content">
            <div class="card-left">
                <img src="https://images.unsplash.com/photo-1626202266854-47f98e64c235?w=150" alt="Club">
            </div>
            <div class="card-infos">
                <h3>Forest Hill Aquaboulevard</h3>
                <p>Paris 15ème • 4km</p>
                <span class="price-tag">À partir de 20€</span>
            </div>
        </div>
    </a>

    <a href="club.php?id=1" class="result-card-empty"></a>
    <a href="club.php?id=1" class="result-card-empty"></a>
</div>

            <div class="bottom-links">
                <h4>Assistance</h4>
                <ul>
                    <li><i class="fa-regular fa-circle-question"></i> Obtenir de l'aide</li>
                    <li><i class="fa-regular fa-circle-question"></i> Fonctionnement de MeetField</li>
                </ul>
            </div>
            
            <footer class="simple-footer">
                <div class="socials-mini">
                    <i class="fa-brands fa-instagram" style="color:#E1306C"></i>
                    <i class="fa-brands fa-facebook" style="color:#4267B2"></i>
                    <i class="fa-brands fa-twitter" style="color:#1DA1F2"></i>
                    <i class="fa-brands fa-linkedin" style="color:#0077b5"></i>
                </div>
                <div class="mascot-mini">
                    <img src="Assets/img/generated-image-removebg-preview.png" alt="Mascotte">
                    <small>MeetField</small>
                </div>
            </footer>
        </div>

        <div class="map-column">
            <iframe 
                width="100%" 
                height="100%" 
                frameborder="0" 
                scrolling="no" 
                marginheight="0" 
                marginwidth="0" 
                src="https://www.openstreetmap.org/export/embed.html?bbox=2.25%2C48.81%2C2.42%2C48.90&amp;layer=mapnik" 
                style="border: 1px solid black">
            </iframe>
        </div>
    </div>

</body>
</html>