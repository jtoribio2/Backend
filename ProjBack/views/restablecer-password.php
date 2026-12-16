
<?php

/**
 * Vista para establecer una nueva contraseña.
 *
 * Variables proporcionadas por RestablecerPasswordController.php:
 *
 * @var string|null $mensaje
 * @var bool $tokenValido
 * @var string $token
 */

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nueva contraseña | HABITATE</title>

    <link rel="stylesheet" href="<?= BASE_PATH ?>css/output.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>css/login.css">
</head>

<body class="min-h-screen bg-[#F8F7F4] text-[#252525]">

    <div class="flex min-h-screen flex-col">

        <!-- CABECERA -->
        <header class="flex shrink-0 items-center border-b-[3px] border-[#203B3B] px-6 py-3">

            <a
                href="<?= BASE_PATH ?>viviendas.php"
                class="block h-14 w-64"
                aria-label="HABITATE, ir al inicio">

                <img
                    src="<?= BASE_PATH ?>assets/images/logo.svg"
                    alt="HABITATE"
                    class="h-full w-full object-contain object-left">

            </a>

        </header>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="flex flex-1 items-center justify-center px-5 py-12">

            <section class="w-full max-w-md rounded-xl border border-[#D8D6CF] bg-white p-8 shadow-lg md:p-10">

                <!-- TÍTULO -->
                <div class="mb-8 text-center">

                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.3em] text-[#805400]">
                        HABITATE · SEGURIDAD
                    </p>

                    <h1 class="text-3xl font-extrabold italic text-[#203B3B]">
                        NUEVA CONTRASEÑA
                    </h1>

                    <div class="mx-auto mt-5 h-1 w-20 bg-[#D8B56A]"></div>

                    <p class="mt-5 text-sm leading-6 text-[#595959]">
                        Introduce tu nueva contraseña y confírmala para recuperar el acceso a tu cuenta.
                    </p>

                </div>

                <!-- MENSAJE -->
                <?php if ($mensaje !== null): ?>

                    <div
                        role="alert"
                        aria-live="polite"
                        class="mb-6 rounded-lg border border-[#D8B56A] bg-[#F8F7F4] px-4 py-4 text-sm leading-6 text-[#203B3B]">

                        <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>

                    </div>

                <?php endif; ?>

                <!-- TOKEN INVÁLIDO -->
                <?php if (!$tokenValido): ?>

                    <div class="text-center">

                        <p class="mb-6 text-sm leading-6 text-[#595959]">
                            El enlace de recuperación no es válido o ha caducado.
                            Solicita uno nuevo para continuar.
                        </p>

                        <a
                            href="<?= BASE_PATH ?>recuperar-password.php"
                            class="inline-block w-full rounded-lg bg-[#203B3B] px-5 py-3 text-center text-sm font-bold text-white transition-colors hover:bg-[#315858]">

                            Solicitar nuevo enlace

                        </a>

                    </div>

                <?php else: ?>

                    <!-- FORMULARIO -->
                    <form
                        action="<?= BASE_PATH ?>restablecer-password.php"
                        method="POST"
                        class="space-y-6">

                        <!-- TOKEN DE RECUPERACIÓN -->
                        <input
                            type="hidden"
                            name="token"
                            value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                        <!-- TOKEN CSRF -->
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION['csrf_restablecer_password'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>">

                        <!-- NUEVA CONTRASEÑA -->
                        <div>

                            <label
                                for="password"
                                class="mb-2 block text-sm font-semibold text-[#203B3B]">

                                Nueva contraseña

                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Introduce tu nueva contraseña"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="255"
                                required
                                class="w-full rounded-lg border border-[#D8D6CF] bg-[#F8F7F4] px-4 py-3 text-sm text-[#252525] outline-none transition-colors placeholder:text-[#999] focus:border-[#203B3B] focus:ring-2 focus:ring-[#203B3B]/20">

                            <p class="mt-2 text-xs text-[#777]">
                                La contraseña debe tener al menos 8 caracteres.
                            </p>

                        </div>

                        <!-- CONFIRMAR CONTRASEÑA -->
                        <div>

                            <label
                                for="confirm_password"
                                class="mb-2 block text-sm font-semibold text-[#203B3B]">

                                Confirmar contraseña

                            </label>

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Repite tu nueva contraseña"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="255"
                                required
                                class="w-full rounded-lg border border-[#D8D6CF] bg-[#F8F7F4] px-4 py-3 text-sm text-[#252525] outline-none transition-colors placeholder:text-[#999] focus:border-[#203B3B] focus:ring-2 focus:ring-[#203B3B]/20">

                        </div>

                        <!-- BOTÓN -->
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-[#203B3B] px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-[#315858] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#805400]">

                            Restablecer contraseña

                        </button>

                    </form>

                <?php endif; ?>

                <!-- VOLVER AL LOGIN -->
                <div class="mt-8 border-t border-[#E5E3DC] pt-6 text-center">

                    <a
                        href="<?= BASE_PATH ?>login.php"
                        class="text-sm font-semibold text-[#805400] transition-colors hover:text-[#203B3B]">

                        ← Volver a iniciar sesión

                    </a>

                </div>

            </section>

        </main>

        <!-- FOOTER -->
        <footer class="flex min-h-10 shrink-0 items-center justify-between gap-4 border-t-[3px] border-[#203B3B] px-6 py-2">

            <div
                class="flex gap-5 text-3xl text-[#252525]"
                aria-hidden="true">

                <span>★</span>
                <span>★</span>
                <span>★</span>

            </div>

            <p class="text-xs italic">
                © 2026 Viviendas
            </p>

        </footer>

    </div>

</body>
</html>
