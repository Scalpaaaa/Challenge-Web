<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MeetField - Réservation de terrains de sport</title>
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>

    <header class="hero">
        <nav class="navbar">
            <div class="logo">
                <img src="/assets/img/generated-image-removebg-preview.png" alt="Logo MeetField">
            </div>
            <ul class="nav-links">
                <?php if (isset($isLoggedIn) && $isLoggedIn): ?>
                    <li><a href="/account">Profil</a></li>
                    <li><a href="/logout" style="color: #ff6b6b; font-weight: 600;">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="/login">Connexion</a></li>
                    <li><a href="/account">Profil</a></li>
                <?php endif; ?>
                <li><a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20"></a></li>
            </ul>
        </nav>

        <div class="hero-content">
            <img src="/assets/img/tenis.png" class="floating-img left-img" alt="Raquette">
            <img src="/assets/img/pingpong.png" class="floating-img right-img" alt="Balle">
            <img src="/assets/img/volant.png" class="floating-img volant-1" alt="Volant Badminton 1">
            

            <h1 x-data="dynamicTitle">
                Une partie de 
                <span class="sport-carousel-wrapper">
                    <span class="sport-carousel" :style="'transform: translateY(' + (-currentIndex * 100) + '%)'">
                        <template x-for="(sport, index) in sports" :key="index">
                            <span class="sport-item" x-text="sport + ' ?'"></span>
                        </template>
                    </span>
                </span>
            </h1>
            
            <form x-data="homeSearch" class="search-bar" @submit.prevent="submitSearch()">
    <div class="search-input">
        <i class="fa-solid fa-location-dot"></i>
        <input type="text" x-model="location" placeholder="Ville ou nom de club">
    </div>
    <div class="search-divider"></div>
    <div class="search-item" @click="toggle('sport')" style="cursor: pointer; position: relative; display: flex; align-items: center; gap: 8px;">
        <span x-text="sport"></span>
        <i class="fa-solid fa-chevron-down" 
           style="font-size: 10px; opacity: 0.7; transition: transform 0.3s;"
           :style="openMenu === 'sport' ? 'transform: rotate(180deg);' : ''"></i>
        <div x-show="openMenu === 'sport'" 
             @click.outside="close()"
             x-transition
             style="position: absolute; top: 100%; left: 0; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 4px; margin-top: 8px; z-index: 1000; min-width: 150px; max-height: 200px; overflow-y: auto; overflow-x: hidden;">
            <template x-for="s in sportsList" :key="s">
                <div @click="selectSport(s)" 
                     style="padding: 8px 12px; cursor: pointer; border-radius: 4px; transition: background 0.2s; font-weight: 500;"
                     :style="s === sport ? 'background: #e0f2fe; font-weight: 700;' : ''"
                     @mouseenter="$el.style.background = s === sport ? '#e0f2fe' : '#f0f9ff'"
                     @mouseleave="$el.style.background = s === sport ? '#e0f2fe' : 'transparent'"
                     x-text="s"></div>
            </template>
        </div>
    </div>
    <div class="search-divider"></div>
    <div class="search-item" style="cursor: pointer; position: relative; display: flex; align-items: center; gap: 8px;">
        <input type="date" x-model="date" @click.stop style="border: none; background: transparent; cursor: pointer; width: 120px; color: inherit;" />
        <span x-show="!date" x-text="formattedDate" style="display: inline-block;"></span>
        <i class="fa-solid fa-calendar-days" style="font-size: 10px; opacity: 0.7;"></i>
    </div>
    <div class="search-divider"></div>
    <div class="search-item" @click="toggle('time')" style="cursor: pointer; position: relative; display: flex; align-items: center; gap: 8px;">
        <span x-text="time"></span>
        <i class="fa-solid fa-chevron-down" 
           style="font-size: 10px; opacity: 0.7; transition: transform 0.3s;"
           :style="openMenu === 'time' ? 'transform: rotate(180deg);' : ''"></i>
        <div x-show="openMenu === 'time'" 
             @click.outside="close()"
             x-transition
             style="position: absolute; top: 100%; left: 0; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 4px; margin-top: 8px; z-index: 1000; min-width: 120px; max-height: 300px; overflow-y: auto; overflow-x: hidden;">
            <template x-for="t in timeSlots" :key="t">
                <div @click="selectTime(t)" 
                     style="padding: 8px 12px; cursor: pointer; border-radius: 4px; transition: background 0.2s; font-weight: 500;"
                     :style="t === time ? 'background: #e0f2fe; font-weight: 700;' : ''"
                     @mouseenter="$el.style.background = t === time ? '#e0f2fe' : '#f0f9ff'"
                     @mouseleave="$el.style.background = t === time ? '#e0f2fe' : 'transparent'"
                     x-text="t"></div>
            </template>
        </div>
    </div>
    
    <button type="submit" class="btn-search">Rechercher</button>
</form>
            <img src="/assets/img/volant2.png" class="floating-img volant-bottom" alt="Volant Badminton Bas">
        </div>
    </header>

    <section class="container section-sports" x-data="{ selectedSport: null }">
        <h2>Choisis ton sport</h2>
        <div class="sports-grid">
            <div class="sport-card purple-bg" 
                 @click="selectedSport = 'Tennis'; window.location.href='/search?sport=Tennis'"
                 :class="{'ring-2 ring-blue-500': selectedSport === 'Tennis'}"
                 style="cursor: pointer; transition: all 0.3s;">
                <img src="/assets/img/generated-image (1)-Photoroom.png" alt="Tennis">
            </div>
            <div class="sport-card" 
                 @click="selectedSport = 'Ping Pong'; window.location.href='/search?sport=Ping Pong'"
                 :class="{'ring-2 ring-blue-500': selectedSport === 'Ping Pong'}"
                 style="cursor: pointer; transition: all 0.3s;">
                <img src="/assets/img/generated-image (2)-Photoroom.png" alt="Ping Pong">
            </div>
            <div class="sport-card" 
                 @click="selectedSport = 'Padel'; window.location.href='/search?sport=Padel'"
                 :class="{'ring-2 ring-blue-500': selectedSport === 'Padel'}"
                 style="cursor: pointer; transition: all 0.3s;">
                <img src="/assets/img/generated-image (3)-Photoroom.png" alt="Padel">
            </div>
            <div class="sport-card yellow-bg" 
                 @click="selectedSport = 'Badminton'; window.location.href='/search?sport=Badminton'"
                 :class="{'ring-2 ring-blue-500': selectedSport === 'Badminton'}"
                 style="cursor: pointer; transition: all 0.3s;">
                <img src="/assets/img/generated-image (4)-Photoroom.png" alt="Badminton">
            </div>
            <div class="sport-card" 
                 @click="selectedSport = 'Football'; window.location.href='/search?sport=Football'"
                 :class="{'ring-2 ring-blue-500': selectedSport === 'Football'}"
                 style="cursor: pointer; transition: all 0.3s;">
                <img src="/assets/img/generated-image (6)-Photoroom.png" alt="Football">
            </div>
        </div>
    </section>

    <section class="container section-features">
        <div class="features-sidebar">
            <h2>Le meilleur moyen de faire du sport sans être membre d'un club</h2>
        </div>
        <div class="features-cards">
            <div class="feature-card">
                <div class="icon-circle"><i class="fa-solid fa-house"></i></div>
                <h3>Accède à des centaines de clubs</h3>
                <p>Anybuddy dispose de nombreux clubs partenaires en France et à l'étranger. Les partenariats signés vous permettent de venir pratiquer sans être membre.</p>
            </div>
            <div class="feature-card">
                <div class="icon-circle"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Réserve et paie ton créneau en 3 clics</h3>
                <p>Choisis le sport, le terrain, paie en toute sécurité. Une fois le paiement réalisé, tu n'as plus qu'à te rendre au club.</p>
            </div>
            <div class="feature-card">
                <div class="icon-circle"><i class="fa-solid fa-euro-sign"></i></div>
                <h3>Les mêmes prix que dans les clubs !</h3>
                <p>Les sportifs qui utilisent le service ne paieront jamais plus cher que ceux qui passent en direct par les clubs.</p>
            </div>
        </div>
    </section>

    <section class="container section-stats">
        <div class="stats-text">
            <h2>MeetField en quelques chiffres</h2>
            <p>L'objectif de MeetField est de rendre la pratique du sport loisir plus accessible et plus instantanée en facilitant la mise en relation entre les sportifs et les infrastructures.</p>
        </div>
        <div class="stats-grid">
            <div class="stat-box">
                <i class="fa-solid fa-house gold-icon"></i>
                <strong>3000 clubs</strong>
                <span>partenaires</span>
            </div>
            <div class="stat-box">
                <i class="fa-solid fa-medal gold-icon"></i>
                <strong>250 000</strong>
                <span>joueurs</span>
            </div>
            <div class="stat-box">
                <i class="fa-solid fa-hand-holding-dollar gold-icon"></i>
                <strong>6.3 Millions d'€</strong>
                <span>reversés aux clubs</span>
            </div>
            <div class="stat-box">
                <i class="fa-regular fa-star gold-icon"></i>
                <strong>Noté 4,8/5 étoiles</strong>
            </div>
            <div class="stat-box">
                <i class="fa-solid fa-trophy gold-icon"></i>
                <strong>N°2 sur Google</strong>
            </div>
            <div class="stat-box">
                <i class="fa-solid fa-baseball gold-icon"></i>
                <strong>6 sports</strong>
            </div>
        </div>
    </section>

    <section class="container section-discover">
        <div class="discover-img">
            <img src="/assets/img/Image France.png" alt="Illustration Français">
        </div>
        <div class="discover-text">
            <h3>Découvre des milliers de terrains disponibles dès maintenant à la réservation.</h3>
            <p>MeetField te permet de réserver un terrain de Tennis, Ping Pong, Padel, Badminton, Football à Paris, Lyon, Bordeaux, Marseille, Nantes et dans plein d'autres agglomérations.</p>
        </div>
    </section>

    <?php if (!isset($isPartner) || !$isPartner): ?>
    <section class="pro-section">
        <div class="container pro-content">
            <h3>Vous êtes un professionnel ?</h3>
            <div class="pro-buttons">
                <a href="/partner" class="btn btn-primary">Devenir partenaire</a>
                <a href="#" class="btn btn-outline">Je prends rendez-vous avec les équipes MeetField</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <footer>
        <div class="container footer-content">
            <div class="footer-links">
                <h4>À propos de MeetField</h4>
                <a href="/about">Qui sommes-nous ?</a>
            </div>
            <div class="footer-socials">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin"></i></a>
            </div>
            <div class="footer-logo">
                 <img src="/assets/img/generated-image-removebg-preview.png" alt="Logo">
                 
            </div>
        </div>
        <div class="app-tease">
            <h2>L'Application mobile arrive !</h2>
        </div>
    </footer>

    <script src="/assets/app.js"></script>
</body>
</html> 