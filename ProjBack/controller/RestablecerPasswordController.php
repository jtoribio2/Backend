
<?php

/**
 * Controlador para restablecer la contraseña de HABITATE.
 */

// Iniciamos la sesión.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargamos configuración, conexión y modelo.
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../model/Usuari.php';

// Inicializamos el modelo.
$modelUsuari = new Usuari($conexion);

// Creamos el token CSRF.
if (empty($_SESSION['csrf_restablecer_password'])) {
    $_SESSION['csrf_restablecer_password'] = bin2hex(random_bytes(32));
}

// Recuperamos el token de la URL o del formulario.
$token = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['token'] ?? '')
    : ($_GET['token'] ?? '');

// Comprobamos que el token tenga el formato esperado.
$tokenValido = is_string($token)
    && preg_match('/^[a-f0-9]{64}$/', $token) === 1;

// Si el token no tiene un formato válido, no continuamos.
if (!$tokenValido) {
    $tokenValido = false;
} else {
    // Consultamos el hash del token en la base de datos.
    $tokenHash = hash('sha256', $token);

    $datosToken = $modelUsuari->consultarTokenRecuperacio(
        $tokenHash
    );

    $tokenValido = $datosToken !== false;
}

// Procesamos el formulario.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Comprobamos el CSRF.
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($csrfToken) ||
        !hash_equals(
            $_SESSION['csrf_restablecer_password'],
            $csrfToken
        )
    ) {
        http_response_code(403);
        exit('Solicitud no válida.');
    }

    // Comprobamos que el enlace siga siendo válido.
    if (!$tokenValido) {
        $_SESSION['reset_password_message'] =
            'El enlace no es válido o ha caducado. Solicita uno nuevo.';

        header('Location: ' . BASE_PATH . 'recuperar-password.php');
        exit;
    }

    // Recuperamos las contraseñas.
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validamos los campos.
    if (!is_string($password) || !is_string($confirmPassword)) {
        $_SESSION['reset_password_message'] =
            'Los datos introducidos no son válidos.';
    } elseif (strlen($password) < 8) {
        $_SESSION['reset_password_message'] =
            'La contraseña debe tener al menos 8 caracteres.';
    } elseif ($password !== $confirmPassword) {
        $_SESSION['reset_password_message'] =
            'Las contraseñas no coinciden.';
    } else {

        // Restablecemos la contraseña.
        $resultado = $modelUsuari->restablirPassword(
            hash('sha256', $token),
            $password
        );

        if ($resultado) {

            // Eliminamos los datos temporales de la sesión.
            unset($_SESSION['csrf_restablecer_password']);

            $_SESSION['login_message'] =
                'Tu contraseña se ha restablecido correctamente. Ya puedes iniciar sesión.';

            header('Location: ' . BASE_PATH . 'login.php');
            exit;
        }

        $_SESSION['reset_password_message'] =
            'No se ha podido restablecer la contraseña. Solicita un nuevo enlace.';
    }

    // Volvemos al formulario conservando el token.
    header(
        'Location: ' . BASE_PATH
        . 'restablecer-password.php?token='
        . urlencode($token)
    );
    exit;
}

// Preparamos los datos para la vista.
$mensaje = $_SESSION['reset_password_message'] ?? null;

unset($_SESSION['reset_password_message']);
