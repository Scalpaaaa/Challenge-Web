<?php
$title = 'Résultats - MeetField';
$bodyClass = 'search-page-body';
require __DIR__ . '/../layouts/header.php';
?>

<header class="compact-header">
    <div class="container-fluid header-flex">
        <div class="header-left">
            <a href="/" class="logo-mini">
                <img src="/assets/img/generated-image-removebg-preview.png" alt="Logo">
            </a>
            
            <div class="compact-search" x-data="homeSearch" x-init="
                location = '<?= htmlspecialchars($searchParams['city'] ?? '') ?>';
                sport = '<?= htmlspecialchars($searchParams['sport'] ?? 'Tennis') ?>';
                date = '<?= htmlspecialchars($searchParams['date'] ?? date('Y-m-d')) ?>';
                time = '<?= htmlspecialchars($searchParams['time'] ?? '10:00') ?>';
            ">
                <div class="search-pill-item" style="cursor: pointer; position: relative; display: flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-location-dot" style="font-size: 10px;"></i>
                    <input type="text" 
                           x-model="location" 
                           @click.stop
                           @change="updateSearch()"
                           placeholder="Ville"
                           style="border: none; background: transparent; cursor: pointer; width: 80px; color: inherit; font-size: inherit; font-weight: inherit; outline: none;">
                </div>
                <span class="divider">|</span>
                <div class="search-pill-item" @click="toggle('sport')" style="cursor: pointer; position: relative; display: flex; align-items: center; gap: 5px;">
                    <span x-text="sport"></span>
                    <i class="fa-solid fa-chevron-down" 
                       style="font-size: 8px; opacity: 0.7; transition: transform 0.3s;"
                       :style="openMenu === 'sport' ? 'transform: rotate(180deg);' : ''"></i>
                    <div x-show="openMenu === 'sport'" 
                         @click.outside="close()"
                         x-transition
                         style="position: absolute; top: 100%; left: 0; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 4px; margin-top: 8px; z-index: 1000; min-width: 120px; max-height: 200px; overflow-y: auto;">
                        <template x-for="s in sportsList" :key="s">
                            <div @click="selectSport(s); updateSearch();" 
                                 style="padding: 6px 10px; cursor: pointer; border-radius: 4px; transition: background 0.2s; font-weight: 500; font-size: 0.85rem;"
                                 :style="s === sport ? 'background: #e0f2fe; font-weight: 700;' : ''"
                                 @mouseenter="$el.style.background = s === sport ? '#e0f2fe' : '#f0f9ff'"
                                 @mouseleave="$el.style.background = s === sport ? '#e0f2fe' : 'transparent'"
                                 x-text="s"></div>
                        </template>
                    </div>
                </div>
                <span class="divider">|</span>
                <div class="search-pill-item" @click="toggle('time')" style="cursor: pointer; position: relative; display: flex; align-items: center; gap: 5px;">
                    <span x-text="time"></span>
                    <i class="fa-solid fa-chevron-down" 
                       style="font-size: 8px; opacity: 0.7; transition: transform 0.3s;"
                       :style="openMenu === 'time' ? 'transform: rotate(180deg);' : ''"></i>
                    <div x-show="openMenu === 'time'" 
                         @click.outside="close()"
                         x-transition
                         style="position: absolute; top: 100%; left: 0; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 4px; margin-top: 8px; z-index: 1000; min-width: 100px; max-height: 250px; overflow-y: auto;">
                        <template x-for="t in timeSlots" :key="t">
                            <div @click="selectTime(t); updateSearch();" 
                                 style="padding: 6px 10px; cursor: pointer; border-radius: 4px; transition: background 0.2s; font-weight: 500; font-size: 0.85rem;"
                                 :style="t === time ? 'background: #e0f2fe; font-weight: 700;' : ''"
                                 @mouseenter="$el.style.background = t === time ? '#e0f2fe' : '#f0f9ff'"
                                 @mouseleave="$el.style.background = t === time ? '#e0f2fe' : 'transparent'"
                                 x-text="t"></div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-right">
            <?php if (isset($isPartner) && $isPartner): ?>
                <a href="/partner" class="btn-outline-rounded">Ajouter votre club</a>
            <?php endif; ?>
            <a href="/account" class="btn-primary-rounded">Mon compte</a>
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20" class="flag">
        </div>
    </div>
</header>

<div class="main-layout">
    
    <div class="results-column">
        
        <div class="breadcrumb">
            <i class="fa-solid fa-location-dot"></i>
            <span>Réservation de terrains de <?= htmlspecialchars($searchParams['sport'] ?? 'Tennis') ?> 
            <?php if (!empty($searchParams['city'])): ?>
                à <?= htmlspecialchars($searchParams['city']) ?>
            <?php endif; ?>
            </span>
        </div>
        <div class="breadcrumb-links">
            Accueil 
            <?php if (!empty($searchParams['city'])): ?>
                > <?= htmlspecialchars($searchParams['city']) ?>
            <?php endif; ?>
            > <strong><?= htmlspecialchars($searchParams['sport'] ?? 'Tennis') ?></strong>
        </div>

        <div class="sport-selector" x-data="sportCarousel">
            <button class="nav-arrow" 
                    @click="prev()" 
                    :disabled="!canGoPrev()"
                    :class="{ 'disabled': !canGoPrev() }"
                    style="cursor: pointer; transition: opacity 0.3s;"
                    :style="!canGoPrev() ? 'opacity: 0.3; cursor: not-allowed;' : ''">
                &lt;
            </button>
            <template x-for="(sport, index) in sports" :key="sport.name">
                <div x-show="isVisible(index)" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     class="sport-icon" 
                     :class="{ 'active': activeSport === sport.name }"
                     @click="select(sport.name)"
                     style="cursor: pointer; transition: all 0.3s;">
                    <div class="icon-bg" :class="sport.bg === 'purple' ? 'purple' : (sport.bg === 'yellow' ? 'yellow' : '')">
                        <img :src="sport.img" :alt="sport.name">
                    </div>
                    <span x-text="sport.name"></span>
                </div>
            </template>
            <button class="nav-arrow" 
                    @click="next()" 
                    :disabled="!canGoNext()"
                    :class="{ 'disabled': !canGoNext() }"
                    style="cursor: pointer; transition: opacity 0.3s;"
                    :style="!canGoNext() ? 'opacity: 0.3; cursor: not-allowed;' : ''">
                &gt;
            </button>
        </div>

        <div class="filters-row" x-data="filters">
            <button class="filter-pill" 
                    :class="{ 'active': isActive('Intérieur') }"
                    @click="toggleFilter('Intérieur')"
                    style="cursor: pointer;">
                Intérieur
            </button>
            <button class="filter-pill" 
                    :class="{ 'active': isActive('Extérieur') }"
                    @click="toggleFilter('Extérieur')"
                    style="cursor: pointer;">
                Extérieur
            </button>
        </div>

        <div class="tabs-row" x-data="tabsGeneric('Terrains')">
            <div class="tab" 
                 :class="{ 'active': isActive('Terrains') }"
                 @click="setTab('Terrains')"
                 style="cursor: pointer;">
                Terrains
            </div>
            <div class="tab" 
                 :class="{ 'active': isActive('Salles') }"
                 @click="setTab('Salles')"
                 style="cursor: pointer;">
                Salles
            </div>
        </div>

        <div class="cards-list">
            <?php if (!empty($terrains) && count($terrains) > 0): ?>
                <?php foreach ($terrains as $terrain): ?>
                    <a href="/club?id=<?= $terrain['id'] ?>" class="result-card-link">
                        <div class="result-card-content">
                            <div class="card-left">
                                <?php if (!empty($terrain['photo'])): ?>
                                    <img src="<?= htmlspecialchars($terrain['photo']) ?>" alt="<?= htmlspecialchars($terrain['nom']) ?>">
                                <?php else: ?>
                                    <img src="https://images.unsplash.com/photo-1626202266854-47f98e64c235?w=150" alt="Terrain">
                                <?php endif; ?>
                                <div class="card-image-overlay">
                                    <?php if (!empty($terrain['type'])): ?>
                                        <span class="sport-badge"><?= htmlspecialchars($terrain['type']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-infos">
                                <div class="card-header">
                                    <h3><?= htmlspecialchars($terrain['nom']) ?></h3>
                                    <div class="card-rating">
                                        <i class="fa-solid fa-star" style="color: #fdbb2d;"></i>
                                        <span>4.5</span>
                                    </div>
                                </div>
                                <p class="card-address">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <?= htmlspecialchars($terrain['adresse']) ?>
                                </p>
                                <div class="card-features">
                                    <?php if ($terrain['is_indoor']): ?>
                                        <span class="feature-badge indoor">
                                            <i class="fa-solid fa-house"></i> Intérieur
                                        </span>
                                    <?php else: ?>
                                        <span class="feature-badge outdoor">
                                            <i class="fa-solid fa-sun"></i> Extérieur
                                        </span>
                                    <?php endif; ?>
                                    <?php if (!empty($terrain['heure_ouverture']) && !empty($terrain['heure_fermeture'])): ?>
                                        <span class="feature-badge hours">
                                            <i class="fa-solid fa-clock"></i> <?= htmlspecialchars($terrain['heure_ouverture']) ?> - <?= htmlspecialchars($terrain['heure_fermeture']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer">
                                    <?php 
                                    // Récupérer le prix selon le type de sport
                                    $prix = $terrain['prix'] ?? null;
                                    $typeNormalise = strtolower($terrain['type'] ?? '');
                                    if ($typeNormalise === 'tennis' && isset($terrain['prix_tennis'])) {
                                        $prix = $terrain['prix_tennis'];
                                    } elseif ($typeNormalise === 'padel' && isset($terrain['prix_paddle'])) {
                                        $prix = $terrain['prix_paddle'];
                                    } elseif (($typeNormalise === 'ping pong' || $typeNormalise === 'pingpong') && isset($terrain['prix_pingpong'])) {
                                        $prix = $terrain['prix_pingpong'];
                                    } elseif (($typeNormalise === 'football' || $typeNormalise === 'foot') && isset($terrain['prix_foot'])) {
                                        $prix = $terrain['prix_foot'];
                                    } elseif ($typeNormalise === 'badminton' && isset($terrain['prix_badminton'])) {
                                        $prix = $terrain['prix_badminton'];
                                    }
                                    ?>
                                    <?php if (!empty($prix)): ?>
                                        <div class="price-section">
                                            <span class="price-label">À partir de</span>
                                            <span class="price-amount"><?= number_format($prix, 0, ',', ' ') ?>€</span>
                                            <span class="price-unit">/heure</span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="card-action">
                                        <span class="view-link">Voir les disponibilités <i class="fa-solid fa-arrow-right"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="padding: 40px; text-align: center; color: #666;">
                    <p style="font-size: 1.1rem; margin-bottom: 10px;">Aucun terrain trouvé</p>
                    <p style="font-size: 0.9rem;">
                        <?php if (!empty($searchParams['city'])): ?>
                            Aucun terrain de <?= htmlspecialchars($searchParams['sport']) ?> disponible 
                            à <?= htmlspecialchars($searchParams['city']) ?> 
                            pour le <?= date('d/m/Y', strtotime($searchParams['date'])) ?> 
                            à <?= htmlspecialchars($searchParams['time']) ?>.
                        <?php else: ?>
                            Aucun terrain de <?= htmlspecialchars($searchParams['sport']) ?> disponible 
                            pour le <?= date('d/m/Y', strtotime($searchParams['date'])) ?> 
                            à <?= htmlspecialchars($searchParams['time']) ?>.
                        <?php endif; ?>
                    </p>
                    <p style="margin-top: 20px;">
                        <a href="/" style="color: #434ab8; text-decoration: underline;">Modifier votre recherche</a>
                    </p>
                </div>
            <?php endif; ?>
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
                <img src="/assets/img/generated-image-removebg-preview.png" alt="Mascotte">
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

<?php require __DIR__ . '/../layouts/footer.php'; ?>

