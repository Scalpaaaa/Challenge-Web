<?php
require_once __DIR__ . '/vendor/autoload.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion / Inscription - MeetField</title>
    <link rel="stylesheet" href="./assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="login-body" id="page-body">

    <div class="login-side-white">
        <div class="login-brand-wrapper">
            <img src="./assets/img/generated-image-removebg-preview.png" alt="MeetField Mascotte" class="login-mascot">
            <h1 class="brand-name-login">MeetField</h1>
        </div>
    </div>

    <div class="login-side-blue">
        <div class="login-form-container">
            <h2 id="form-title">Inscrivez vous !</h2>
            
            <form action="account.php" method="POST" class="login-grid">
                
                <div class="register-only-fields" id="register-fields">
                    <div class="grid-row">
                        <input type="text" class="input-white" placeholder="Prénom...">
                        <input type="text" class="input-white" placeholder="Nom...">
                    </div>
                </div>
                
                <div class="grid-row full-width">
                    <input type="email" class="input-white" placeholder="Email...">
                    <input type="password" class="input-white" placeholder="Mdp...">
                </div>
                
                <div class="register-only-fields" id="register-fields-2">
                    <div class="grid-row full-width mt-2">
                        <input type="text" class="input-white" placeholder="Numéro...">
                    </div>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" id="partner-check">
                        <label for="partner-check">Je veux devenir partenaire</label>
                    </div>
                </div>

                <div class="login-actions">
                    <button type="submit" class="btn-register-yellow" id="form-btn">Enregistrer</button>
                    
                    <a href="" class="link-connect" id="toggle-mode">Me connecter</a>
                </div>

            </form>
        </div>
    </div>

    <script>
        const toggleLink = document.getElementById('toggle-mode');
        const body = document.getElementById('page-body');
        const formTitle = document.getElementById('form-title');
        const formBtn = document.getElementById('form-btn');
        const regFields1 = document.getElementById('register-fields');
        const regFields2 = document.getElementById('register-fields-2');

        let isLoginMode = false;

        toggleLink.addEventListener('click', function(e) {
            e.preventDefault(); // Empêche le lien de recharger la page
            isLoginMode = !isLoginMode; // On inverse l'état

            if (isLoginMode) {
                // --- PASSAGE EN MODE CONNEXION ---
                body.classList.add('mode-login'); // Active le CSS inversé
                
                // Changement des textes
                formTitle.innerText = "Connectez-vous !";
                formBtn.innerText = "Se connecter";
                toggleLink.innerText = "Je n'ai pas de compte, m'inscrire";
                
                // Masquer les champs inutiles
                regFields1.style.display = 'none';
                regFields2.style.display = 'none';

            } else {
                // --- RETOUR EN MODE INSCRIPTION ---
                body.classList.remove('mode-login');
                
                // Rétablissement des textes
                formTitle.innerText = "Inscrivez vous !";
                formBtn.innerText = "Enregistrer";
                toggleLink.innerText = "Me connecter";
                
                // Réafficher les champs
                regFields1.style.display = 'block';
                regFields2.style.display = 'block';
            }
        });
    </script>

</body>
</html>