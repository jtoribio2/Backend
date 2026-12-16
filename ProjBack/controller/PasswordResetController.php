
<?php

/**
 * Controlador de recuperación de contraseñas HABITATE.
 *
 * Gestiona las solicitudes de recuperación mediante correo electrónico.
 */

// Iniciamos la sesión.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargamos la configuración.
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/connect.php';

// Cargamos el modelo y el Mailer.
require_once __DIR__ . '/../model/Usuari.php';
require_once __DIR__ . '/../config/mailer.php';

// Inicializamos el modelo.
$modelUsuari = new Usuari($conexion);

// Creamos el token CSRF si todavía no existe.
if (empty($_SESSION['csrf_password_reset'])) {
    $_SESSION['csrf_password_reset'] = bin2hex(random_bytes(32));
}

// Si no es una petición POST, dejamos preparada la sesión para la vista.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

// Comprobamos el token CSRF.
$csrfToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($csrfToken) ||
    !hash_equals($_SESSION['csrf_password_reset'], $csrfToken)
) {
    http_response_code(403);
    exit('Solicitud no válida.');
}

// Recuperamos y validamos el correo.
$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['password_reset_message'] =
        'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.';

    header('Location: ' . BASE_PATH . 'recuperar-password.php');
    exit;
}

try {

    // Buscamos el usuario por su correo.
    $usuario = $modelUsuari->consultarPerEmail($email);

    if ($usuario !== false) {

        // Generamos un token aleatorio seguro.
        $token = bin2hex(random_bytes(32));

        // Guardamos únicamente el hash del token.
        $tokenHash = hash('sha256', $token);

        // Guardamos el token con una caducidad de 30 minutos.
        $guardado = $modelUsuari->guardarTokenRecuperacio(
            (int) $usuario['id'],
            $tokenHash
        );

        if ($guardado) {

            // URL base configurada en el archivo .env.
            $appUrl = rtrim($_ENV['APP_URL'] ?? '', '/');

            if ($appUrl === '') {
                throw new RuntimeException(
                    'Falta configurar APP_URL en el archivo .env.'
                );
            }

            // Construimos el enlace de recuperación.
            $enlace = $appUrl
                . '/restablecer-password.php?token='
                . urlencode($token);

            // Preparamos el contenido del correo.
            $enlaceSeguro = htmlspecialchars(
                $enlace,
                ENT_QUOTES,
                'UTF-8'
            );

            $nombre = htmlspecialchars(
                $usuario['nombre'] ?? 'usuario',
                ENT_QUOTES,
                'UTF-8'
            );

            $asunto = 'Restablecer contraseña - HABITATE';

            $contenidoHtml = '
                <!DOCTYPE html>
                <html lang="es">
                <head>
                    <meta charset="UTF-8">
                    <title>Restablecer contraseña</title>
                </head>
                <body style="font-family: Arial, sans-serif; color: #252525; line-height: 1.6;">

                    <div style="max-width: 600px; margin: 30px auto; padding: 30px; border: 1px solid #ddd; border-radius: 12px;">

                        <h1 style="color: #203B3B;">HABITATE</h1>

                        <h2>Restablecer contraseña</h2>

                        <p>Hola ' . $nombre . ',</p>

                        <p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta.</p>

                        <p>Pulsa el siguiente botón para crear una nueva contraseña:</p>

                        <p style="margin: 30px 0;">
                            <a
                                href="' . $enlaceSeguro . '"
                                style="background-color: #203B3B; color: white; padding: 14px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">

                                Restablecer contraseña

                            </a>
                        </p>

                        <p>Este enlace caducará en 30 minutos.</p>

                        <p>Si no has solicitado este cambio, puedes ignorar este correo.</p>

                        <hr>

                        <p style="font-size: 12px; color: #777;">
                            © 2026 HABITATE
                        </p>

                    </div>

                </body>
                </html>
            ';

            $contenidoTexto = "Hola " . ($usuario['nombre'] ?? 'usuario') . ".\n\n"
                . "Para restablecer tu contraseña, visita este enlace:\n"
                . $enlace . "\n\n"
                . "El enlace caduca en 30 minutos.";

            // Enviamos el correo.
            $enviado = enviarCorreu(
                $email,
                $asunto,
                $contenidoHtml,
                $contenidoTexto
            );

            if (!$enviado) {
                error_log(
                    'No se pudo enviar el correo de recuperación.'
                );
            }
        }
    }

} catch (Throwable $e) {

    // Registramos el error sin mostrar información al usuario.
    error_log(
        'Error en la recuperación de contraseña: ' . $e->getMessage()
    );
}

// Siempre mostramos el mismo mensaje, exista o no el correo.
$_SESSION['password_reset_message'] =
    'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.';

// Evitamos reenviar el formulario al actualizar la página.
header('Location: ' . BASE_PATH . 'recuperar-password.php');
exit;
