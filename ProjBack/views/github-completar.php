
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['github_pending'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['github_completion_csrf'])) {
    $_SESSION['github_completion_csrf'] = bin2hex(random_bytes(32));
}

$error = $_SESSION['github_completion_error'] ?? '';
unset($_SESSION['github_completion_error']);

$nombre = htmlspecialchars(
    $_SESSION['github_pending']['nombre'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$email = htmlspecialchars(
    $_SESSION['github_pending']['email'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Completar registro | HABITATE</title>

    <meta
        name="description"
        content="Completa los datos necesarios para finalizar tu registro en HABITATE."
    >

    <link rel="stylesheet" href="./css/output.css">
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/login.css">
</head>

<body class="min-h-screen bg-[#F8F7F4] text-[#252525]">

    <!-- ENLACE PARA SALTAR AL CONTENIDO -->
    <a href="#main" class="skip-link">
        Saltar al contenido principal
    </a>

    <main
        id="main"
        class="auth-container"
        tabindex="-1"
    >

        <section
            class="auth-card"
            aria-labelledby="page-title"
        >

            <!-- IDENTIDAD -->
            <p class="eyebrow">
                HABITATE · INMOBILIARIA
            </p>

            <h1 id="page-title">
                Completa tu registro
            </h1>

            <p>
                Has iniciado sesión con GitHub.
                Solo necesitamos algunos datos más para completar tu cuenta.
            </p>

            <!-- INFORMACIÓN DE GITHUB -->
            <div
                class="github-user-info"
                aria-label="Datos de tu cuenta de GitHub"
            >

                <p>
                    <strong>Nombre:</strong>
                    <?= $nombre ?>
                </p>

                <p>
                    <strong>Correo electrónico:</strong>
                    <?= $email ?>
                </p>

            </div>

            <!-- MENSAJE DE ERROR -->
            <?php if ($error !== ''): ?>

                <div
                    class="auth-error"
                    role="alert"
                    aria-live="assertive"
                >
                    <?= htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </div>

            <?php endif; ?>

            <!-- FORMULARIO -->
            <form
                action="controller/AuthController.php"
                method="POST"
                aria-labelledby="form-title"
            >

                <h2 id="form-title">
                    Datos personales
                </h2>

                <input
                    type="hidden"
                    name="accion"
                    value="completar_github"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['github_completion_csrf'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <div class="form-group">

                    <label for="dni">
                        DNI
                        <span aria-hidden="true">*</span>
                    </label>

                    <input
                        type="text"
                        id="dni"
                        name="dni"
                        placeholder="12345678A"
                        maxlength="9"
                        minlength="9"
                        pattern="[0-9]{8}[A-Za-z]"
                        title="Introduce un DNI válido: 8 números y una letra."
                        autocomplete="off"
                        autocapitalize="characters"
                        spellcheck="false"
                        aria-describedby="dni-help"
                        required
                    >

                    <small id="dni-help">
                        Introduce los 8 números y la letra de tu DNI.
                    </small>

                </div>

                <button type="submit">
                    Completar registro
                </button>

            </form>

            <p class="auth-footer-text">
                ¿Necesitas ayuda?
                <a href="login.php">
                    Volver al inicio de sesión
                </a>
            </p>

        </section>

    </main>

</body>

</html>
