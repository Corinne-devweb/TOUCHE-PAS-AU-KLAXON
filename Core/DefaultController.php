<?php

/**
 * Classe DefaultController - Contrôleur de base
 * Tous les contrôleurs héritent de cette classe
 */

namespace Core;

class DefaultController
{
    /**
     * Affiche une vue avec des données
     * 
     * @param string $view Chemin de la vue (ex: 'home/index')
     * @param array $data Données à passer à la vue
     * @return void
     */
    protected function render(string $view, array $data = []): void
    {
        // Extraction des données pour les rendre accessibles dans la vue
        extract($data);

        // Inclusion de la vue
        $viewPath = TEMPLATES_PATH . '/' . $view . '.php';

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("La vue {$view} est introuvable !");
        }
    }

    /**
     * Redirige vers une URL
     * 
     * @param string $url URL de destination
     * @return void
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    /**
     * Retourne une réponse JSON
     * 
     * @param mixed $data Données à retourner en JSON
     * @param int $statusCode Code HTTP
     * @return void
     */
    protected function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
