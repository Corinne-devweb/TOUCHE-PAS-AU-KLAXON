<?php

/**
 * Contrôleur Auth
 * Gère l'authentification (connexion/déconnexion)
 */

namespace App\Controller;

use Core\DefaultController;
use App\Model\Utilisateur;
use Helpers\Session;
use Helpers\Flash;

class AuthController extends DefaultController
{
    /**
     * Affiche le formulaire de connexion
     */
    public function showLogin(): void
    {
        // Si déjà connecté, rediriger vers l'accueil
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }

        $this->render('auth/login', [
            'title' => 'Connexion'
        ]);
    }

    /**
     * Traite la connexion
     */
    public function login(): void
    {
        // Vérifier que c'est une requête POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validation basique
        if (empty($email) || empty($password)) {
            Flash::error('Veuillez remplir tous les champs');
            $this->redirect('/login');
        }

        // Vérifier les identifiants
        $utilisateurModel = new Utilisateur();
        $user = $utilisateurModel->checkCredentials($email, $password);

        if ($user) {
            // Connexion réussie - Enregistrer en session
            Session::set('user_id', $user['id_utilisateur']);
            Session::set('user_nom', $user['nom']);
            Session::set('user_prenom', $user['prenom']);
            Session::set('user_email', $user['email']);
            Session::set('user_role', $user['role']);

            Flash::success('Connexion réussie ! Bienvenue ' . $user['prenom']);

            // Rediriger selon le rôle
            if ($user['role'] === 'administrateur') {
                $this->redirect('/admin/dashboard');
            } else {
                $this->redirect('/');
            }
        } else {
            Flash::error('Email ou mot de passe incorrect');
            $this->redirect('/login');
        }
    }

    /**
     * Déconnexion
     */
    public function logout(): void
    {
        Session::destroy();
        Flash::success('Vous êtes déconnecté');
        $this->redirect('/');
    }
}
