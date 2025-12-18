<?php

/**
 * Classe Routeur - Gestion des routes de l'application
 */

namespace Routeur;

class Routeur
{
    /**
     * Routes enregistrées
     */
    private array $routes = [];

    /**
     * Ajoute une route GET
     * 
     * @param string $path Chemin de la route
     * @param string $action Action (Controller@method)
     */
    public function get(string $path, string $action): void
    {
        $this->addRoute('GET', $path, $action);
    }

    /**
     * Ajoute une route POST
     * 
     * @param string $path Chemin de la route
     * @param string $action Action (Controller@method)
     */
    public function post(string $path, string $action): void
    {
        $this->addRoute('POST', $path, $action);
    }

    /**
     * Ajoute une route
     * 
     * @param string $method Méthode HTTP
     * @param string $path Chemin
     * @param string $action Action
     */
    private function addRoute(string $method, string $path, string $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'action' => $action
        ];
    }

    /**
     * Exécute le routeur
     */
    public function run(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];

        // Enlever la query string (?param=value)
        if (false !== $pos = strpos($requestUri, '?')) {
            $requestUri = substr($requestUri, 0, $pos);
        }

        // Enlever BASE_URL du chemin
        $requestUri = str_replace(BASE_URL, '', $requestUri);

        // Enlever /index.php si présent
        $requestUri = str_replace('/index.php', '', $requestUri);

        // S'assurer que le chemin commence par /
        if (empty($requestUri) || $requestUri === '') {
            $requestUri = '/';
        } elseif ($requestUri[0] !== '/') {
            $requestUri = '/' . $requestUri;
        }

        // Chercher la route correspondante
        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $this->matchRoute($route['path'], $requestUri, $params)) {
                $this->executeAction($route['action'], $params);
                return;
            }
        }

        // Aucune route trouvée - 404
        $this->notFound();
    }

    /**
     * Vérifie si une route correspond au chemin demandé
     * 
     * @param string $routePath Chemin de la route
     * @param string $requestUri URI demandée
     * @param array $params Paramètres extraits
     * @return bool True si correspond
     */
    private function matchRoute(string $routePath, string $requestUri, &$params = []): bool
    {
        $params = [];

        // Convertir la route en regex

        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([0-9]+)', $routePath);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $requestUri, $matches)) {

            array_shift($matches);
            $params = $matches;
            return true;
        }

        return false;
    }

    /**
     * Exécute une action (Controller@method)
     * 
     * @param string $action Action à exécuter
     * @param array $params Paramètres
     */
    private function executeAction(string $action, array $params = []): void
    {
        list($controllerName, $method) = explode('@', $action);

        // Construire le nom complet de la classe
        $controllerClass = 'App\\Controller\\' . $controllerName;

        if (!class_exists($controllerClass)) {
            die("Le contrôleur {$controllerClass} n'existe pas !");
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            die("La méthode {$method} n'existe pas dans {$controllerClass} !");
        }

        // Appeler la méthode avec les paramètres
        call_user_func_array([$controller, $method], $params);
    }

    /**
     * Page 404
     */
    private function notFound(): void
    {
        http_response_code(404);
        echo '<h1>404 - Page non trouvée</h1>';
        echo '<p>La page demandée n\'existe pas.</p>';
        echo '<a href="' . BASE_URL . '/">Retour à l\'accueil</a>';
        exit;
    }
}
