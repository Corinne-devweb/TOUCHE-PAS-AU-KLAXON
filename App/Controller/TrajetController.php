<?php

/**
 * Contrôleur Trajet
 * Gère les trajets (création, modification, suppression)
 */

namespace App\Controller;

use Core\DefaultController;
use App\Model\Trajet;
use App\Model\Agence;
use App\Model\Utilisateur;
use Helpers\Session;
use Helpers\Flash;

class TrajetController extends DefaultController
{
    /**
     * Affiche le formulaire de création d'un trajet
     */
    public function create(): void
    {
        // Vérifier que l'utilisateur est connecté
        if (!Session::isLoggedIn()) {
            Flash::error('Vous devez être connecté pour créer un trajet');
            $this->redirect('/login');
        }

        $agenceModel = new Agence();
        $agences = $agenceModel->getAllAgences();

        $utilisateurModel = new Utilisateur();
        $userDb = $utilisateurModel->findUserById(Session::get('user_id'));

        // Récupérer les infos de l'utilisateur connecté
        $user = [
            'id' => Session::get('user_id'),
            'nom' => Session::get('user_nom'),
            'prenom' => Session::get('user_prenom'),
            'email' => Session::get('user_email'),
            'telephone' => $userDb['telephone'] ?? 'Non renseigné'
        ];

        $this->render('trajets/create', [
            'title' => 'Créer un trajet',
            'agences' => $agences,
            'user' => $user
        ]);
    }

    /**
     * Enregistre un nouveau trajet
     */
    public function store(): void
    {
        // Vérifier que l'utilisateur est connecté
        if (!Session::isLoggedIn()) {
            Flash::error('Vous devez être connecté');
            $this->redirect('/login');
        }

        // Vérifier que c'est une requête POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        // Récupérer les données du formulaire
        $data = [
            'id_agence_depart' => (int) $_POST['id_agence_depart'],
            'id_agence_arrivee' => (int) $_POST['id_agence_arrivee'],
            'date_heure_depart' => $_POST['date_depart'] . ' ' . $_POST['heure_depart'],
            'date_heure_arrivee' => $_POST['date_arrivee'] . ' ' . $_POST['heure_arrivee'],
            'nb_places_total' => (int) $_POST['nb_places_total'],
            'nb_places_disponibles' => (int) $_POST['nb_places_total'],
            'id_utilisateur_auteur' => Session::get('user_id')
        ];

        // Validations
        $errors = [];

        if ($data['id_agence_depart'] === $data['id_agence_arrivee']) {
            $errors[] = 'L\'agence de départ et d\'arrivée doivent être différentes';
        }

        if (strtotime($data['date_heure_arrivee']) <= strtotime($data['date_heure_depart'])) {
            $errors[] = 'La date d\'arrivée doit être après la date de départ';
        }

        if ($data['nb_places_total'] < 1 || $data['nb_places_total'] > 8) {
            $errors[] = 'Le nombre de places doit être entre 1 et 8';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                Flash::error($error);
            }
            $this->redirect('/trajets/create');
        }

        // Créer le trajet
        $trajetModel = new Trajet();
        $trajetModel->create($data);

        Flash::success('Le trajet a été créé avec succès');
        $this->redirect('/');
    }

    /**
     * Affiche le formulaire de modification d'un trajet
     */
    public function edit(int $id): void
    {
        // Vérifier que l'utilisateur est connecté
        if (!Session::isLoggedIn()) {
            Flash::error('Vous devez être connecté');
            $this->redirect('/login');
        }

        $trajetModel = new Trajet();
        $trajet = $trajetModel->findTrajetById($id);

        if (!$trajet) {
            Flash::error('Trajet introuvable');
            $this->redirect('/');
        }

        // Vérifier que l'utilisateur est l'auteur du trajet
        if ($trajet['id_utilisateur_auteur'] != Session::get('user_id') && !Session::isAdmin()) {
            Flash::error('Vous n\'êtes pas autorisé à modifier ce trajet');
            $this->redirect('/');
        }

        $agenceModel = new Agence();
        $agences = $agenceModel->getAllAgences();

        $this->render('trajets/edit', [
            'title' => 'Modifier un trajet',
            'trajet' => $trajet,
            'agences' => $agences
        ]);
    }

    /**
     * Met à jour un trajet
     */
    public function update(int $id): void
    {
        // Vérifier que l'utilisateur est connecté
        if (!Session::isLoggedIn()) {
            Flash::error('Vous devez être connecté');
            $this->redirect('/login');
        }

        // Vérifier que c'est une requête POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        $trajetModel = new Trajet();
        $trajet = $trajetModel->findTrajetById($id);

        if (!$trajet) {
            Flash::error('Trajet introuvable');
            $this->redirect('/');
        }

        // Vérifier que l'utilisateur est l'auteur
        if ($trajet['id_utilisateur_auteur'] != Session::get('user_id') && !Session::isAdmin()) {
            Flash::error('Vous n\'êtes pas autorisé à modifier ce trajet');
            $this->redirect('/');
        }

        // Récupérer les données
        $data = [
            'id_agence_depart' => (int) $_POST['id_agence_depart'],
            'id_agence_arrivee' => (int) $_POST['id_agence_arrivee'],
            'date_heure_depart' => $_POST['date_depart'] . ' ' . $_POST['heure_depart'],
            'date_heure_arrivee' => $_POST['date_arrivee'] . ' ' . $_POST['heure_arrivee'],
            'nb_places_total' => (int) $_POST['nb_places_total'],
            'nb_places_disponibles' => (int) $_POST['nb_places_disponibles']
        ];

        // Validations
        $errors = [];

        if ($data['id_agence_depart'] === $data['id_agence_arrivee']) {
            $errors[] = 'L\'agence de départ et d\'arrivée doivent être différentes';
        }

        if (strtotime($data['date_heure_arrivee']) <= strtotime($data['date_heure_depart'])) {
            $errors[] = 'La date d\'arrivée doit être après la date de départ';
        }

        if ($data['nb_places_disponibles'] > $data['nb_places_total']) {
            $errors[] = 'Le nombre de places disponibles ne peut pas dépasser le nombre total';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                Flash::error($error);
            }
            $this->redirect('/trajets/' . $id . '/edit');
        }

        // Mettre à jour
        $trajetModel->updateTrajet($id, $data);

        Flash::success('Le trajet a été modifié');
        $this->redirect('/');
    }

    /**
     * Supprime un trajet
     */
    public function delete(int $id): void
    {
        // Vérifier que l'utilisateur est connecté
        if (!Session::isLoggedIn()) {
            Flash::error('Vous devez être connecté');
            $this->redirect('/login');
        }

        $trajetModel = new Trajet();
        $trajet = $trajetModel->findTrajetById($id);

        if (!$trajet) {
            Flash::error('Trajet introuvable');
            $this->redirect('/');
        }

        // Vérifier que l'utilisateur est l'auteur ou admin
        if ($trajet['id_utilisateur_auteur'] != Session::get('user_id') && !Session::isAdmin()) {
            Flash::error('Vous n\'êtes pas autorisé à supprimer ce trajet');
            $this->redirect('/');
        }

        // Supprimer
        $trajetModel->deleteTrajet($id);

        Flash::success('Le trajet a été supprimé');
        $this->redirect('/');
    }
}
