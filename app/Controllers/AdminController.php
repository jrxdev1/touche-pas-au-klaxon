<?php

require_once __DIR__ . '/../Models/Agence.php';
require_once __DIR__ . '/../Models/Trajet.php';
require_once __DIR__ . '/../Models/User.php';

class AdminController {

    /**
     * Affiche le tableau de bord utilisateur
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function dashboard() {

        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }

        $userModel = new User();
        $agenceModel = new Agence();
        $trajetModel = new Trajet();
        
        $users = $userModel->getAll();
        $agences = $agenceModel->getAll();
        $trajets = $trajetModel->getAll();

        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    /**
     * Affiche la liste des utilisateurs (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function users() {
        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }
        
        $userModel = new User();
        $users = $userModel->getAll();

        require __DIR__ . '/../Views/admin/users.php';
    }

    /**
     * Affiche la liste des agences (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function agences() {
        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }
        
        $agenceModel = new Agence();
        $agences = $agenceModel->getAll();

        require __DIR__ . '/../Views/admin/agences.php';
    }

    /**
     * Affiche la liste des trajets (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function trajets() {
        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }
        
        $trajetModel = new Trajet();
        $trajets = $trajetModel->getAll();

        require __DIR__ . '/../Views/admin/trajets.php';
    }

    /**
     * Affiche le formulaire de création d'une agence (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function createAgenceForm(){

        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }

        require __DIR__ . '/../Views/admin/create_agence.php';
    }

    /**
     * Enregistre une nouvelle agence dans la base de données (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function storeAgence(){
        
        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }

        //$nom défini dans Agence.php dans la public function create.
        $nom = $_POST['nom'];
        
        $agenceModel = new Agence();
        $agenceModel->create($nom);

        header('Location: /touche_pas_au_klaxon/public/admin');
    }

    /**
     * Affiche le formulaire de modification d'une agence (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function editAgenceForm(){

        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }
        
        $id = $_GET['id'];

        $agenceModel = new Agence();
        $agence = $agenceModel->findById($id);

        require __DIR__ . '/../Views/admin/edit_agence.php';
    }

    /**
     * Met à jour l'agence dans la base de données (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function updateAgence(){

        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }

        $id = $_POST['id'];
        $nom = $_POST['nom'];

        $agenceModel = new Agence();
        $agenceModel->update($id, $nom);

        header('Location: /touche_pas_au_klaxon/public/admin');
    }

    /**
     * Supprime une agence de la base de données (admin uniquement)
     * 
     * Vérifie que l'utilisateur connecté soit l'admin
     * 
     * @return void
     */
    public function deleteAgence(){

        session_start();

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die('Accès interdit');
        }

        $id = $_POST['id'];

        $agenceModel = new Agence();
        $agenceModel->delete($id);

        header('Location: /touche_pas_au_klaxon/public/admin');
    }
}

?>