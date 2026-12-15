
<?php

/**
 * Configuració dels tokens JWT de HABITATE.
 */

// Carreguem l'autoload de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Carreguem les variables del fitxer .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

// Recuperem la configuració JWT
$secret = $_ENV['JWT_SECRET'] ?? '';
$algorithm = $_ENV['JWT_ALGORITHM'] ?? 'HS256';
$expiration = (int) ($_ENV['JWT_EXPIRATION'] ?? 2400);

// Comprovem que existeixi la clau secreta
if ($secret === '') {
    throw new RuntimeException('La variable JWT_SECRET no està configurada.');
}

return [
    'secret' => $secret,
    'algorithm' => $algorithm,
    'expiration' => $expiration,
];
