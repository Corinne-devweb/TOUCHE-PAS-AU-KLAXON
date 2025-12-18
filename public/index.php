<?php

/**
 * Point d'entrée de l'application
 * Touche Pas Au Klaxon
 */

// Définir la racine du projet
define('ROOT', dirname(__DIR__));

// Charger la configuration
require_once ROOT . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'config.php';

// Charger l'autoloader
require_once ROOT . DIRECTORY_SEPARATOR . 'autoload.php';

// Charger les fonctions utilitaires
require_once ROOT . DIRECTORY_SEPARATOR . 'Helpers' . DIRECTORY_SEPARATOR . 'functions.php';

// Démarrer la session
\Helpers\Session::start();

// Créer le routeur
$router = new \Routeur\Routeur();

// ============================================
// DÉFINITION DES ROUTES
// ============================================

// Route d'accueil (publique)
$router->get('/', 'HomeController@index');

// Routes d'authentification
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

// Routes des trajets (utilisateur connecté)
$router->get('/trajets/create', 'TrajetController@create');
$router->post('/trajets/store', 'TrajetController@store');
$router->get('/trajets/{id}/edit', 'TrajetController@edit');
$router->post('/trajets/{id}/update', 'TrajetController@update');
$router->post('/trajets/{id}/delete', 'TrajetController@delete');

// Routes administrateur
$router->get('/admin/dashboard', 'AdminController@dashboard');
$router->get('/admin/utilisateurs', 'AdminController@utilisateurs');
$router->get('/admin/agences', 'AdminController@agences');
$router->get('/admin/agences/create', 'AdminController@createAgence');
$router->post('/admin/agences/store', 'AdminController@storeAgence');
$router->get('/admin/agences/{id}/edit', 'AdminController@editAgence');
$router->post('/admin/agences/{id}/update', 'AdminController@updateAgence');
$router->post('/admin/agences/{id}/delete', 'AdminController@deleteAgence');
$router->get('/admin/trajets', 'AdminController@trajets');
$router->post('/admin/trajets/{id}/delete', 'AdminController@deleteTrajet');

// Lancer le routeur
$router->run();
