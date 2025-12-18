<?php

/**
 * Fonctions utilitaires globales
 */

/**
 * Échappe les caractères HTML
 * 
 * @param string $string Chaîne à échapper
 * @return string Chaîne échappée
 */
function e(string $string): string
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige vers une URL
 * 
 * @param string $url URL de destination
 */
function redirect(string $url): void
{
    header('Location: ' . BASE_URL . $url);
    exit;
}

/**
 * Formate une date
 * 
 * @param string $date Date à formater
 * @param string $format Format de sortie
 * @return string Date formatée
 */
function formatDate(string $date, string $format = 'd/m/Y'): string
{
    return date($format, strtotime($date));
}

/**
 * Formate une date et heure
 * 
 * @param string $datetime Date/heure à formater
 * @return string Date/heure formatée
 */
function formatDateTime(string $datetime): string
{
    return date('d/m/Y à H:i', strtotime($datetime));
}

/**
 * Vérifie si l'utilisateur est connecté
 * 
 * @return bool True si connecté
 */
function isLoggedIn(): bool
{
    return \Helpers\Session::isLoggedIn();
}

/**
 * Vérifie si l'utilisateur est admin
 * 
 * @return bool True si admin
 */
function isAdmin(): bool
{
    return \Helpers\Session::isAdmin();
}

/**
 * Récupère l'utilisateur connecté
 * 
 * @return array|null Données utilisateur ou null
 */
function currentUser(): ?array
{
    if (isLoggedIn()) {
        return [
            'id' => \Helpers\Session::get('user_id'),
            'nom' => \Helpers\Session::get('user_nom'),
            'prenom' => \Helpers\Session::get('user_prenom'),
            'email' => \Helpers\Session::get('user_email'),
            'role' => \Helpers\Session::get('user_role')
        ];
    }
    return null;
}
