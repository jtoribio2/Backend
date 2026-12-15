
<?php

use Firebase\JWT\JWT;

require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../model/Usuari.php';

$configJWT = require __DIR__ . '/../config/jwt.php';

$modelUsuari = new Usuari($conexion);

$errorsAuth = [];

$datosFormulario = [
    'usuario' => '',
    'dni' => '',
    'email' => ''
];

/**
 * Comprova que el DNI tingui un format i una lletra correctes.
 */
function validarDni(string $dni): bool
{
    $dni = strtoupper(trim($dni));

    if (!preg_match('/^[0-9]{8}[A-Z]$/', $dni)) {
        return false;
    }

    $lletres = 'TRWAGMYFPDXBNJZSQVHLCKE';
    $numero = (int) substr($dni, 0, 8);
    $lletra = substr($dni, -1);

    return $lletra === $lletres[$numero % 23];
}

/**
 * Registra un usuari nou.
 */
function registrarUsuari(
    Usuari $modelUsuari,
    string $nombre,
    string $dni,
    string $email,
    string $password,
    string $confirmarPassword
): array {
    $errors = [];

    $nombre = trim($nombre);
    $dni = strtoupper(trim($dni));
    $email = trim($email);

    if ($nombre === '') {
        $errors[] = 'El nom d\'usuari és obligatori.';
    } elseif (strlen($nombre) > 100) {
        $errors[] = 'El nom no pot superar els 100 caràcters.';
    }

    if (!validarDni($dni)) {
        $errors[] = 'El DNI no és vàlid.';
    } elseif ($modelUsuari->existeixDni($dni)) {
        $errors[] = 'Aquest DNI ja està registrat.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El correu electrònic no és vàlid.';
    } elseif (strlen($email) > 150) {
        $errors[] = 'El correu electrònic és massa llarg.';
    } elseif ($modelUsuari->existeixEmail($email)) {
        $errors[] = 'Aquest correu electrònic ja està registrat.';
    }

    if ($password !== $confirmarPassword) {
        $errors[] = 'Les contrasenyes no coincideixen.';
    }

    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        $errors[] = 'La contrasenya ha de tenir almenys 8 caràcters, una majúscula, una minúscula i un número.';
    }

    if (!empty($errors)) {
        return $errors;
    }

    try {
        $registrat = $modelUsuari->registrar(
            $nombre,
            $dni,
            $email,
            $password
        );

        if (!$registrat) {
            $errors[] = 'No s\'ha pogut completar el registre.';
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $errors[] = 'Aquest DNI o correu electrònic ja està registrat.';
        } else {
            throw $e;
        }
    }

    return $errors;
}

/**
 * Inicia sessió generant un token JWT.
 */
function iniciarSessio(
    Usuari $modelUsuari,
    string $email,
    string $password,
    array $configJWT
): bool {
    $usuari = $modelUsuari->consultarPerEmail(trim($email));

    if (
        !$usuari ||
        !password_verify($password, $usuari['password'])
    ) {
        return false;
    }

    $ara = time();

    $payload = [
        'iat' => $ara,
        'exp' => $ara + $configJWT['expiration'],
        'sub' => (string) $usuari['id'],
        'nombre' => $usuari['nombre'],
        'email' => $usuari['email'],
        'rol' => $usuari['rol']
    ];

    $token = JWT::encode(
        $payload,
        $configJWT['secret'],
        $configJWT['algorithm']
    );

    return setcookie('access_token', $token, [
        'expires' => $ara + $configJWT['expiration'],
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/**
 * Tanca la sessió eliminant el token JWT.
 */
function tancarSessio(): void
{
    setcookie('access_token', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/**
 * Gestiona els formularis enviats per POST.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accio = $_POST['accion'] ?? '';

    // Registre
    if ($accio === 'registrar') {

        $nombre = trim($_POST['usuario'] ?? '');
        $dni = strtoupper(trim($_POST['dni'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmarPassword = $_POST['confirm_password'] ?? '';

        $datosFormulario = [
            'usuario' => $nombre,
            'dni' => $dni,
            'email' => $email
        ];

        $errorsAuth = registrarUsuari(
            $modelUsuari,
            $nombre,
            $dni,
            $email,
            $password,
            $confirmarPassword
        );

        if (empty($errorsAuth)) {
            header('Location: /practiques/bakend/nf1/00Continguts/ProjBack/login.php?registre=correcte');
            exit;
        }

        // Inici de sessió
    } elseif ($accio === 'iniciar_sessio') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $datosFormulario = [
            'usuario' => '',
            'dni' => '',
            'email' => $email
        ];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $errorsAuth[] = 'El correu electrònic no és vàlid.';
        } elseif ($password === '') {

            $errorsAuth[] = 'La contrasenya és obligatòria.';
        } else {

            $loginCorrecte = iniciarSessio(
                $modelUsuari,
                $email,
                $password,
                $configJWT
            );

            if ($loginCorrecte) {
                header('Location: /practiques/bakend/nf1/00Continguts/ProjBack/viviendas.php');
                exit;
            }

            $errorsAuth[] = 'El correu electrònic o la contrasenya són incorrectes.';
        }

        // Tancament de sessió
    } elseif ($accio === 'tancar_sessio') {

        tancarSessio();

        header('Location: /practiques/bakend/nf1/00Continguts/ProjBack/viviendas.php');
        exit;
    }
}
