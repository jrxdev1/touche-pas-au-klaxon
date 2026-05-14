<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/bootstrap.php';

class Trajet {

//PDO fait le lien entre PHP et MySQL, envoie des requetes QSL, récupère des résultats SQL.
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    /**
     * Récupérer tous les trajets disponibles (avec infos conducteur, ville, places libres, dates et agences)
     * 
     * @return array Liste des trajets disposnibles
     */

    public function getTrajetsDisponibles()
    {
        //Stocker la requête SQL dans une variable
        //On crée 2 alias pour utiliser nom_ville pour les départs et les arrivées
        //On créé un raccourci t pour trajets, u pour users, a1 et a2 pour agences
        $sql = "SELECT t.*, 
                   a1.nom_ville AS depart,
                   a2.nom_ville AS arrivee,
                   u.nom,
                   u.prenom,
                   u.telephone,
                   u.email
            FROM trajets t
            JOIN agences a1 ON t.depart_agence_id = a1.id
            JOIN agences a2 ON t.arrivee_agence_id = a2.id
            JOIN users u ON t.conducteur_id = u.id
            WHERE t.places_libres > 0
            AND t.date_depart > NOW()
            ORDER BY t.date_depart ASC";

        $stmt = $this->pdo->query($sql);

        //Retourner tous les résultats (tous les trajets disponibles)
        return $stmt->fetchAll();
    }

    /**
     * Créer un nouveau trajet dans la base de données
     * 
     * @param array $data Données du trajet (départ, arrivée, dates, places, etc.)
     * @return bool Retourne "true" si ajout réussi
     */

    public function createTrajet ($data) {
        $sql = "INSERT INTO trajets (depart_agence_id, arrivee_agence_id, date_depart, date_arrivee, places_totales, places_libres, conducteur_id)
        VALUES (:depart, :arrivee, :date_depart, :date_arrivee, :places, :places, :user_id)";

        $stmt = $this->pdo->prepare($sql);

        //On remplace les :depart, :arrivee, etc. par les vraies valeurs
        return $stmt->execute([
            'depart' => $data['depart'],
            'arrivee' => $data['arrivee'],
            'date_depart' => $data['date_depart'],
            'date_arrivee' => $data['date_arrivee'],
            'places' => $data['places'],
            'user_id' => $data['user_id']
        ]);
    }

    /**
     * Récupérer un trajet par son ID
     * 
     * @param int $id Identifiant du trajet
     * @return array|false Retourne les données du trajet ou false si non trouvé
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM trajets WHERE id = :id");
        $stmt->execute(['id' => $id]);

        //Retourner le trajet à l'aide de son ID
        return $stmt->fetch();
    }

    /**
     * Supprimer un trajet
     * 
     * Vérifie que le trajet appartient à l'utilisateur connecté
     * 
     * @param int $id ID du trajet
     * @return bool True si suppression réussie
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM trajets WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Mettre à jour un trajet
     * 
     * Vérifie que le trajet appartient à l'utilisateur connecté
     * 
     * @param array $data Données du trajet (départ, arrivée, dates, places, etc.)
     * @return bool True si mise à jour réussie
     */
    public function updateTrajet($data) {
        $sql = "UPDATE trajets SET
        depart_agence_id = :depart,
        arrivee_agence_id =:arrivee,
        date_depart = :date_depart,
        date_arrivee = :date_arrivee,
        places_totales = :places,
        places_libres = :places
        WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $data['id'],
            'depart' => $data['depart'],
            'arrivee' => $data['arrivee'],
            'date_depart' => $data['date_depart'],
            'date_arrivee' => $data['date_arrivee'],
            'places' => $data['places'],
        ]);
    }

    /**
     * Récupérer tous les trajets (pour l'admin uniquement)
     * 
     * @return array Liste de tous les trajetss
     */

    public function getAll() {
        
        $sql = "SELECT t.*, a1.nom_ville AS depart, a2.nom_ville AS arrivee
            FROM trajets t
            JOIN agences a1 ON t.depart_agence_id = a1.id
            JOIN agences a2 ON t.arrivee_agence_id = a2.id
            ORDER BY t.date_depart ASC";
        
        return $this->pdo->query($sql)->fetchAll();
    }
}
?>