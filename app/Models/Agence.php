<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/bootstrap.php';

class Agence {

//PDO fait le lien entre PHP et MySQL, envoie des requetes QSL, récupère des résultats SQL.
//$this->pdo c'est pour effectuer la connexion avec la BDD
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    /**
     * Récupérer toutes les agences
     * 
     * @return array Liste des agences
     */
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM agences ORDER BY nom_ville");
        return $stmt->fetchAll();
    }

    /**
     * Créer une nouvelle agence dans la base de données (pour l'admin uniquement)
     * 
     * @param string $nom Nom de l'agence
     * @return bool : Retourne "true" si ajout réussi
     */
    //
    public function create($nom)
    {
        //On ajoute une ligne dans la table "agences" et on rempli la colonne "nom_ville"
        //La valeur enregistrée sera injecté dans :nom et devient $nom au execute. 
        $stmt = $this->pdo->prepare("INSERT INTO agences (nom_ville) VALUES (:nom)");
        //si $nom est "Chambery" alors 'nom' => $nom devient 'nom' => 'Chambery'
        return $stmt->execute(['nom' => $nom]);

        //La valeur qui est enregistrée par l'admin est stockée dans $nom et :nom recevra la valeur qui est contenue dans $nom
    }

    /**
     * Récupérer une agence par son ID
     * 
     * @param int $id : Identifiant de l'agence
     * @return array|false Retourne les données de l'agence ou false si non trouvée
     */
    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM agences WHERE id = :id");
        //ON execute la requete avec les vraies valeurs
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Mettre à jour une agence (pour l'admin uniquement)
     * 
     * @param int $id ID de l'agence
     * @param string $nom Nouveau nom de l'agence
     * @return bool True si mise à jour réussie
     */
    public function update($id, $nom)
    {
        $stmt = $this->pdo->prepare("UPDATE agences SET nom_ville = :nom WHERE id = :id");
        return $stmt->execute(['id' => $id, 'nom' => $nom]);
    }

    /**
     * Supprimer une agence (pour l'admin uniquement)
     * 
     * @param int $id ID de l'agence
     * @return bool True si suppression réussie
     */
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM agences WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

?>