<?php

/**
 * Autoloader (sans Composer car difficultés à l'installer)
 * Charge automatiquement les classes quand cela est nécessaire
 */

spl_autoload_register(function ($class) {
    // Convertir les namespace en chemin de fichier

    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
