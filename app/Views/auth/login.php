<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - MeetField</title>
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="/assets/app.js"></script>
</head>

<body class="login-body" id="page-body" x-data="authForm">

    <div class="login-side-white">
        <div class="login-brand-wrapper">
            <img src="/assets/img/generated-image-removebg-preview.png" alt="Mascotte" class="login-mascot">
            <h1 class="brand-name-login">MeetField</h1>
        </div>
    </div>

    <div class="login-side-blue">
        <div class="login-form-container">
            <h2 x-text="titleText">Inscrivez vous !</h2>
            
            <form @submit.prevent="submitForm" class="login-grid">
                
                <div class="register-only-fields" x-show="!isLoginMode" x-transition>
                    <div class="grid-row">
                        <input type="text" name="firstname" class="input-white" placeholder="Prénom...">
                        <input type="text" name="lastname" class="input-white" placeholder="Nom...">
                    </div>
                </div>
                
                <div class="grid-row full-width">
                    <input type="email" name="email" class="input-white" placeholder="Email..." required>
                    <input type="password" name="password" class="input-white" placeholder="Mot de passe..." required>
                </div>
                
                <div class="register-only-fields" x-show="!isLoginMode" x-transition>
                    <div class="grid-row full-width mt-2">
                        <input type="tel" name="phone" class="input-white" placeholder="Téléphone...">
                    </div>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="isPartner" id="partner-check" value="true">
                        <label for="partner-check">Je veux devenir partenaire</label>
                    </div>
                </div>

                <div class="login-actions">
                    <button type="submit" class="btn-register-yellow" x-text="btnText">Se connecter</button>
                    
                    <a href="#" class="link-connect" @click.prevent="toggleMode()" x-text="linkText">Créer un compte</a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>