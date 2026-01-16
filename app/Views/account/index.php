<?php
$title = 'Mon Compte - MeetField';
$bodyClass = 'bg-white';
require __DIR__ . '/../layouts/header.php';
?>

<header class="account-header">
    <div class="container header-flex-account">
        <a href="/" class="logo-account">
            <img src="/assets/img/generated-image-removebg-preview.png" alt="Logo">
            <span class="logo-text">MeetField</span>
        </a>

        <div class="header-slogan">
            <span class="text-blue">Réservez le lieu,</span> <span class="text-yellow">vivez le match</span>
        </div>

        <div class="header-right-account">
            <?php if (isset($isPartner) && $isPartner): ?>
                <a href="/partner" class="btn-outline-oval">Ajouter votre club</a>
            <?php endif; ?>
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20">
        </div>
    </div>
</header>

<div class="container account-layout">
    
    <div class="account-left">
        <h1>Salut, <span class="text-yellow"><?= htmlspecialchars($user['firstname'] ?? 'Utilisateur') ?> !</span></h1>
        
        <div class="mascot-wrapper">
            <img src="/assets/img/account.png" alt="Mascotte ID" class="mascot-img">
        </div>
    </div>

    <div class="account-right">
        
        <h2 class="section-title">Informations personnelles</h2>
        <form class="info-grid" x-data="{ 
            lastname: '<?= htmlspecialchars($user['lastname'] ?? '') ?>',
            firstname: '<?= htmlspecialchars($user['firstname'] ?? '') ?>',
            email: '<?= htmlspecialchars($user['email'] ?? '') ?>',
            phone: '<?= htmlspecialchars($user['phone'] ?? '') ?>',
            save() { alert('Informations sauvegardées !'); }
        }" @submit.prevent="save()">
            <input type="text" x-model="lastname" class="input-yellow" placeholder="Nom">
            <input type="text" x-model="firstname" class="input-yellow" placeholder="Prénom">
            <input type="email" x-model="email" class="input-yellow" placeholder="Email">
            <input type="tel" x-model="phone" class="input-yellow" placeholder="Téléphone">
            <button type="submit" class="btn-primary-rounded" style="grid-column: 1 / -1; margin-top: 10px;">Enregistrer les modifications</button>
        </form>

        <h2 class="section-title mt-large">Réservations</h2>
        
        <div class="tabs-account" x-data="tabsGeneric('upcoming')">
            <div class="tab-item" 
                 :class="{ 'active': isActive('upcoming') }"
                 @click="setTab('upcoming')"
                 style="cursor: pointer;">
                A venir
            </div>
            <div class="tab-item" 
                 :class="{ 'active': isActive('past') }"
                 @click="setTab('past')"
                 style="cursor: pointer;">
                Passées
            </div>
        </div>
        
        <div class="reservations-list" x-data="tabsGeneric('upcoming')" x-init="$watch('activeTab', value => {})">
            <template x-if="isActive('upcoming')">
                <div>
                    <?php if (empty($reservationsUpcoming)): ?>
                        <div style="padding: 40px; text-align: center; color: #666;">
                            <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; margin-bottom: 15px; color: #ccc;"></i>
                            <p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 10px;">Aucune réservation à venir</p>
                            <p style="font-size: 0.9rem; color: #999;">Vos prochaines réservations apparaîtront ici.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reservationsUpcoming as $reservation): ?>
                            <?php
                            $dateDebut = new DateTime($reservation['heure_debut']);
                            $dateFin = new DateTime($reservation['heure_fin']);
                            $dateFormatee = $dateDebut->format('d/m/Y');
                            $heureDebut = $dateDebut->format('H:i');
                            $heureFin = $dateFin->format('H:i');
                            ?>
                            <div class="reservation-card" style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; margin-bottom: 15px; display: flex; gap: 15px; align-items: center;">
                                <div style="width: 80px; height: 80px; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                                    <img src="<?= htmlspecialchars($reservation['terrain_photo'] ?? 'https://images.unsplash.com/photo-1626202266854-47f98e64c235?q=80&w=400&auto=format&fit=crop') ?>" 
                                         alt="<?= htmlspecialchars($reservation['terrain_nom']) ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div style="flex: 1;">
                                    <h3 style="font-size: 1.2rem; font-weight: 700; color: #333; margin-bottom: 5px;">
                                        <?= htmlspecialchars($reservation['terrain_nom']) ?>
                                    </h3>
                                    <p style="color: #666; margin-bottom: 5px;">
                                        <i class="fa-solid fa-map-marker-alt" style="color: #6c5ce7;"></i> 
                                        <?= htmlspecialchars($reservation['terrain_adresse']) ?>
                                    </p>
                                    <p style="color: #666; margin-bottom: 5px;">
                                        <i class="fa-solid fa-calendar" style="color: #6c5ce7;"></i> 
                                        <?= htmlspecialchars($dateFormatee) ?> • 
                                        <i class="fa-solid fa-clock" style="color: #6c5ce7;"></i> 
                                        <?= htmlspecialchars($heureDebut) ?> - <?= htmlspecialchars($heureFin) ?>
                                    </p>
                                    <p style="color: #666;">
                                        <i class="fa-solid fa-tag" style="color: #6c5ce7;"></i> 
                                        <?= htmlspecialchars($reservation['terrain_type']) ?>
                                    </p>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.3rem; font-weight: 700; color: #6c5ce7; margin-bottom: 10px;">
                                        <?= number_format($reservation['prix'], 2, ',', ' ') ?>€
                                    </div>
                                    <span style="padding: 5px 12px; background: #d4edda; color: #155724; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">
                                        <?= htmlspecialchars(ucfirst($reservation['status'])) ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </template>
            <template x-if="isActive('past')">
                <div>
                    <?php if (empty($reservationsPast)): ?>
                        <div style="padding: 40px; text-align: center; color: #666;">
                            <i class="fa-solid fa-history" style="font-size: 3rem; margin-bottom: 15px; color: #ccc;"></i>
                            <p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 10px;">Aucune réservation passée</p>
                            <p style="font-size: 0.9rem; color: #999;">Vos réservations passées apparaîtront ici.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reservationsPast as $reservation): ?>
                            <?php
                            $dateDebut = new DateTime($reservation['heure_debut']);
                            $dateFin = new DateTime($reservation['heure_fin']);
                            $dateFormatee = $dateDebut->format('d/m/Y');
                            $heureDebut = $dateDebut->format('H:i');
                            $heureFin = $dateFin->format('H:i');
                            ?>
                            <div class="reservation-card" style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; margin-bottom: 15px; display: flex; gap: 15px; align-items: center; opacity: 0.7;">
                                <div style="width: 80px; height: 80px; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                                    <img src="<?= htmlspecialchars($reservation['terrain_photo'] ?? 'https://images.unsplash.com/photo-1626202266854-47f98e64c235?q=80&w=400&auto=format&fit=crop') ?>" 
                                         alt="<?= htmlspecialchars($reservation['terrain_nom']) ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div style="flex: 1;">
                                    <h3 style="font-size: 1.2rem; font-weight: 700; color: #333; margin-bottom: 5px;">
                                        <?= htmlspecialchars($reservation['terrain_nom']) ?>
                                    </h3>
                                    <p style="color: #666; margin-bottom: 5px;">
                                        <i class="fa-solid fa-map-marker-alt" style="color: #999;"></i> 
                                        <?= htmlspecialchars($reservation['terrain_adresse']) ?>
                                    </p>
                                    <p style="color: #666; margin-bottom: 5px;">
                                        <i class="fa-solid fa-calendar" style="color: #999;"></i> 
                                        <?= htmlspecialchars($dateFormatee) ?> • 
                                        <i class="fa-solid fa-clock" style="color: #999;"></i> 
                                        <?= htmlspecialchars($heureDebut) ?> - <?= htmlspecialchars($heureFin) ?>
                                    </p>
                                    <p style="color: #666;">
                                        <i class="fa-solid fa-tag" style="color: #999;"></i> 
                                        <?= htmlspecialchars($reservation['terrain_type']) ?>
                                    </p>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.3rem; font-weight: 700; color: #999; margin-bottom: 10px;">
                                        <?= number_format($reservation['prix'], 2, ',', ' ') ?>€
                                    </div>
                                    <span style="padding: 5px 12px; background: #e9ecef; color: #666; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">
                                        Passée
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </template>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

