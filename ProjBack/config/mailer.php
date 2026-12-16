
<?php

/**
 * Configuració centralitzada de PHPMailer per a HABITATE.
 *
 * Permet enviar correus electrònics des de qualsevol controlador.
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Carreguem Composer.
require_once __DIR__ . '/../vendor/autoload.php';

// Carreguem les variables d'entorn.
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

/**
 * Envia un correu electrònic mitjançant SMTP.
 *
 * @param string $email Destinatari.
 * @param string $asunto Assumpte del correu.
 * @param string $contenidoHtml Contingut HTML.
 * @param string $contenidoTexto Contingut alternatiu en text pla.
 *
 * @return bool Indica si el correu s'ha enviat correctament.
 */
function enviarCorreu(
    string $email,
    string $asunto,
    string $contenidoHtml,
    string $contenidoTexto = ''
): bool {

    $mail = new PHPMailer(true);

    try {

        // Configuració SMTP.
        $mail->isSMTP();

        $mail->Host = $_ENV['SMTP_HOST'] ?? 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = $_ENV['SMTP_USERNAME'] ?? '';
        $mail->Password = $_ENV['SMTP_PASSWORD'] ?? '';

        // Seguretat i port.
        $encryption = $_ENV['SMTP_ENCRYPTION'] ?? 'tls';

        if ($encryption === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        $mail->Port = (int) ($_ENV['SMTP_PORT'] ?? 587);

        // Configuració del remitent.
        $mail->setFrom(
            $_ENV['MAIL_FROM_ADDRESS'] ?? '',
            $_ENV['MAIL_FROM_NAME'] ?? 'HABITATE'
        );

        // Destinatari.
        $mail->addAddress($email);

        // Configuració del contingut.
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);

        $mail->Subject = $asunto;
        $mail->Body = $contenidoHtml;

        $mail->AltBody = $contenidoTexto !== ''
            ? $contenidoTexto
            : strip_tags($contenidoHtml);

        // Enviem el correu.
        $mail->send();

        return true;

    } catch (Exception $e) {

        // No exposem informació SMTP ni credencials a l'usuari.
        error_log('Error enviant correu HABITATE: ' . $mail->ErrorInfo);

        return false;
    }
}
