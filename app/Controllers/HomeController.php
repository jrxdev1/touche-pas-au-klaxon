<?php

require_once __DIR__ . '/../../app/Models/Trajet.php';

class HomeController {

    /**
     * Récupère tous les trajets disponibles pour les mettre sur la page d'accueil
     * 
     * @return void
     */

    public function index() {

        $trajetModel = new Trajet ();
        $trajets = $trajetModel->getTrajetsDisponibles();
    
        //Charger la vue
        require __DIR__ . '/../Views/home.php';
    }
}
?>