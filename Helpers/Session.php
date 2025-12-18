<?php

/**
 * Classe Session - Gestion des sessions
 */

namespace Helpers;

class Session
{
    /**
     * Démarre la session
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }
    }

    /**
     * Définit une valeur en session
     * 
     * @param string $key Clé
     * @param mixed $value Valeur
     */
    public static function set(string $key, $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Récupère une valeur de la session
     * 
     * @param string $key Clé
     * @param mixed $default Valeur par défaut
     * @return mixed Valeur ou default
     */
    public static function get(string $key, $default = null)
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Vérifie si une clé existe en session
     * 
     * @param string $key Clé
     * @return bool True si existe
     */
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Supprime une valeur de la session
     * 
     * @param string $key Clé
     */
    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    /**
     * Détruit la session
     */
    public static function destroy(): void
    {
        self::start();
        session_destroy();
        $_SESSION = [];
    }

    /**
     * Vérifie si l'utilisateur est connecté
     * 
     * @return bool True si connecté
     */
    public static function isLoggedIn(): bool
    {
        return self::has('user_id');
    }

    /**
     * Vérifie si l'utilisateur est administrateur
     * 
     * @return bool True si admin
     */
    public static function isAdmin(): bool
    {
        return self::get('user_role') === 'administrateur';
    }
}
