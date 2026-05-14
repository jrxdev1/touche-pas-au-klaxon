<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/bootstrap.php';

class User {

//PDO fait le lien entre PHP et MySQL, envoie des requetes QSL, récupère des résultats SQL.
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    /**
     * Récupérer un utilisateur par son email
     * 
     * @param string $email Email de l'utilisateur
     * @return array|false retourne les données de l'utilisateur ou false si non trouvé
     */
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    /**
     * Récupérer tous les utilisateurs (pour l'admin uniquement)
     * 
     * @return array Liste des utilisateurs
     */
    public function getAll () {
        $stmt = $this->pdo->query("SELECT * FROM users");
        return $stmt->fetchAll();
    }
}

?>