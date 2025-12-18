<?php

/**
 * Contrôleur Home
 * Gère la page d'accueil
 */

namespace App\Controller;

use Core\DefaultController;
use App\Model\Trajet;

class HomeController extends DefaultController
{
    /**
     * Page d'accueil
     * Affiche la liste des trajets disponibles
     */
    public function index(): void
    {
        $trajetModel = new Trajet();
        $trajets = $trajetModel->getTrajetsDisponibles();

        $this->render('home/index', [
            'trajets' => $trajets,
            'title' => 'Trajets proposés'
        ]);
    }
}
