
<?php

/**
 * Punt d'entrada del login de HABITATE.
 *
 * Si l'usuari ja està autenticat, el redirigim
 * directament a la pàgina principal.
 */

// Comprovem si existeix una sessió autenticada.
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/auth.php';

// Evitem tornar a mostrar el login si ja està connectat.
if ($usuariAutenticat !== null) {
    header('Location: ' . BASE_PATH . 'viviendas.php');
    exit;
}

// Carreguem el controlador i la vista.
require_once __DIR__ . '/controller/AuthController.php';

require_once __DIR__ . '/views/login.php';
