<?php

/**
 * Classe Flash - Gestion des messages flash
 */

namespace Helpers;

class Flash
{
    /**
     * Ajoute un message flash
     * 
     * @param string $type Type de message (success, error, warning, info)
     * @param string $message Message à afficher
     */
    public static function set(string $type, string $message): void
    {
        Session::start();
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Ajoute un message de succès
     * 
     * @param string $message Message
     */
    public static function success(string $message): void
    {
        self::set('success', $message);
    }

    /**
     * Ajoute un message d'erreur
     * 
     * @param string $message Message
     */
    public static function error(string $message): void
    {
        self::set('danger', $message);
    }

    /**
     * Ajoute un message d'avertissement
     * 
     * @param string $message Message
     */
    public static function warning(string $message): void
    {
        self::set('warning', $message);
    }

    /**
     * Ajoute un message d'information
     * 
     * @param string $message Message
     */
    public static function info(string $message): void
    {
        self::set('info', $message);
    }

    /**
     * Récupère et supprime le message flash
     * 
     * @return array|null Message flash ou null
     */
    public static function get(): ?array
    {
        Session::start();
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    /**
     * Vérifie s'il y a un message flash
     * 
     * @return bool True s'il y a un message
     */
    public static function has(): bool
    {
        Session::start();
        return isset($_SESSION['flash']);
    }

    /**
     * Affiche le message flash en HTML
     * 
     * @return string HTML du message
     */
    public static function display(): string
    {
        $flash = self::get();
        if ($flash) {
            return sprintf(
                '<div class="alert alert-%s alert-dismissible fade show" role="alert">
                    %s
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>',
                htmlspecialchars($flash['type']),
                htmlspecialchars($flash['message'])
            );
        }
        return '';
    }
}
