<?php

/**
 * Classe DefaultModel - Modèle de base
 * Tous les modèles héritent de cette classe
 */

namespace Core;

use PDO;

class DefaultModel
{
    /**
     * Instance de la base de données
     */
    protected PDO $db;

    /**
     * Constructeur
     * Initialise la connexion à la base de données
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getPdo();
    }

    /**
     * Récupère tous les enregistrements d'une table
     * 
     * @param string $table Nom de la table
     * @return array Liste des enregistrements
     */
    protected function getAll(string $table): array
    {
        $sql = "SELECT * FROM {$table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Récupère un enregistrement par son ID
     * 
     * @param string $table Nom de la table
     * @param int $id ID de l'enregistrement
     * @param string $primaryKey Nom de la clé primaire
     * @return array|false Enregistrement trouvé ou false
     */
    protected function findById(string $table, int $id, string $primaryKey = 'id'): array|false
    {
        $sql = "SELECT * FROM {$table} WHERE {$primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Insère un nouvel enregistrement
     * 
     * @param string $table Nom de la table
     * @param array $data Données à insérer
     * @return int ID de l'enregistrement créé
     */
    protected function insert(string $table, array $data): int
    {
        $fields = array_keys($data);
        $values = ':' . implode(', :', $fields);
        $fields = implode(', ', $fields);

        $sql = "INSERT INTO {$table} ({$fields}) VALUES ({$values})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Met à jour un enregistrement
     * 
     * @param string $table Nom de la table
     * @param int $id ID de l'enregistrement
     * @param array $data Données à mettre à jour
     * @param string $primaryKey Nom de la clé primaire
     * @return bool True si succès
     */
    protected function update(string $table, int $id, array $data, string $primaryKey = 'id'): bool
    {
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[] = "{$key} = :{$key}";
        }
        $fields = implode(', ', $fields);

        $sql = "UPDATE {$table} SET {$fields} WHERE {$primaryKey} = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Supprime un enregistrement
     * 
     * @param string $table Nom de la table
     * @param int $id ID de l'enregistrement
     * @param string $primaryKey Nom de la clé primaire
     * @return bool True si succès
     */
    protected function delete(string $table, int $id, string $primaryKey = 'id'): bool
    {
        $sql = "DELETE FROM {$table} WHERE {$primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
