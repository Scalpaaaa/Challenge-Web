<?php
$title = 'Devenir Partenaire - MeetField';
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
            <a href="/account" class="btn-primary-rounded">Mon compte</a>
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg" alt="FR" width="20">
        </div>
    </div>
</header>

<div class="container partner-layout">
    
    <div class="partner-form-column">
        
        <?php if (isset($success) && $success): ?>
            <div style="padding: 20px; background: #d4edda; color: #155724; border-radius: 12px; margin-bottom: 30px; text-align: center; border: 1px solid #c3e6cb;">
                <i class="fa-solid fa-check-circle"></i> <?= isset($message) ? htmlspecialchars($message) : 'Terrain ajouté avec succès !' ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div style="padding: 20px; background: #f8d7da; color: #721c24; border-radius: 12px; margin-bottom: 30px; text-align: center; border: 1px solid #f5c6cb;">
                <i class="fa-solid fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <form class="partner-grid" method="POST" action="/partner" enctype="multipart/form-data">
            
            <div>
                <input type="text" name="nom" placeholder="Nom du Club" class="input-blue" required>
            </div>
            <div>
                <select name="type" class="input-blue" required>
                    <option value="" disabled selected>Sport principal</option>
                    <option value="Tennis">Tennis</option>
                    <option value="Padel">Padel</option>
                    <option value="Football">Football</option>
                    <option value="Badminton">Badminton</option>
                    <option value="Ping Pong">Ping Pong</option>
                </select>
            </div>

            <div class="full-width">
                <input type="text" name="adresse" placeholder="Adresse complète" class="input-blue" required>
            </div>

            <div>
                <input type="text" name="surface" placeholder="Surface (ex: Terre battue)" class="input-blue">
            </div>
            <div>
                <input type="number" step="0.01" name="prix" placeholder="Prix / heure (€)" class="input-blue" required>
            </div>

            <div>
                <input type="text" name="nom_gerant" placeholder="Nom du Gérant" class="input-blue">
            </div>
            <div>
                <input type="tel" name="telephone" placeholder="Téléphone du Club" class="input-blue">
            </div>

            <div class="full-width">
                <textarea name="description" placeholder="Description du terrain..." class="input-blue" style="height: 100px; resize: none; border-radius: 20px;"></textarea>
            </div>

            <div class="full-width" style="display: flex; gap: 20px; align-items: center;">
                <label class="input-blue" style="cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; color: #666;">
                    <i class="fa-solid fa-camera"></i> Ajouter une photo
                    <input type="file" name="photo" style="display: none;">
                </label>
                
                <div style="flex: 1; display: flex; gap: 10px; align-items: center;">
                    <input type="time" name="heure_ouverture" class="input-blue" value="09:00" title="Ouverture">
                    <span style="font-weight: bold; color: #434ab8;">à</span>
                    <input type="time" name="heure_fermeture" class="input-blue" value="22:00" title="Fermeture">
                </div>
            </div>

            <div class="full-width" style="background: #f0f2ff; padding: 20px; border-radius: 20px;">
                <label style="font-weight: bold; color: #434ab8; display: block; margin-bottom: 10px;">Jours d'ouverture :</label>
                <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                    <?php 
                    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                    foreach ($jours as $jour): 
                    ?>
                        <label style="display: flex; align-items: center; gap: 5px; font-size: 0.9rem; cursor: pointer;">
                            <input type="checkbox" name="jours[]" value="<?= $jour ?>" checked style="accent-color: #434ab8;"> 
                            <?= $jour ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="form-submit-area">
                <button type="submit" class="btn-validate-yellow">Valider et Créer</button>
            </div>
        </form>

    </div>

    <div class="partner-visual-column">
        <div class="blue-frame-box">
            <img src="/assets/img/partener.png" alt="Mascotte Pro" class="mascot-suit">
            <div class="brand-name-medium">MeetField</div>
            
            <div class="socials-medium">
                <i class="fa-brands fa-instagram instagram-color" style="color: #E1306C;"></i>
                <i class="fa-brands fa-facebook facebook-color" style="color: #4267B2;"></i>
                <i class="fa-brands fa-twitter twitter-color" style="color: #1DA1F2;"></i>
                <i class="fa-brands fa-linkedin linkedin-color" style="color: #0077b5;"></i>
            </div>
        </div>
    </div>

</div>

<footer>
    <div class="container footer-content">
        <div class="footer-links">
            <h4>À propos de MeetField</h4>
            <a href="/about">Qui sommes-nous ?</a>
        </div>
        <div class="footer-socials">
            </div>
        <div class="footer-logo">
             <img src="/assets/img/generated-image-removebg-preview.png" alt="Logo" style="width:50px;">
             <small>MeetField</small>
        </div>
    </div>
    <div class="app-tease">
        <h2>L'Application mobile arrive !</h2>
    </div>
</footer>

<?php require __DIR__ . '/../layouts/footer.php'; ?>