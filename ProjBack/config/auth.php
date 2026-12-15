
<?php

/**
 * Autenticació de HABITATE mitjançant JWT.
 *
 * Verifica el token i recupera les dades actuals
 * de l'usuari i el seu rol des de MySQL.
 */

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Carreguem les dependències
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/../model/Usuari.php';

// Carreguem la configuració JWT
$configJWT = require __DIR__ . '/jwt.php';

// Inicialitzem l'usuari autenticat
$usuariAutenticat = null;

// Recuperem el token
$token = $_COOKIE['access_token'] ?? null;

// Si no hi ha token, l'usuari és visitant
if (empty($token)) {
    return;
}

try {

    // Verifiquem la signatura i la caducitat
    $decoded = JWT::decode(
        $token,
        new Key(
            $configJWT['secret'],
            $configJWT['algorithm']
        )
    );

    // Comprovem que el token tingui identificador
    if (empty($decoded->sub)) {
        throw new UnexpectedValueException('Token sense identificador.');
    }

    // Recuperem l'usuari actual de la base de dades
    $modelUsuari = new Usuari($conexion);

    $usuari = $modelUsuari->consultarPerId(
        (int) $decoded->sub
    );

    // Si l'usuari ja no existeix, el token no és vàlid
    if (!$usuari) {
        throw new UnexpectedValueException('L\'usuari no existeix.');
    }

    // Comprovem que el rol sigui vàlid
    if (!in_array($usuari['rol'], ['USER', 'ADMIN'], true)) {
        throw new UnexpectedValueException('Rol d\'usuari no vàlid.');
    }

    // Guardem les dades actuals de l'usuari autenticat
    $usuariAutenticat = [
        'id' => (int) $usuari['id'],
        'nombre' => $usuari['nombre'],
        'dni' => $usuari['dni'],
        'email' => $usuari['email'],
        'rol' => $usuari['rol']
    ];
} catch (UnexpectedValueException | DomainException $e) {

    // El token és invàlid o ha caducat
    $usuariAutenticat = null;

    // Eliminem la cookie invàlida
    setcookie('access_token', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}
