<?php
namespace App\Controllers;

use App\Database\Database;

class AuthController extends Controller
{
    public function login()
    {
        // Si c'est une requête POST, traiter la connexion
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->doLogin();
        }
        
        // Sinon, afficher le formulaire
        $this->view('auth/login', ['startMode' => 'login']);
    }

    public function register()
    {
        // Si c'est une requête POST, traiter l'inscription
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->doRegister();
        }
        
        // Sinon, afficher le formulaire
        $this->view('auth/login', ['startMode' => 'register']);
    }

    private function doLogin()
    {
        // On s'assure qu'aucun espace ou texte n'a été envoyé avant
        // (Cela empêcherait le cookie de session de se créer)
        if (headers_sent()) {
            error_log("Erreur : Les en-têtes ont déjà été envoyés. Vérifiez les espaces avant <?php");
        }

        header('Content-Type: application/json');
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Email et mot de passe requis']);
            exit;
        }

        try {
            $user = Database::fetchOne(
                "SELECT id, email, password, firstname, lastname, roles FROM users WHERE email = :email",
                ['email' => $email]
            );

            if (!$user || !password_verify($password, $user['password'])) {
                echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);
                exit;
            }

            // --- GESTION DE LA SESSION ---
            
            // 1. On démarre la session si elle n'est pas là
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            // 2. On régénère l'ID pour la sécurité (et pour forcer un nouveau cookie frais)
            session_regenerate_id(true);

            // 3. On stocke les infos
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['firstname'] . ' ' . $user['lastname'];
            // Ajout du rôle pour vérifier si partenaire
            $roles = json_decode($user['roles'] ?? '[]', true);
            $_SESSION['user_roles'] = $roles;

            // 4. IMPORTANT : On force l'écriture sur le disque AVANT de répondre
            session_write_close();

            // --- FIN GESTION SESSION ---

            echo json_encode([
                'success' => true,
                'message' => 'Connexion réussie',
                'redirect' => '/'
            ]);
        } catch (\Exception $e) {
            error_log($e->getMessage()); // Log l'erreur pour toi
            echo json_encode(['success' => false, 'message' => 'Erreur technique lors de la connexion']);
        }
        exit;
    }

    private function doRegister()
    {
        header('Content-Type: application/json');
        
        $firstname = $_POST['firstname'] ?? '';
        $lastname = $_POST['lastname'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $isPartner = isset($_POST['isPartner']) && $_POST['isPartner'] === 'true';

        if (empty($firstname) || empty($lastname) || empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs obligatoires']);
            exit;
        }

        try {
            // Vérifier si l'email existe déjà
            $existingUser = Database::fetchOne(
                "SELECT id FROM users WHERE email = :email",
                ['email' => $email]
            );

            if ($existingUser) {
                echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
                exit;
            }

            // Hacher le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Définir les rôles
            $roles = $isPartner ? ['ROLE_PARTNER'] : ['ROLE_USER'];

            // Insérer l'utilisateur
            Database::execute(
                "INSERT INTO users (email, password, firstname, lastname, phone, roles) 
                 VALUES (:email, :password, :firstname, :lastname, :phone, :roles)",
                [
                    'email' => $email,
                    'password' => $hashedPassword,
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'phone' => $phone ?: null,
                    'roles' => json_encode($roles)
                ]
            );

            // Démarrer la session
            session_start();
            $userId = Database::lastInsertId();
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $firstname . ' ' . $lastname;

            // Après inscription : retour à la page d'accueil
            echo json_encode([
                'success' => true,
                'message' => 'Inscription réussie',
                'redirect' => '/'
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'inscription: ' . $e->getMessage()]);
        }
        exit;
    }

    public function logout()
    {
        // Démarrer la session si elle n'est pas déjà démarrée
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Détruire la session
        session_destroy();
        
        // Rediriger vers la page d'accueil
        $this->redirect('/');
    }
}


