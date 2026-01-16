<?php
namespace App\Controllers;

use App\Database\Database;

class Controller
{
    /**
     * Affiche une vue
     */
    protected function view($viewPath, $data = [])
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $viewPath . '.php';
        
        if (!file_exists($viewFile)) {
            throw new \Exception("View not found: {$viewPath}");
        }
        
        // Les vues incluent elles-mêmes les layouts
        require $viewFile;
    }

    /**
     * Redirige vers une URL
     */
    protected function redirect($url)
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Récupère le rôle de l'utilisateur connecté
     */
    protected function getUserRole()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        try {
            $user = Database::fetchOne(
                "SELECT roles FROM users WHERE id = :id",
                ['id' => $_SESSION['user_id']]
            );

            if (!$user) {
                return null;
            }

            $roles = json_decode($user['roles'] ?? '[]', true) ?? [];
            return $roles;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Vérifie si l'utilisateur est un partenaire
     */
    protected function isPartner()
    {
        $roles = $this->getUserRole();
        return $roles && in_array('ROLE_PARTNER', $roles);
    }
}

