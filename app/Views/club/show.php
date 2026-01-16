<?php
if (isset($error)) {
    $title = 'Erreur - MeetField';
} else {
    $title = htmlspecialchars($club['name'] ?? 'Terrain') . ' - MeetField';
}
$bodyClass = 'bg-white';
require __DIR__ . '/../layouts/header.php';
?>

<?php if (isset($error)): ?>
    <div class="container" style="padding: 40px; text-align: center;">
        <h1>Erreur</h1>
        <p><?= htmlspecialchars($error) ?></p>
        <a href="/search" class="btn-primary-rounded">Retour à la recherche</a>
    </div>
<?php else: ?>

<header class="compact-header">
    <div class="container-fluid header-flex">
        <div class="header-left">
            <a href="/" class="logo-mini">
                <img src="/assets/img/generated-image-removebg-preview.png" alt="Logo">
            </a>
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

<div class="container club-container">
    
    <div class="club-hero-grid">
        <div class="club-info-block">
            <h1><?= htmlspecialchars($club['name']) ?></h1>
            <p class="club-address"><?= htmlspecialchars($club['address']) ?></p>
            <div class="club-rating">
                <i class="fa-solid fa-star text-yellow"></i> 
                <span><?= htmlspecialchars($club['rating']) ?></span>
                <a href="#" class="link-reviews">voir les avis</a>
            </div>
            <?php if (!empty($club['heure_ouverture']) && !empty($club['heure_fermeture'])): ?>
                <p style="margin-top: 10px; color: #666;">
                    <i class="fa-solid fa-clock"></i> 
                    Horaires : <?= htmlspecialchars($club['heure_ouverture']) ?> - <?= htmlspecialchars($club['heure_fermeture']) ?>
                </p>
            <?php endif; ?>
            <?php if (!empty($club['jours_dispos'])): ?>
                <p style="margin-top: 5px; color: #666;">
                    <i class="fa-solid fa-calendar"></i> 
                    Disponible : <?= implode(', ', array_map('ucfirst', $club['jours_dispos'])) ?>
                </p>
            <?php endif; ?>
            
            <!-- Informations du terrain depuis la base de données -->
            <div class="map-placeholder-box" style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-top: 20px;">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #333; margin-bottom: 15px; border-bottom: 2px solid #6c5ce7; padding-bottom: 8px;">
                    Informations du terrain
                </h3>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <?php 
                    // Debug: afficher les valeurs pour vérifier
                    $surface = isset($club['surface']) ? trim($club['surface']) : '';
                    $gerant = isset($club['gerant']) ? trim($club['gerant']) : '';
                    $telephone = isset($club['telephone']) ? trim($club['telephone']) : '';
                    $address = isset($club['address']) ? trim($club['address']) : '';
                    ?>
                    
                    <?php if (!empty($surface)): ?>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <i class="fa-solid fa-ruler-combined" style="color: #6c5ce7; font-size: 1.3rem; width: 24px;"></i>
                            <div>
                                <span style="font-weight: 600; color: #333; display: block;">Surface</span>
                                <span style="color: #666; font-size: 0.95rem;"><?= htmlspecialchars($surface) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($gerant)): ?>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <i class="fa-solid fa-user-tie" style="color: #6c5ce7; font-size: 1.3rem; width: 24px;"></i>
                            <div>
                                <span style="font-weight: 600; color: #333; display: block;">Gérant</span>
                                <span style="color: #666; font-size: 0.95rem;"><?= htmlspecialchars($gerant) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($telephone)): ?>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <i class="fa-solid fa-phone" style="color: #6c5ce7; font-size: 1.3rem; width: 24px;"></i>
                            <div>
                                <span style="font-weight: 600; color: #333; display: block;">Téléphone</span>
                                <a href="tel:<?= htmlspecialchars($telephone) ?>" style="color: #6c5ce7; font-size: 0.95rem; text-decoration: none;">
                                    <?= htmlspecialchars($telephone) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($address)): ?>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <i class="fa-solid fa-map-marker-alt" style="color: #6c5ce7; font-size: 1.3rem; width: 24px;"></i>
                            <div>
                                <span style="font-weight: 600; color: #333; display: block;">Adresse</span>
                                <span style="color: #666; font-size: 0.95rem;"><?= htmlspecialchars($address) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (empty($surface) && empty($gerant) && empty($telephone) && empty($address)): ?>
                        <p style="color: #999; font-style: italic; text-align: center; padding: 20px;">
                            Aucune information supplémentaire disponible
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="club-image-block">
            <img src="<?= htmlspecialchars($club['image_hero']) ?>" alt="<?= htmlspecialchars($club['name']) ?>">
        </div>
    </div>

    <div class="club-content-grid">
        
        <div class="sidebar-sports">
            <h3>Sport disponible</h3>
            <div class="sports-mini-grid">
                <?php
                // Mapper les sports aux images
                $sportImages = [
                    'Tennis' => '/assets/img/generated-image (1)-Photoroom.png',
                    'Padel' => '/assets/img/generated-image (3)-Photoroom.png',
                    'Ping Pong' => '/assets/img/generated-image (2)-Photoroom.png',
                    'Badminton' => '/assets/img/generated-image (4)-Photoroom.png',
                    'Football' => '/assets/img/generated-image (6)-Photoroom.png'
                ];
                $sportType = $club['type'] ?? 'Tennis';
                $sportImage = $sportImages[$sportType] ?? '/assets/img/generated-image (1)-Photoroom.png';
                ?>
                <div class="sport-mini-item">
                    <img src="<?= htmlspecialchars($sportImage) ?>" alt="<?= htmlspecialchars($sportType) ?>">
                    <span><?= htmlspecialchars($sportType) ?></span>
                </div>
            </div>
            <?php if (isset($club['prix']) && $club['prix'] > 0): ?>
                <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <strong style="font-size: 1.2rem; color: #333;"><?= number_format($club['prix'], 2, ',', ' ') ?>€</strong>
                    <span style="color: #666;">/ heure</span>
                </div>
            <?php endif; ?>
            
            <!-- Informations du terrain -->
            <div style="margin-top: 20px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                <h4 style="margin-bottom: 15px; font-size: 1.1rem; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 8px;">Informations du terrain</h4>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php if (!empty($club['surface'])): ?>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-ruler-combined" style="color: #007bff; font-size: 1.1rem;"></i>
                            <div>
                                <span style="font-weight: 600; color: #333;">Surface :</span>
                                <span style="color: #666; margin-left: 5px;"><?= htmlspecialchars($club['surface']) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($club['gerant'])): ?>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-user-tie" style="color: #007bff; font-size: 1.1rem;"></i>
                            <div>
                                <span style="font-weight: 600; color: #333;">Gérant :</span>
                                <span style="color: #666; margin-left: 5px;"><?= htmlspecialchars($club['gerant']) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($club['telephone'])): ?>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-phone" style="color: #007bff; font-size: 1.1rem;"></i>
                            <div>
                                <span style="font-weight: 600; color: #333;">Téléphone :</span>
                                <a href="tel:<?= htmlspecialchars($club['telephone']) ?>" style="color: #007bff; margin-left: 5px; text-decoration: none;">
                                    <?= htmlspecialchars($club['telephone']) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="main-slots-area">
            
            <h2>Calendrier et disponibilité(s)</h2>
            
            <div class="calendar-wrapper" 
                 x-data="{ 
                     selectedDate: '<?= !empty($calendar) && isset($calendar[0]['disponible']) && $calendar[0]['disponible'] ? $calendar[0]['date_full'] : (isset($calendar[0]['date_full']) ? $calendar[0]['date_full'] : date('Y-m-d')) ?>',
                     currentWeekStart: new Date('<?= !empty($calendar) && isset($calendar[0]['date_full']) ? $calendar[0]['date_full'] : date('Y-m-d') ?>'),
                     joursDispos: <?= json_encode($club['jours_dispos'] ?? []) ?>,
                     joursMapping: {
                         'dimanche': 0,
                         'lundi': 1,
                         'mardi': 2,
                         'mercredi': 3,
                         'jeudi': 4,
                         'vendredi': 5,
                         'samedi': 6
                     },
                     joursFr: ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                     moisFr: ['', 'Jan.', 'Fév.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'],
                     getCalendarDays() {
                         const days = [];
                         const startDate = new Date(this.currentWeekStart);
                         
                         // Convertir les jours disponibles en indices
                         const joursDisposIndices = this.joursDispos.map(j => {
                             const jLower = j.toLowerCase();
                             return this.joursMapping[jLower] !== undefined ? this.joursMapping[jLower] : null;
                         }).filter(j => j !== null);
                         
                         const afficherTousLesJours = joursDisposIndices.length === 0;
                         
                         for (let i = 0; i < 7; i++) {
                             const date = new Date(startDate);
                             date.setDate(startDate.getDate() + i);
                             
                             const jourIndex = date.getDay();
                             const estDisponible = afficherTousLesJours || joursDisposIndices.includes(jourIndex);
                             
                             const dateStr = date.toISOString().split('T')[0];
                             const dayName = this.joursFr[jourIndex];
                             const dayNum = String(date.getDate()).padStart(2, '0');
                             const monthName = this.moisFr[date.getMonth() + 1];
                             
                             days.push({
                                 day: dayName,
                                 date: dayNum,
                                 month: monthName,
                                 date_full: dateStr,
                                 disponible: estDisponible,
                                 jour_index: jourIndex
                             });
                         }
                         return days;
                     },
                     previousWeek() {
                         const newDate = new Date(this.currentWeekStart);
                         newDate.setDate(newDate.getDate() - 7);
                         this.currentWeekStart = newDate;
                         // Sélectionner le premier jour disponible de la nouvelle semaine
                         const days = this.getCalendarDays();
                         const firstAvailable = days.find(d => d.disponible);
                         if (firstAvailable) {
                             this.selectedDate = firstAvailable.date_full;
                         }
                     },
                     nextWeek() {
                         const newDate = new Date(this.currentWeekStart);
                         newDate.setDate(newDate.getDate() + 7);
                         this.currentWeekStart = newDate;
                         // Sélectionner le premier jour disponible de la nouvelle semaine
                         const days = this.getCalendarDays();
                         const firstAvailable = days.find(d => d.disponible);
                         if (firstAvailable) {
                             this.selectedDate = firstAvailable.date_full;
                         }
                     }
                 }" 
                 x-init="
                     window.selectedReservationDate = selectedDate;
                     console.log('Calendrier initialisé avec date:', selectedDate);
                     $watch('selectedDate', value => {
                         window.selectedReservationDate = value;
                         console.log('Date changée dans calendrier:', value);
                         window.dispatchEvent(new CustomEvent('dateChanged', { detail: value }));
                     });
                 ">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <button @click="previousWeek()" 
                            class="calendar-nav-btn"
                            style="background: #6c5ce7; color: white; border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: all 0.3s; box-shadow: 0 2px 8px rgba(108, 92, 231, 0.3);"
                            onmouseover="this.style.background='#5a4fcf'; this.style.transform='scale(1.1)'; this.style.boxShadow='0 4px 12px rgba(108, 92, 231, 0.5)'"
                            onmouseout="this.style.background='#6c5ce7'; this.style.transform='scale(1)'; this.style.boxShadow='0 2px 8px rgba(108, 92, 231, 0.3)'">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    
                    <div class="calendar-row" style="flex: 1; display: flex; gap: 10px; overflow-x: auto;">
                        <template x-for="(day, index) in getCalendarDays()" :key="index">
                            <div class="calendar-day" 
                                 :class="{ 
                                     'active': selectedDate === day.date_full,
                                     'disabled': !day.disponible
                                 }"
                                 @click="if(day.disponible) selectedDate = day.date_full"
                                 :style="day.disponible ? 'cursor: pointer; transition: all 0.3s;' : 'cursor: not-allowed; opacity: 0.5; transition: all 0.3s;'">
                                <span class="day-name" x-text="day.day"></span>
                                <div class="day-circle" x-text="day.date"></div>
                                <span class="month-name" x-text="day.month"></span>
                                <template x-if="!day.disponible">
                                    <span style="font-size: 0.7rem; color: #999; margin-top: 5px;">Indisponible</span>
                                </template>
                            </div>
                        </template>
                    </div>
                    
                    <button @click="nextWeek()" 
                            class="calendar-nav-btn"
                            style="background: #6c5ce7; color: white; border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: all 0.3s; box-shadow: 0 2px 8px rgba(108, 92, 231, 0.3);"
                            onmouseover="this.style.background='#5a4fcf'; this.style.transform='scale(1.1)'; this.style.boxShadow='0 4px 12px rgba(108, 92, 231, 0.5)'"
                            onmouseout="this.style.background='#6c5ce7'; this.style.transform='scale(1)'; this.style.boxShadow='0 2px 8px rgba(108, 92, 231, 0.3)'">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="action-buttons-row" 
                 x-data="{ 
                     selectedTime: null, 
                     showAllSlots: true,
                     heureOuverture: '<?= $club['heure_ouverture'] ?? '09:00' ?>',
                     heureFermeture: '<?= $club['heure_fermeture'] ?? '20:00' ?>',
                     getTimeSlots() {
                         if (!this.heureOuverture || !this.heureFermeture) return [];
                         const slots = [];
                         const start = this.heureOuverture.split(':').map(Number);
                         const end = this.heureFermeture.split(':').map(Number);
                         const startMinutes = start[0] * 60 + start[1];
                         const endMinutes = end[0] * 60 + end[1];
                         
                         for (let minutes = startMinutes; minutes < endMinutes; minutes += 60) {
                             const hours = Math.floor(minutes / 60);
                             const mins = minutes % 60;
                             const timeStr = String(hours).padStart(2, '0') + ':' + String(mins).padStart(2, '0');
                             slots.push(timeStr);
                         }
                         return slots;
                     }
                 }"
                 x-init="
                     // Initialiser showAllSlots à true par défaut
                     this.showAllSlots = true;
                     
                     $watch('selectedTime', value => {
                         const eventData = { selectedTime: value, showAllSlots: this.showAllSlots };
                         window.lastTimeChanged = eventData;
                         window.dispatchEvent(new CustomEvent('timeChanged', { 
                             detail: eventData
                         }));
                         console.log('selectedTime changé:', value);
                     });
                     $watch('showAllSlots', value => {
                         const eventData = { selectedTime: this.selectedTime, showAllSlots: value };
                         window.lastTimeChanged = eventData;
                         window.dispatchEvent(new CustomEvent('timeChanged', { 
                             detail: eventData
                         }));
                         console.log('showAllSlots changé:', value);
                     });
                     
                     // Émettre l'état initial
                     const initialData = { selectedTime: this.selectedTime, showAllSlots: this.showAllSlots };
                     window.lastTimeChanged = initialData;
                     window.dispatchEvent(new CustomEvent('timeChanged', { 
                         detail: initialData
                     }));
                 ">
                <button class="btn-large-purple" 
                        @click="showAllSlots = !showAllSlots; selectedTime = null"
                        :class="{ 'active': showAllSlots }"
                        style="cursor: pointer;">
                    Tous les créneaux disponibles
                </button>
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                    <template x-for="time in getTimeSlots()" :key="time">
                        <button type="button"
                                class="btn-outline-time" 
                                @click="selectedTime = (selectedTime === time ? null : time); showAllSlots = false; console.log('Heure sélectionnée:', selectedTime)"
                                :class="{ 'active': selectedTime === time }"
                                x-text="time">
                        </button>
                    </template>
                </div>
            </div>

            <div class="slots-list" 
                 x-data="{ 
                     selectedSlot: null,
                     joursDispos: <?= json_encode($club['jours_dispos'] ?? []) ?>,
                     heureOuverture: '<?= $club['heure_ouverture'] ?? '' ?>',
                     heureFermeture: '<?= $club['heure_fermeture'] ?? '' ?>',
                     slots: <?= json_encode($slots) ?>,
                     reservations: <?= json_encode($reservations ?? []) ?>,
                     currentDate: window.selectedReservationDate || '<?= !empty($calendar) && isset($calendar[0]['disponible']) && $calendar[0]['disponible'] ? $calendar[0]['date_full'] : (isset($calendar[0]['date_full']) ? $calendar[0]['date_full'] : date('Y-m-d')) ?>',
                     selectedTime: null,
                     showAllSlots: true,
                     isDateAvailable(dateStr) {
                         if (!dateStr) {
                             return this.joursDispos.length === 0;
                         }
                         try {
                             const date = new Date(dateStr + 'T00:00:00');
                             if (isNaN(date.getTime())) {
                                 return this.joursDispos.length === 0;
                             }
                             const joursFr = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
                             const jourIndex = date.getDay();
                             const jourNom = joursFr[jourIndex];
                             
                             if (this.joursDispos.length === 0) return true;
                             
                             const joursDisposLower = this.joursDispos.map(j => j.toLowerCase());
                             return joursDisposLower.includes(jourNom);
                         } catch (e) {
                             console.error('Erreur isDateAvailable:', e);
                             return this.joursDispos.length === 0;
                         }
                     },
                     isSlotReserved(dateStr, heureDebut, heureFin) {
                         if (!dateStr || !heureDebut || !heureFin) return false;
                         
                         // Formater la date au format YYYY-MM-DD
                         const dateFormatted = dateStr.split('T')[0];
                         
                         // Créer les timestamps pour le créneau à vérifier
                         const slotDateTimeStart = new Date(dateFormatted + 'T' + heureDebut + ':00');
                         const slotDateTimeEnd = new Date(dateFormatted + 'T' + heureFin + ':00');
                         
                         return this.reservations.some(res => {
                             try {
                                 // Les réservations sont stockées au format datetime complet
                                 const resStart = new Date(res.heure_debut);
                                 const resEnd = new Date(res.heure_fin);
                                 
                                 // Extraire uniquement la date de la réservation
                                 const resDate = resStart.toISOString().split('T')[0];
                                 
                                 // Vérifier que c'est le même jour
                                 if (resDate !== dateFormatted) {
                                     return false;
                                 }
                                 
                                 // Vérifier si les créneaux se chevauchent
                                 return (slotDateTimeStart < resEnd && slotDateTimeEnd > resStart);
                             } catch (e) {
                                 console.error('Erreur isSlotReserved:', e, res);
                                 return false;
                             }
                         });
                     },
                     getSelectedDate() {
                         return window.selectedReservationDate || this.currentDate;
                     },
                     getFilteredSlots() {
                         const selectedDate = this.getSelectedDate();
                         
                         // Vérifier d'abord si la date est disponible selon les jours_dispos de la base de données
                         if (!this.isDateAvailable(selectedDate)) {
                             return [];
                         }
                         
                         // Vérifier que les horaires d'ouverture et de fermeture sont définis
                         if (!this.heureOuverture || !this.heureFermeture) {
                             return [];
                         }
                         
                         // Filtrer les créneaux selon l'heure sélectionnée
                         let filtered = this.slots;
                         if (!this.showAllSlots && this.selectedTime) {
                             filtered = this.slots.filter(slot => {
                                 return slot.heure_debut === this.selectedTime;
                             });
                         }
                         
                         // Filtrer les créneaux selon les horaires d'ouverture et de fermeture de la base de données
                         filtered = filtered.filter(slot => {
                             const slotHeureDebut = slot.heure_debut.split(':').map(Number);
                             const slotHeureFin = slot.heure_fin.split(':').map(Number);
                             const ouverture = this.heureOuverture.split(':').map(Number);
                             const fermeture = this.heureFermeture.split(':').map(Number);
                             
                             const slotStartMinutes = slotHeureDebut[0] * 60 + slotHeureDebut[1];
                             const slotEndMinutes = slotHeureFin[0] * 60 + slotHeureFin[1];
                             const ouvertureMinutes = ouverture[0] * 60 + ouverture[1];
                             const fermetureMinutes = fermeture[0] * 60 + fermeture[1];
                             
                             // Le créneau doit être dans les horaires d'ouverture et de fermeture
                             return slotStartMinutes >= ouvertureMinutes && slotEndMinutes <= fermetureMinutes;
                         });
                         
                         // Filtrer les créneaux déjà réservés selon les réservations de la base de données
                         const finalFiltered = filtered.filter(slot => {
                             return !this.isSlotReserved(selectedDate, slot.heure_debut, slot.heure_fin);
                         });
                         
                         return finalFiltered;
                     }
                 }"
                 x-init="
                     this.currentDate = window.selectedReservationDate || this.currentDate;
                     
                     // Fonction pour mettre à jour la date
                     const updateDate = (newDate) => {
                         this.currentDate = newDate;
                         console.log('Date mise à jour:', newDate, 'Disponible:', this.isDateAvailable(newDate));
                     };
                     
                     // Écouter les changements de date
                     window.addEventListener('dateChanged', (e) => {
                         updateDate(e.detail);
                     });
                     
                     // Vérifier périodiquement si la date a changé
                     setInterval(() => {
                         const newDate = window.selectedReservationDate;
                         if (newDate && newDate !== this.currentDate) {
                             updateDate(newDate);
                         }
                     }, 100);
                     
                     // Écouter les changements de time depuis action-buttons-row
                     window.addEventListener('timeChanged', (e) => {
                         this.selectedTime = e.detail.selectedTime;
                         this.showAllSlots = e.detail.showAllSlots;
                         console.log('Time changed event reçu:', e.detail);
                     });
                     
                     // Vérifier périodiquement les changements de selectedTime depuis le composant parent
                     setInterval(() => {
                         const timeEvent = window.lastTimeChanged;
                         if (timeEvent && (timeEvent.selectedTime !== this.selectedTime || timeEvent.showAllSlots !== this.showAllSlots)) {
                             this.selectedTime = timeEvent.selectedTime;
                             this.showAllSlots = timeEvent.showAllSlots;
                         }
                     }, 100);
                     
                     console.log('Initialisation slots-list:', {
                         currentDate: this.currentDate,
                         isAvailable: this.isDateAvailable(this.currentDate),
                         joursDispos: this.joursDispos,
                         slotsCount: this.slots.length,
                         selectedTime: this.selectedTime,
                         showAllSlots: this.showAllSlots
                     });
                 ">
                <!-- Message si date non disponible -->
                <div x-show="!isDateAvailable(currentDate)" style="display: none;">
                    <div style="padding: 40px; text-align: center; color: #666;">
                        <p>Aucun créneau disponible pour cette date.</p>
                        <p style="font-size: 0.9rem; margin-top: 10px; color: #999;">
                            Ce terrain est disponible : 
                            <span x-text="joursDispos.map(j => j.charAt(0).toUpperCase() + j.slice(1)).join(', ')"></span>
                            <template x-if="heureOuverture && heureFermeture">
                                <span> de <span x-text="heureOuverture"></span> à <span x-text="heureFermeture"></span></span>
                            </template>
                        </p>
                    </div>
                </div>
                
                <!-- Affichage des créneaux -->
                <div>
                    <!-- Message si aucun créneau de base -->
                    <div x-show="slots.length === 0" style="padding: 40px; text-align: center; color: #666;">
                        <p>Aucun créneau disponible pour le moment.</p>
                        <p style="font-size: 0.9rem; margin-top: 10px; color: #999;">
                            Vérifiez que les horaires d'ouverture et de fermeture sont bien définis pour ce terrain.
                        </p>
                    </div>
                    
                    <!-- Debug info -->
                    <div style="padding: 10px; background: #f0f0f0; margin-bottom: 20px; font-size: 0.85rem; color: #666; display: none;" x-data="{ showDebug: false }" x-show="showDebug">
                        <p><strong>Debug:</strong></p>
                        <p>Slots totaux: <span x-text="slots.length"></span></p>
                        <p>Date sélectionnée: <span x-text="getSelectedDate()"></span></p>
                        <p>Date disponible: <span x-text="isDateAvailable(getSelectedDate())"></span></p>
                        <p>C Créneaux filtrés: <span x-text="getFilteredSlots().length"></span></p>
                        <p>ShowAllSlots: <span x-text="showAllSlots"></span></p>
                        <p>SelectedTime: <span x-text="selectedTime"></span></p>
                    </div>
                    
                    <!-- Liste des créneaux -->
                    <div x-show="isDateAvailable(getSelectedDate()) && getFilteredSlots().length > 0">
                        <template x-for="(slot, index) in getFilteredSlots()" :key="index">
                            <div class="slot-card" 
                                 @click="selectedSlot = selectedSlot === index ? null : index"
                                 :class="{ 'selected': selectedSlot === index }"
                                 style="cursor: pointer; transition: all 0.3s; margin-bottom: 15px;">
                                <div class="slot-img">
                                    <img :src="slot.image" :alt="slot.title">
                                </div>
                                <div class="slot-details">
                                    <h4 x-text="slot.title"></h4>
                                    <template x-if="slot.heure_debut && slot.heure_fin">
                                        <p style="color: #666; margin-top: 5px;">
                                            <i class="fa-solid fa-clock"></i> <span x-text="slot.heure_debut"></span> - <span x-text="slot.heure_fin"></span>
                                        </p>
                                    </template>
                                    <p style="color: #28a745; margin-top: 5px; font-size: 0.9rem;">
                                        <i class="fa-solid fa-check-circle"></i> Disponible
                                    </p>
                                </div>
                                <div class="slot-action">
                                    <div class="price"><span x-text="slot.price.toFixed(2).replace('.', ',')"></span> <span x-text="slot.currency"></span></div>
                                    <button class="btn-book" 
                                            @click.stop="reserverTerrain(<?= $club['id'] ?>, slot.heure_debut, slot.heure_fin, getSelectedDate(), slot.price, $event)"
                                            style="cursor: pointer;">
                                        Réserver
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Message si aucun créneau disponible pour la date/heure sélectionnée -->
                    <div x-show="isDateAvailable(getSelectedDate()) && slots.length > 0 && getFilteredSlots().length === 0" 
                         style="padding: 40px; text-align: center; color: #666;">
                        <p><i class="fa-solid fa-info-circle" style="font-size: 2rem; margin-bottom: 15px; color: #ffc107;"></i></p>
                        <p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 10px;">Tous les créneaux sont réservés pour cette date</p>
                        <p style="font-size: 0.9rem; color: #999;">
                            Veuillez sélectionner une autre date ou une autre heure.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function reserverTerrain(terrainId, heureDebut, heureFin, date, prix, event) {
    console.log('Tentative de réservation:', { terrainId, heureDebut, heureFin, date, prix });
    
    // Vérifier que tous les paramètres sont présents
    if (!terrainId || !heureDebut || !heureFin || !date) {
        console.error('Paramètres manquants:', { terrainId, heureDebut, heureFin, date });
        alert('Erreur : Informations de réservation incomplètes.');
        return;
    }
    
    // Formater la date pour l'affichage
    let dateFormatee = date;
    try {
        const dateObj = new Date(date + 'T00:00:00');
        if (!isNaN(dateObj.getTime())) {
            dateFormatee = dateObj.toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        }
    } catch (e) {
        console.warn('Erreur formatage date:', e);
    }
    
    // Confirmer la réservation
    if (confirm(`Confirmer la réservation pour le ${dateFormatee} de ${heureDebut} à ${heureFin} ?\nPrix : ${prix}€`)) {
        // Afficher un message de chargement
        const btn = event ? event.target : null;
        const originalText = btn ? btn.textContent : '';
        if (btn) {
            btn.textContent = 'Réservation en cours...';
            btn.disabled = true;
        }
        
        // Envoyer la requête de réservation
        fetch('/reservation', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                terrain_id: terrainId,
                date: date,
                heure_debut: heureDebut,
                heure_fin: heureFin,
                prix: prix
            })
        })
        .then(response => {
            console.log('Réponse reçue:', response.status);
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Erreur HTTP:', text);
                    throw new Error('Erreur réseau: ' + response.status);
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Données reçues:', data);
            if (data.success) {
                alert('Réservation effectuée avec succès !');
                // Recharger la page pour mettre à jour les disponibilités
                window.location.reload();
            } else {
                if (data.message && (data.message.includes('connecté') || data.message.includes('connecter'))) {
                    alert('Vous devez être connecté pour réserver un terrain.');
                    window.location.href = '/login';
                } else {
                    alert('Erreur lors de la réservation : ' + (data.message || 'Erreur inconnue'));
                    if (btn) {
                        btn.textContent = originalText;
                        btn.disabled = false;
                    }
                }
            }
        })
        .catch(error => {
            console.error('Erreur complète:', error);
            alert('Erreur lors de la réservation. Veuillez réessayer. Détails: ' + error.message);
            if (btn) {
                btn.textContent = originalText;
                btn.disabled = false;
            }
        });
    }
}
</script>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

