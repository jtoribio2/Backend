
<?php

/**
 * Vista d'inici de sessió de HABITATE.
 *
 * Mostra el formulari, els errors d'autenticació
 * i els missatges retornats pel controlador.
 */

// Inicialitzem les variables per evitar avisos.
$datosFormulario = $datosFormulario ?? [
    'usuario' => '',
    'email' => ''
];

$errorsAuth = $errorsAuth ?? [];

// Recuperem el correu per conservar-lo si hi ha errors.
$email = htmlspecialchars(
    $datosFormulario['email'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

// Recuperem els errors del controlador.
$errorEmail = '';
$errorPassword = '';
$erroresGenerales = [];

foreach ($errorsAuth as $error) {

    // L'error de credencials es mostra com a error general.
    if (str_contains($error, 'són incorrectes')) {
        $erroresGenerales[] = 'El correo electrónico o la contraseña no son correctos.';

    } elseif (str_contains($error, 'correu') || str_contains($error, 'email')) {
        $errorEmail = $error;

    } elseif (str_contains($error, 'contrasenya')) {
        $errorPassword = $error;

    } else {
        $erroresGenerales[] = $error;
    }
}

$mensajeAuth = '';

if (isset($_GET['registre']) && $_GET['registre'] === 'correcte') {
    $mensajeAuth = 'El registre s\'ha completat correctament. Ja pots iniciar sessió.';
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | HABITATE</title>

    <meta
        name="description"
        content="Inicia sesión en HABITATE para acceder a tu cuenta.">

    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="./css/output.css">

    <!-- Estilos globales y accesibilidad -->
    <link rel="stylesheet" href="./css/global.css">

    <!-- Estilos específicos del login -->
    <link rel="stylesheet" href="./css/login.css">
</head>

<body class="min-h-screen bg-[#F8F7F4] text-[#252525]">

    <!-- Enlace para saltar al contenido principal -->
    <a href="#main" class="skip-link">
        Saltar al contenido principal
    </a>

    <main id="main" class="grid min-h-screen grid-cols-1 md:grid-cols-2">

        <!-- Panel izquierdo: logo -->
        <section
            class="relative flex min-h-[260px] items-center justify-center overflow-hidden bg-[#203B3B] md:min-h-screen"
            aria-label="Identidad visual de HABITATE">

            <div class="flex flex-col items-center gap-6">

                <!-- Logo geométrico -->
                <img
                    src="./assets/images/logo.svg"
                    alt="HABITATE"
                    class="w-150 h-150 mx-auto mb-4">

            </div>

            <!-- Detalles decorativos -->
            <div
                class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full border border-[#C6A15B]/20"
                aria-hidden="true">
            </div>

            <div
                class="absolute -right-20 -top-20 h-56 w-56 rounded-full border border-[#C6A15B]/20"
                aria-hidden="true">
            </div>

        </section>

        <!-- Panel derecho: formulario -->
        <section
            class="flex items-center justify-center px-6 py-12 sm:px-12 lg:px-20"
            aria-labelledby="titulo-login">

            <div class="max-w-md w-full">

                <div class="mb-6 text-center">

                    <h1
                        id="titulo-login"
                        class="text-6xl font-bold italic tracking-tight sm:text-8xl font-['Inter']">
                        LOGIN
                    </h1>

                </div>

                <!-- Mensaje de registro correcto -->
                <?php if ($mensajeAuth !== ''): ?>

                    <div
                        class="mb-4 text-sm text-green-700"
                        role="status"
                        aria-live="polite">

                        <?= htmlspecialchars($mensajeAuth, ENT_QUOTES, 'UTF-8') ?>

                    </div>

                <?php endif; ?>

                <!-- Formulario de inicio de sesión -->
                <form
                    id="login-form"
                    action="login.php"
                    method="post"
                    aria-labelledby="titulo-login"
                    novalidate>

                    <!-- Acción del formulario -->
                    <input
                        type="hidden"
                        name="accion"
                        value="iniciar_sessio">

                    <!-- Correo electrónico -->
                    <div class="flex flex-col gap-2">

                        <label
                            for="email"
                            class="font-['Inter'] font-extralight text-xs">

                            Usuario / Correo electrónico

                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= $email ?>"
                            placeholder="Introduce tu correo"
                            autocomplete="username"
                            aria-describedby="email-error"
                            required
                            maxlength="150"
                            class="rounded-3xl border-3 border-black px-2 py-3 mb-2 focus-visible:border-[#A16D0D]">

                        <p
                            id="email-error"
                            class="error-message"
                            role="status">

                            <?= htmlspecialchars($errorEmail, ENT_QUOTES, 'UTF-8') ?>

                        </p>

                    </div>

                    <!-- Contraseña -->
                    <div class="flex flex-col gap-2">

                        <label
                            for="password"
                            class="font-['Inter'] font-extralight text-xs">

                            Contraseña

                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Introduce tu contraseña"
                            autocomplete="current-password"
                            aria-describedby="password-error"
                            required
                            class="rounded-3xl border-3 border-black px-2 py-3 focus-visible:border-[#A16D0D]">

                        <p
                            id="password-error"
                            class="error-message"
                            role="status">

                            <?= htmlspecialchars($errorPassword, ENT_QUOTES, 'UTF-8') ?>

                        </p>

                    </div>

                    <!-- Opciones de inicio de sesión -->
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">

                        <!-- Recordar sesión -->
                        <label
                            for="remember_me"
                            class="flex items-center gap-2 text-sm cursor-pointer">

                            <input
                                type="checkbox"
                                id="remember_me"
                                name="remember_me"
                                value="1"
                                class="h-4 w-4 accent-[#203B3B]">

                            <span>Recuérdame</span>

                        </label>

                        <!-- Recuperar contraseña -->
                        <a
                            href="recuperar-password.php"
                            class="text-xs underline focus-visible:outline-2 focus-visible:outline-[#A16D0D]">

                            He olvidado mi contraseña

                        </a>

                    </div>

                    <!-- Errores generales del servidor -->
                    <?php if (!empty($erroresGenerales)): ?>

                        <div
                            class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3"
                            role="alert"
                            aria-live="assertive">

                            <p class="text-sm font-medium text-red-700">
                                <?= htmlspecialchars(
                                    $erroresGenerales[0],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>

                        </div>

                    <?php endif; ?>

                    <!-- Botones -->
                    <div class="mt-4 flex justify-center gap-4">

                        <!-- Botón de acceso -->
                        <button
                            type="submit"
                            class="btn-gold rounded-md transition-opacity hover:opacity-80 focus-visible:outline-3 focus-visible:outline-offset-4 focus-visible:outline-[#A16D0D]"
                            aria-label="Iniciar sesión en HABITATE">

                            Iniciar sesión

                        </button>

                        <!-- Enlace al registro -->
                        <a
                            href="registre.php"
                            class="btn-gold rounded-md transition-opacity hover:opacity-80 focus-visible:outline-3 focus-visible:outline-offset-4 focus-visible:outline-[#A16D0D]"
                            aria-label="Ir al registro de HABITATE">

                            Registre

                        </a>

                    </div>

                </form>

                <!-- Componente reutilizable de GitHub -->
                <?php
                $githubButtonText = 'Continuar con GitHub';
                require __DIR__ . '/login/components/github-button.php';
                ?>

            </div>

        </section>

    </main>

    <!-- Resumen accesible de errores -->
    <div
        id="error-summary"
        role="alert"
        aria-live="assertive"
        aria-atomic="true"
        tabindex="-1">
    </div>

    <!-- Validación accesible del formulario -->
    <script>
        const loginForm = document.getElementById('login-form');

        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        const emailError = document.getElementById('email-error');
        const passwordError = document.getElementById('password-error');

        const errorSummary = document.getElementById('error-summary');

        let submittedOnce = false;

        // Mostrar un error en un campo.
        function showError(input, errorElement, message) {

            input.setAttribute('aria-invalid', 'true');
            input.classList.add('input-error');
            errorElement.textContent = message;

        }

        // Limpiar el error de un campo.
        function clearError(input, errorElement) {

            input.removeAttribute('aria-invalid');
            input.classList.remove('input-error');
            errorElement.textContent = '';

        }

        // Mostrar el resumen de errores.
        function showErrorSummary(errors) {

            errorSummary.textContent =
                'No se ha podido enviar el formulario. ' +
                errors.map(error => error.message).join(' ');

            errorSummary.classList.add('is-visible');

        }

        // Ocultar el resumen de errores.
        function clearErrorSummary() {

            errorSummary.textContent = '';
            errorSummary.classList.remove('is-visible');

        }

        // Validar los campos.
        function validateForm() {

            clearError(emailInput, emailError);
            clearError(passwordInput, passwordError);
            clearErrorSummary();

            const errors = [];

            // Comprobar el correo electrónico.
            if (emailInput.value.trim() === '') {

                showError(
                    emailInput,
                    emailError,
                    'El correo electrónico es obligatorio.'
                );

                errors.push({
                    input: emailInput,
                    message: 'Debes introducir tu correo electrónico.'
                });

            } else if (emailInput.validity.typeMismatch) {

                showError(
                    emailInput,
                    emailError,
                    'Introduce una dirección de correo electrónico válida.'
                );

                errors.push({
                    input: emailInput,
                    message: 'El correo electrónico no tiene un formato válido.'
                });

            }

            // Comprobar la contraseña.
            if (passwordInput.value.trim() === '') {

                showError(
                    passwordInput,
                    passwordError,
                    'La contraseña es obligatoria.'
                );

                errors.push({
                    input: passwordInput,
                    message: 'Debes introducir tu contraseña.'
                });

            }

            // Mostrar errores y enfocar el primer campo incorrecto.
            if (errors.length > 0) {

                showErrorSummary(errors);
                errors[0].input.focus();

                return false;

            }

            return true;

        }

        // Validar el formulario antes de enviarlo al controlador.
        loginForm.addEventListener('submit', function(event) {

            submittedOnce = true;

            if (!validateForm()) {
                event.preventDefault();
            }

        });

        // Volver a validar al modificar el correo.
        emailInput.addEventListener('input', function() {

            if (submittedOnce) {
                validateForm();
            }

        });

        // Volver a validar al modificar la contraseña.
        passwordInput.addEventListener('input', function() {

            if (submittedOnce) {
                validateForm();
            }

        });
    </script>

</body>

</html>
