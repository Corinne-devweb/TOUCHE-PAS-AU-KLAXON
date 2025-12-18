<?php

/**
 * Classe Database - Gestion de la connexion à la base de données
 * Pattern Singleton : une seule instance de connexion PDO
 */

namespace Core;

use PDO;
use PDOException;

class Database
{
    /**
     * Instance unique de la classe (Singleton)
     */
    private static ?Database $instance = null;

    /**
     * Connexion PDO
     */
    private PDO $pdo;

    /**
     * Constructeur privé (Singleton)
     * Établit la connexion à la base de données
     */
    private function __construct()
    {
        try {

            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );

            // Options de configuration PDO
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            // Création de la connexion PDO
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données : ' . $e->getMessage());
        }
    }

    /**
     * Récupère l'instance unique de Database (Singleton)
     * 
     * @return Database Instance unique
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Récupère la connexion PDO
     * 
     * @return PDO Connexion PDO
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * Exécute une requête SELECT et retourne tous les résultats
     * 
     * @param string $sql Requête SQL
     * @param array $params Paramètres de la requête
     * @return array Résultats de la requête
     */
    public function query(string $sql, array $params = []): array
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            die('Erreur lors de l\'exécution de la requête : ' . $e->getMessage());
        }
    }

    /**
     * Exécute une requête SELECT et retourne un seul résultat
     * 
     * @param string $sql Requête SQL
     * @param array $params Paramètres de la requête
     * @return array|false Résultat de la requête ou false
     */
    public function querySingle(string $sql, array $params = []): array|false
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch();
        } catch (PDOException $e) {
            die('Erreur lors de l\'exécution de la requête : ' . $e->getMessage());
        }
    }

    /**
     * Exécute une requête INSERT, UPDATE ou DELETE
     * 
     * @param string $sql Requête SQL
     * @param array $params Paramètres de la requête
     * @return bool True si succès
     */
    public function execute(string $sql, array $params = []): bool
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            die('Erreur lors de l\'exécution de la requête : ' . $e->getMessage());
        }
    }

    /**
     * Récupère l'ID du dernier enregistrement inséré
     * 
     * @return string ID du dernier enregistrement
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Empêche le clonage de l'instance (Singleton)
     */
    private function __clone() {}

    /**
     * Empêche la désérialisation de l'instance (Singleton)
     */
    public function __wakeup()
    {
        throw new \Exception("Impossible de désérialiser un singleton");
    }
}
