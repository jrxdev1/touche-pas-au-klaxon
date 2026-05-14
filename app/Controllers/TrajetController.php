<?php

require_once __DIR__ . '/../Models/Agence.php';
require_once __DIR__ . '/../Models/Trajet.php';

class TrajetController {

    /**
     * Affiche le formulaire de création de trajet
     * 
     * Vérifie que l'utilisateur est connecté
     * 
     * @return void
     */

    //déclaration d'une méthode
    public function createForm()
    {
        session_start();

        //vérification de la connexion
        if (!isset($_SESSION['user'])) {
            //redirection de l'utilisateur par la page login
            header('Location: /touche_pas_au_klaxon/public/login');
            exit;
        }
        //Création d'une instance au modèle Agence
        $agenceModel = new Agence();
        //Récupération des agences -> Appelle la méthode getAll de l'objet $agencesModel
        //Le résultat stocké de cette appel sera $agences
        $agences = $agenceModel->getAll();

        //Charger la vue
        require __DIR__ . '/../Views/create_trajet.php';
    }

    /**
     * Enregistre un nouveau trajet dans la base de données
     * 
     * Vérifie que l'utilisateur est connecté
     * 
     * @return void
     */
    public function store () {

        session_start();

        if (!isset($_SESSION['user'])) {
            header('Location: /touche_pas_au_klaxon/public/login');
            exit;
        }

        //On récupère l'identité de l'utilisateur connecté
        $user = $_SESSION['user'];

        //Récupérer les données inscrites dans le formulaire (avec POST)
        // $depart deviendra ce que l'utilisateur va indiquer dans 
        $depart = $_POST['depart'] ?? null;
        $arrivee = $_POST['arrivee'] ?? null;
        $date_depart = $_POST['date_depart'] ?? null;
        $date_arrivee = $_POST['date_arrivee'] ?? null;
        $places = $_POST['places'] ?? null;

        //Vérification cohérence des dates de départ et d'arrivée
        if ($depart == $arrivee) {
            die("Départ et arrivée identiques interdits");
        }

        if ($date_arrivee <= $date_depart) {
            die("Dates incohérentes");
        }

        //Création d'une instance au modèle Trajet
        $trajetModel = new Trajet();

        //Création du trajet -> Appelle la méthode createTrajet pour insérer dans la BDD les infos
        //
        $trajetModel->createTrajet([
            'depart' => $depart,
            'arrivee' => $arrivee,
            'date_arrivee' => $date_arrivee,
            'date_depart' => $date_depart,
            'places' => $places,
            'user_id' => $user['id']
        ]);
    
        //Message flash
        $_SESSION['flash'] = "Trajet créé avec succès";
        header('Location: /touche_pas_au_klaxon/public/');
        exit;
    }

    /**
     * Supprime un trajet de la BDD
     * 
     * Vérifie que l'utilisateur est connecté
     * 
     * @return void
     */
    public function delete() {

        session_start();

        if (!isset($_SESSION['user'])) {
            header('Location: /touche_pas_au_klaxon/public/login');
            exit;
        }

        $user = $_SESSION['user'];
        $trajet_id = $_POST['id'] ?? null;

        if (!$trajet_id) {
            die("ID manquant");
        }

        $trajetModel = new Trajet();

        $trajet = $trajetModel->findById($trajet_id);
    
        if (!$trajet || $trajet['conducteur_id'] !=$user['id']){
            die("Suppression interdite");
        }
        $trajetModel->delete($trajet_id);

        $_SESSION['flash'] = "Trajet supprimé avec succès";
    
        header('Location: /touche_pas_au_klaxon/public/');
        exit;
    }

    /**
     * Affiche le formulaire de modification de trajet
     * 
     * Vérifie que l'utilisateur est connecté et qu'il est le conducteur du trajet
     * 
     * @return void
     */
    public function editForm() {

        session_start();

        if (!isset($_SESSION['user'])) {
            header('Location: /touche_pas_au_klaxon/public/login');
            exit;
        }
        $user = $_SESSION['user'];
        $id = $_GET['id'] ?? null;

        $trajetModel = new Trajet();

        $trajet = $trajetModel->findById($id);

        if (!$trajet || $trajet['conducteur_id'] !=$user['id']){
            die("Modification interdite");
        }

        $agenceModel = new Agence();
        $agences = $agenceModel->getAll();

        require __DIR__ . '/../Views/edit_trajet.php';
    
    }

    /**
     * Modifie le trajet dans la BDD
     * 
     * Vérifie que l'utilisateur est connecté et qu'il est le conducteur du trajet
     * 
     * @return void
     */
    public function update() {

        session_start();

        if (!isset($_SESSION['user'])) {
            header('Location: /touche_pas_au_klaxon/public/login');
            exit;
        }
        $user = $_SESSION['user'];
        $id = $_POST['id'] ?? null;

        $trajetModel = new Trajet();

        $trajet = $trajetModel->findById($id);

        if (!$trajet || $trajet['conducteur_id'] !=$user['id']){
            die("Modification interdite");
        }

        $depart = $_POST['depart'];
        $arrivee = $_POST['arrivee'];
        $date_depart = $_POST['date_depart'];
        $date_arrivee = $_POST['date_arrivee'];
        $places = $_POST['places'];

        $date_depart = str_replace('T', ' ', $date_depart) . ':00';
        $date_arrivee = str_replace('T', ' ', $date_arrivee) . ':00';
    
        if ($depart == $arrivee) {
            die("Départ et arrivée identiques interdits");
        }

        if ($date_arrivee <= $date_depart) {
            die("Dates incohérentes");
        }
    
        $trajetModel = new Trajet();

        $trajetModel->updateTrajet([
            'id' => $id,
            'depart' => $depart,
            'arrivee' => $arrivee,
            'date_arrivee' => $date_arrivee,
            'date_depart' => $date_depart,
            'places' => $places
        ]);
    
        $_SESSION['flash'] = "Le trajet a été modifié";
        header('Location: /touche_pas_au_klaxon/public/');
        exit;
    }
}

?>