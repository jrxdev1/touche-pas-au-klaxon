<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/bootstrap.php';

class Agence {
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
    public function create($nom)
    {
        $stmt = $this->pdo->prepare("INSERT INTO agences (nom_ville) VALUES (:nom)");
        return $stmt->execute(['nom' => $nom]);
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