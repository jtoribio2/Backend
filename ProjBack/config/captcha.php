
<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$siteKey = $_ENV['TURNSTILE_SITE_KEY'] ?? '';
$secretKey = $_ENV['TURNSTILE_SECRET_KEY'] ?? '';

if ($siteKey === '' || $secretKey === '') {
    throw new RuntimeException(
        'La configuración de Cloudflare Turnstile está incompleta.'
    );
}

return [
    'site_key' => $siteKey,
    'secret_key' => $secretKey,
    'verify_url' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
];
