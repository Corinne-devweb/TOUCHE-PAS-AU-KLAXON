<?php

/**
 * Modèle Trajet
 * Gère les opérations liées aux trajets
 */

namespace App\Model;

use Core\DefaultModel;

class Trajet extends DefaultModel
{
    /**
     * Récupère les trajets disponibles (avec places et futurs)
     * 
     * @return array Liste des trajets disponibles
     */
    public function getTrajetsDisponibles(): array
    {
        $sql = "SELECT * FROM trajets_disponibles";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Récupère tous les trajets (admin)
     * 
     * @return array Liste de tous les trajets
     */
    public function getAllTrajets(): array
    {
        $sql = "SELECT 
                    t.id_trajet,
                    t.date_heure_depart,
                    t.date_heure_arrivee,
                    t.nb_places_total,
                    t.nb_places_disponibles,
                    ad.nom_ville AS ville_depart,
                    aa.nom_ville AS ville_arrivee,
                    u.prenom,
                    u.nom,
                    u.email,
                    t.id_utilisateur_auteur
                FROM trajet t
                INNER JOIN agence ad ON t.id_agence_depart = ad.id_agence
                INNER JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
                INNER JOIN utilisateur u ON t.id_utilisateur_auteur = u.id_utilisateur
                ORDER BY t.date_heure_depart DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Récupère un trajet par son ID
     * 
     * @param int $id ID du trajet
     * @return array|false Trajet ou false
     */
    public function findTrajetById(int $id): array|false
    {
        $sql = "SELECT 
                    t.*,
                    ad.nom_ville AS ville_depart,
                    aa.nom_ville AS ville_arrivee,
                    u.nom,
                    u.prenom,
                    u.email,
                    u.telephone
                FROM trajet t
                INNER JOIN agence ad ON t.id_agence_depart = ad.id_agence
                INNER JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
                INNER JOIN utilisateur u ON t.id_utilisateur_auteur = u.id_utilisateur
                WHERE t.id_trajet = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crée un nouveau trajet
     * 
     * @param array $data Données du trajet
     * @return int ID du trajet créé
     */
    public function create(array $data): int
    {
        return parent::insert('trajet', [
            'date_heure_depart' => $data['date_heure_depart'],
            'date_heure_arrivee' => $data['date_heure_arrivee'],
            'nb_places_total' => $data['nb_places_total'],
            'nb_places_disponibles' => $data['nb_places_disponibles'],
            'id_utilisateur_auteur' => $data['id_utilisateur_auteur'],
            'id_agence_depart' => $data['id_agence_depart'],
            'id_agence_arrivee' => $data['id_agence_arrivee']
        ]);
    }

    /**
     * Met à jour un trajet
     * 
     * @param int $id ID du trajet
     * @param array $data Nouvelles données
     * @return bool True si succès
     */
    public function updateTrajet(int $id, array $data): bool
    {
        return parent::update('trajet', $id, [
            'date_heure_depart' => $data['date_heure_depart'],
            'date_heure_arrivee' => $data['date_heure_arrivee'],
            'nb_places_total' => $data['nb_places_total'],
            'nb_places_disponibles' => $data['nb_places_disponibles'],
            'id_agence_depart' => $data['id_agence_depart'],
            'id_agence_arrivee' => $data['id_agence_arrivee']
        ], 'id_trajet');
    }

    /**
     * Supprime un trajet
     * 
     * @param int $id ID du trajet
     * @return bool True si succès
     */
    public function deleteTrajet(int $id): bool
    {
        return parent::delete('trajet', $id, 'id_trajet');
    }

    /**
     * Compte le nombre de trajets disponibles
     * 
     * @return int Nombre de trajets
     */
    public function countDisponibles(): int
    {
        $sql = "SELECT COUNT(*) as total FROM trajets_disponibles";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return (int) $result['total'];
    }
}
