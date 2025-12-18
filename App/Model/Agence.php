<?php

/**
 * Modèle Agence
 * Gère les opérations liées aux agences (villes)
 */

namespace App\Model;

use Core\DefaultModel;

class Agence extends DefaultModel
{
    /**
     * Récupère toutes les agences
     * 
     * @return array Liste des agences
     */
    public function getAllAgences(): array
    {
        $sql = "SELECT * FROM agence ORDER BY nom_ville";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Récupère une agence par son ID
     * 
     * @param int $id ID de l'agence
     * @return array|false Agence ou false
     */
    public function findAgenceById(int $id): array|false
    {
        return parent::findById('agence', $id, 'id_agence');
    }

    /**
     * Crée une nouvelle agence
     * 
     * @param string $nomVille Nom de la ville
     * @return int ID de l'agence créée
     */
    public function create(string $nomVille): int
    {
        return parent::insert('agence', [
            'nom_ville' => $nomVille
        ]);
    }

    /**
     * Met à jour une agence
     * 
     * @param int $id ID de l'agence
     * @param string $nomVille Nouveau nom de la ville
     * @return bool True si succès
     */
    public function updateAgence(int $id, string $nomVille): bool
    {
        return parent::update('agence', $id, [
            'nom_ville' => $nomVille
        ], 'id_agence');
    }

    /**
     * Supprime une agence
     * 
     * @param int $id ID de l'agence
     * @return bool True si succès
     */
    public function deleteAgence(int $id): bool
    {
        return parent::delete('agence', $id, 'id_agence');
    }

    /**
     * Vérifie si une agence existe par son nom
     * 
     * @param string $nomVille Nom de la ville
     * @return bool True si existe
     */
    public function existsByName(string $nomVille): bool
    {
        $sql = "SELECT COUNT(*) as total FROM agence WHERE nom_ville = :nom_ville";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['nom_ville' => $nomVille]);
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }

    /**
     * Compte le nombre d'agences
     * 
     * @return int Nombre d'agences
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as total FROM agence";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return (int) $result['total'];
    }
}
