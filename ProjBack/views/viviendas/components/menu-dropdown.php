
<?php

/**
 * Component: menú desplegable d'autenticació HABITATE.
 *
 * Variable rebuda:
 * @var array|null $usuariAutenticat
 */

require_once __DIR__ . '/../../../config/app.php';

$estaAutenticat = is_array($usuariAutenticat ?? null);

$nomUsuari = $estaAutenticat
    ? ($usuariAutenticat['nombre'] ?? 'Usuari')
    : null;

$rolUsuari = $estaAutenticat
    ? ($usuariAutenticat['rol'] ?? 'USER')
    : null;

// Comprobamos si estamos dentro del panel de administración de usuarios.
$esPaginaAdministracionUsuarios = str_ends_with(
    $_SERVER['SCRIPT_NAME'] ?? '',
    '/admin/usuarios.php'
);

?>

<div class="account-menu">

    <!-- BOTÓ DEL MENÚ -->
    <button
        type="button"
        class="account-menu-toggle"
        id="account-menu-toggle"
        aria-label="Obrir menú del compte"
        aria-expanded="false"
        aria-controls="account-menu-panel">

        <span class="account-menu-toggle-line" aria-hidden="true"></span>
        <span class="account-menu-toggle-line" aria-hidden="true"></span>
        <span class="account-menu-toggle-line" aria-hidden="true"></span>

    </button>

    <!-- CONTINGUT DESPLEGABLE -->
    <div
        class="account-menu-panel"
        id="account-menu-panel"
        aria-labelledby="account-menu-toggle"
        hidden>

        <?php if ($estaAutenticat): ?>

            <!-- USUARI AUTENTICAT -->
            <div class="account-menu-user">

                <div class="account-menu-avatar" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </div>

                <div class="account-menu-user-info">

                    <span class="account-menu-welcome">
                        Bienvenido/a
                    </span>

                    <span class="account-menu-name">
                        <?= htmlspecialchars($nomUsuari, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <span class="account-menu-role">
                        <?= $rolUsuari === 'ADMIN' ? 'Administrador' : 'Usuario' ?>
                    </span>

                </div>

            </div>

            <div class="account-menu-divider"></div>

            <?php if ($rolUsuari === 'ADMIN' && !$esPaginaAdministracionUsuarios): ?>

                <!-- ADMINISTRAR USUARIOS -->
                <a
                    href="<?= BASE_PATH ?>admin/usuarios.php"
                    class="account-menu-link">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="9" cy="8" r="4"></circle>
                        <path d="M3 21a6 6 0 0 1 12 0"></path>
                        <path d="M19 8v8"></path>
                        <path d="M15 12h8"></path>
                    </svg>

                    <span>Administrar usuarios</span>

                </a>

            <?php endif; ?>

            <!-- TANCAR SESSIÓ -->
            <form
                method="POST"
                action="<?= BASE_PATH ?>controller/AuthController.php">

                <input
                    type="hidden"
                    name="accion"
                    value="tancar_sessio">

                <button
                    type="submit"
                    class="account-menu-link account-menu-logout">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 17l5-5-5-5"></path>
                        <path d="M15 12H3"></path>
                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                    </svg>

                    <span>Cerrar sesión</span>

                </button>

            </form>

        <?php else: ?>

            <!-- USUARI NO AUTENTICAT -->
            <div class="account-menu-user">

                <div class="account-menu-avatar" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </div>

                <div class="account-menu-user-info">

                    <span class="account-menu-welcome">
                        Bienvenido/a a
                    </span>

                    <span class="account-menu-name">
                        HABITATE
                    </span>

                    <span class="account-menu-role">
                        Accede a tu cuenta
                    </span>

                </div>

            </div>

            <div class="account-menu-divider"></div>

            <!-- INICIAR SESSIÓ -->
            <a
                href="<?= BASE_PATH ?>login.php"
                class="account-menu-link">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <path d="m10 17 5-5-5-5"></path>
                    <path d="M15 12H3"></path>
                </svg>

                <span>Iniciar sesión</span>

            </a>

            <!-- CREAR COMPTE -->
            <a
                href="<?= BASE_PATH ?>registre.php"
                class="account-menu-link">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="9" cy="8" r="4"></circle>
                    <path d="M3 21a6 6 0 0 1 12 0"></path>
                    <path d="M19 8v6"></path>
                    <path d="M16 11h6"></path>
                </svg>

                <span>Crear cuenta</span>

            </a>

        <?php endif; ?>

    </div>

</div>
