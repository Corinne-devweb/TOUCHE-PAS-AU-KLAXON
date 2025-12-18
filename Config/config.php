<?php

/**
 * Fichier de configuration de l'application
 * Touche Pas Au Klaxon - Application de covoiturage
 */

// Empêche l'accès direct à ce fichier
defined('ROOT') or exit('Accès direct interdit');

// ============================================
// CONFIGURATION DE LA BASE DE DONNÉES
// ============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'covoiturage');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ============================================
// CONFIGURATION DE L'APPLICATION
// ============================================
define('APP_NAME', 'Touche Pas Au Klaxon');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // development ou production

// ============================================
// CHEMINS DE L'APPLICATION
// ============================================
define('PUBLIC_PATH', ROOT . '/public');
define('TEMPLATES_PATH', ROOT . '/templates');
define('BASE_URL', '/touche-pas-au-klaxon/public');

// ============================================
// CONFIGURATION DES SESSIONS
// ============================================
define('SESSION_NAME', 'TPAK_SESSION');
define('SESSION_LIFETIME', 3600);

// ============================================
// CONFIGURATION DE LA SÉCURITÉ
// ============================================

define('SECRET_KEY', 'votre-cle-secrete-a-changer-123456');

// ============================================
// GESTION DES ERREURS
// ============================================
if (APP_ENV === 'development') {
    // En développement : afficher toutes les erreurs
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    // En production : masquer les erreurs
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ============================================
// FUSEAU HORAIRE
// ============================================
date_default_timezone_set('Europe/Paris');
