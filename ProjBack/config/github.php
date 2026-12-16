
<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$clientId = $_ENV['GITHUB_CLIENT_ID'] ?? '';
$clientSecret = $_ENV['GITHUB_CLIENT_SECRET'] ?? '';
$redirectUri = $_ENV['GITHUB_REDIRECT_URI'] ?? '';

if (
    $clientId === '' ||
    $clientSecret === '' ||
    $redirectUri === ''
) {
    throw new RuntimeException(
        'La configuració OAuth de GitHub està incompleta.'
    );
}

return [
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'redirect_uri' => $redirectUri
];
