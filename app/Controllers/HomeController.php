<?php
namespace App\Controllers;

use App\Models\MeetField;

class HomeController extends Controller
{
    public function index()
    {
        // Démarrer la session si elle n'est pas déjà démarrée
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Vérifier si l'utilisateur est connecté
        $isLoggedIn = isset($_SESSION['user_id']);
        $userName = $_SESSION['user_name'] ?? null;
        $isPartner = $this->isPartner();
        
        $this->view('home/index', [
            'isLoggedIn' => $isLoggedIn,
            'userName' => $userName,
            'isPartner' => $isPartner
        ]);
    }
}


