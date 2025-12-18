<?php

/**
 * Contrôleur Admin
 * Gère le tableau de bord administrateur
 */

namespace App\Controller;

use Core\DefaultController;
use App\Model\Utilisateur;
use App\Model\Agence;
use App\Model\Trajet;
use Helpers\Session;
use Helpers\Flash;

class AdminController extends DefaultController
{
    /**
     * Vérifie que l'utilisateur est admin
     * Appelé au début de chaque méthode
     */
    private function checkAdmin(): void
    {
        if (!Session::isLoggedIn() || !Session::isAdmin()) {
            Flash::error('Accès refusé. Réservé aux administrateurs.');
            $this->redirect('/');
        }
    }

    /**
     * Tableau de bord administrateur
     */
    public function dashboard(): void
    {
        $this->checkAdmin();

        $utilisateurModel = new Utilisateur();
        $agenceModel = new Agence();
        $trajetModel = new Trajet();

        $stats = [
            'nb_utilisateurs' => $utilisateurModel->count(),
            'nb_agences' => $agenceModel->count(),
            'nb_trajets_disponibles' => $trajetModel->countDisponibles()
        ];

        $this->render('admin/dashboard', [
            'title' => 'Tableau de bord',
            'stats' => $stats
        ]);
    }

    /**
     * Liste des utilisateurs
     */
    public function utilisateurs(): void
    {
        $this->checkAdmin();

        $utilisateurModel = new Utilisateur();
        $utilisateurs = $utilisateurModel->getAllUsers();

        $this->render('admin/utilisateurs', [
            'title' => 'Gestion des utilisateurs',
            'utilisateurs' => $utilisateurs
        ]);
    }

    /**
     * Liste des agences
     */
    public function agences(): void
    {
        $this->checkAdmin();

        $agenceModel = new Agence();
        $agences = $agenceModel->getAllAgences();

        $this->render('admin/agences', [
            'title' => 'Gestion des agences',
            'agences' => $agences
        ]);
    }

    /**
     * Formulaire de création d'agence
     */
    public function createAgence(): void
    {
        $this->checkAdmin();

        $this->render('admin/agences_form', [
            'title' => 'Créer une agence',
            'agence' => null
        ]);
    }

    /**
     * Enregistre une nouvelle agence
     */
    public function storeAgence(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/agences');
        }

        $nomVille = trim($_POST['nom_ville'] ?? '');

        // Validation
        if (empty($nomVille)) {
            Flash::error('Le nom de la ville est obligatoire');
            $this->redirect('/admin/agences/create');
        }

        $agenceModel = new Agence();

        // Vérifier si l'agence existe déjà
        if ($agenceModel->existsByName($nomVille)) {
            Flash::error('Cette agence existe déjà');
            $this->redirect('/admin/agences/create');
        }

        // Créer l'agence
        $agenceModel->create($nomVille);

        Flash::success('L\'agence a été créée avec succès');
        $this->redirect('/admin/agences');
    }

    /**
     * Formulaire de modification d'agence
     */
    public function editAgence(int $id): void
    {
        $this->checkAdmin();

        $agenceModel = new Agence();
        $agence = $agenceModel->findAgenceById($id);

        if (!$agence) {
            Flash::error('Agence introuvable');
            $this->redirect('/admin/agences');
        }

        $this->render('admin/agences_form', [
            'title' => 'Modifier une agence',
            'agence' => $agence
        ]);
    }

    /**
     * Met à jour une agence
     */
    public function updateAgence(int $id): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/agences');
        }

        $agenceModel = new Agence();
        $agence = $agenceModel->findAgenceById($id);

        if (!$agence) {
            Flash::error('Agence introuvable');
            $this->redirect('/admin/agences');
        }

        $nomVille = trim($_POST['nom_ville'] ?? '');

        // Validation
        if (empty($nomVille)) {
            Flash::error('Le nom de la ville est obligatoire');
            $this->redirect('/admin/agences/' . $id . '/edit');
        }

        // Mettre à jour
        $agenceModel->updateAgence($id, $nomVille);

        Flash::success('L\'agence a été modifiée avec succès');
        $this->redirect('/admin/agences');
    }

    /**
     * Supprime une agence
     */
    public function deleteAgence(int $id): void
    {
        $this->checkAdmin();

        $agenceModel = new Agence();
        $agence = $agenceModel->findAgenceById($id);

        if (!$agence) {
            Flash::error('Agence introuvable');
            $this->redirect('/admin/agences');
        }

        // Supprimer
        try {
            $agenceModel->deleteAgence($id);
            Flash::success('L\'agence a été supprimée');
        } catch (\Exception $e) {
            Flash::error('Impossible de supprimer cette agence (trajets associés)');
        }

        $this->redirect('/admin/agences');
    }

    /**
     * Liste de tous les trajets (admin)
     */
    public function trajets(): void
    {
        $this->checkAdmin();

        $trajetModel = new Trajet();
        $trajets = $trajetModel->getAllTrajets();

        $this->render('admin/trajets', [
            'title' => 'Gestion des trajets',
            'trajets' => $trajets
        ]);
    }

    /**
     * Supprime un trajet (admin)
     */
    public function deleteTrajet(int $id): void
    {
        $this->checkAdmin();

        $trajetModel = new Trajet();
        $trajet = $trajetModel->findTrajetById($id);

        if (!$trajet) {
            Flash::error('Trajet introuvable');
            $this->redirect('/admin/trajets');
        }

        // Supprimer
        $trajetModel->deleteTrajet($id);

        Flash::success('Le trajet a été supprimé');
        $this->redirect('/admin/trajets');
    }
}
