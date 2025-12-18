<?php

/**
 * Modèle Utilisateur
 * Gère les opérations liées aux utilisateurs
 */

namespace App\Model;

use Core\DefaultModel;

class Utilisateur extends DefaultModel
{
    /**
     * Trouve un utilisateur par son email
     * 
     * @param string $email Email de l'utilisateur
     * @return array|false Utilisateur trouvé ou false
     */
    public function findByEmail(string $email): array|false
    {
        $sql = "SELECT * FROM utilisateur WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Récupère tous les utilisateurs
     * 
     * @return array Liste des utilisateurs
     */
    public function getAllUsers(): array
    {
        $sql = "SELECT id_utilisateur, nom, prenom, email, telephone, role 
                FROM utilisateur 
                ORDER BY nom, prenom";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Récupère un utilisateur par son ID
     * 
     * @param int $id ID de l'utilisateur
     * @return array|false Utilisateur ou false
     */
    public function findUserById(int $id): array|false
    {
        return parent::findById('utilisateur', $id, 'id_utilisateur');
    }

    /**
     * Vérifie les identifiants de connexion
     * 
     * @param string $email Email
     * @param string $password Mot de passe
     * @return array|false Utilisateur si valide, false sinon
     */
    public function checkCredentials(string $email, string $password): array|false
    {
        $user = $this->findByEmail($email);

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }

        return false;
    }

    /**
     * Compte le nombre d'utilisateurs
     * 
     * @return int Nombre d'utilisateurs
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as total FROM utilisateur";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return (int) $result['total'];
    }
}
