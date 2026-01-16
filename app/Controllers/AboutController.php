<?php
namespace App\Controllers;

class AboutController extends Controller
{
    public function index()
    {
        // Vérifier si l'utilisateur est un partenaire
        $isPartner = $this->isPartner();
        
        $this->view('about/index', [
            'isPartner' => $isPartner
        ]);
    }
}


