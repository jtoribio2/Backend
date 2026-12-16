
<?php

/**
 * Controlador de administración de usuarios HABITATE.
 *
 * Gestiona:
 * - Consulta y paginación.
 * - Edición de usuarios.
 * - Cambio de roles.
 * - Eliminación de usuarios.
 * - Validaciones y protección CSRF.
 */

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../model/Usuari.php';

// ==========================================
// AUTENTICACIÓN Y AUTORIZACIÓN
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!$usuariAutenticat) {
    header('Location: ' . BASE_PATH . 'login.php');
    exit;
}

if ($usuariAutenticat['rol'] !== 'ADMIN') {
    header('Location: ' . BASE_PATH . 'viviendas.php');
    exit;
}

// ==========================================
// INICIALIZACIÓN
// ==========================================

$modelUsuari = new Usuari($conexion);

$usuarisPerPagina = 10;
$errorsAdmin = [];
$missatgeAdmin = null;

// ==========================================
// TOKEN CSRF
// ==========================================

if (empty($_SESSION['csrf_admin_usuarios'])) {
    $_SESSION['csrf_admin_usuarios'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_admin_usuarios'];

// ==========================================
// FUNCIONES AUXILIARES
// ==========================================

/**
 * Guarda un mensaje para mostrar después de redirigir.
 */
function guardarMissatgeAdmin(string $tipus, string $missatge): void
{
    $_SESSION['missatge_admin_usuarios'] = [
        'tipus' => $tipus,
        'missatge' => $missatge
    ];
}

/**
 * Redirige al panel de administración.
 */
function redirigirAdminUsuarios(): never
{
    $pagina = filter_input(INPUT_POST, 'pagina', FILTER_VALIDATE_INT);

    if (!$pagina || $pagina < 1) {
        $pagina = 1;
    }

    header(
        'Location: ' . BASE_PATH .
        'admin/usuarios.php?pagina=' . $pagina
    );

    exit;
}

// ==========================================
// RECUPERAR MENSAJES
// ==========================================

if (isset($_SESSION['missatge_admin_usuarios'])) {
    $missatgeAdmin = $_SESSION['missatge_admin_usuarios'];

    unset($_SESSION['missatge_admin_usuarios']);
}

// ==========================================
// PROCESAR ACCIONES POST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Comprobar el token CSRF.
    $tokenEnviat = $_POST['csrf_token'] ?? '';

    if (
        !is_string($tokenEnviat) ||
        !hash_equals($csrfToken, $tokenEnviat)
    ) {
        guardarMissatgeAdmin(
            'error',
            'La solicitud no es válida. Inténtalo de nuevo.'
        );

        redirigirAdminUsuarios();
    }

    // Identificar la acción solicitada.
    $accion = $_POST['accion'] ?? '';

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        guardarMissatgeAdmin(
            'error',
            'El usuario seleccionado no es válido.'
        );

        redirigirAdminUsuarios();
    }

    // Comprobar que el usuario existe.
    $usuariSeleccionat = $modelUsuari->consultarPerId($id);

    if (!$usuariSeleccionat) {
        guardarMissatgeAdmin(
            'error',
            'El usuario seleccionado no existe.'
        );

        redirigirAdminUsuarios();
    }

    // ======================================
    // EDITAR USUARIO
    // ======================================

    if ($accion === 'editar') {

        $nombre = trim($_POST['nombre'] ?? '');
        $dni = strtoupper(trim($_POST['dni'] ?? ''));
        $email = trim($_POST['email'] ?? '');

        if ($nombre === '' || $dni === '' || $email === '') {
            guardarMissatgeAdmin(
                'error',
                'Todos los campos son obligatorios.'
            );

            redirigirAdminUsuarios();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            guardarMissatgeAdmin(
                'error',
                'El correo electrónico no tiene un formato válido.'
            );

            redirigirAdminUsuarios();
        }

        if ($modelUsuari->existeixEmailEnAltreUsuari($email, $id)) {
            guardarMissatgeAdmin(
                'error',
                'Este correo electrónico ya pertenece a otro usuario.'
            );

            redirigirAdminUsuarios();
        }

        if ($modelUsuari->existeixDniEnAltreUsuari($dni, $id)) {
            guardarMissatgeAdmin(
                'error',
                'Este DNI ya pertenece a otro usuario.'
            );

            redirigirAdminUsuarios();
        }

        $actualitzat = $modelUsuari->actualitzarUsuari(
            $id,
            $nombre,
            $dni,
            $email
        );

        guardarMissatgeAdmin(
            $actualitzat ? 'success' : 'error',
            $actualitzat
                ? 'El usuario se ha actualizado correctamente.'
                : 'No se ha podido actualizar el usuario.'
        );

        redirigirAdminUsuarios();
    }

    // ======================================
    // CAMBIAR ROL
    // ======================================

    if ($accion === 'cambiar_rol') {

        $nuevoRol = $_POST['rol'] ?? '';

        if (!in_array($nuevoRol, ['USER', 'ADMIN'], true)) {
            guardarMissatgeAdmin(
                'error',
                'El rol seleccionado no es válido.'
            );

            redirigirAdminUsuarios();
        }

        // Evitar modificar el propio rol.
        if ((int) $usuariAutenticat['id'] === $id) {
            guardarMissatgeAdmin(
                'error',
                'No puedes modificar tu propio rol.'
            );

            redirigirAdminUsuarios();
        }

        $actualitzat = $modelUsuari->cambiarRol(
            $id,
            $nuevoRol
        );

        guardarMissatgeAdmin(
            $actualitzat ? 'success' : 'error',
            $actualitzat
                ? 'El rol del usuario se ha actualizado correctamente.'
                : 'No se ha podido actualizar el rol.'
        );

        redirigirAdminUsuarios();
    }

    // ======================================
    // ELIMINAR USUARIO
    // ======================================

    if ($accion === 'eliminar') {

        // Impedir que el administrador se elimine a sí mismo.
        if ((int) $usuariAutenticat['id'] === $id) {
            guardarMissatgeAdmin(
                'error',
                'No puedes eliminar tu propia cuenta.'
            );

            redirigirAdminUsuarios();
        }

        $eliminat = $modelUsuari->eliminarUsuari($id);

        guardarMissatgeAdmin(
            $eliminat ? 'success' : 'error',
            $eliminat
                ? 'El usuario se ha eliminado correctamente.'
                : 'No se ha podido eliminar el usuario.'
        );

        redirigirAdminUsuarios();
    }

    // ======================================
    // ACCIÓN NO RECONOCIDA
    // ======================================

    guardarMissatgeAdmin(
        'error',
        'La acción solicitada no es válida.'
    );

    redirigirAdminUsuarios();
}

// ==========================================
// PAGINACIÓN
// ==========================================

$totalUsuaris = $modelUsuari->comptarUsuaris();

$totalPagines = max(
    1,
    (int) ceil($totalUsuaris / $usuarisPerPagina)
);

$paginaActual = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);

if ($paginaActual === false || $paginaActual === null || $paginaActual < 1) {
    $paginaActual = 1;
}

$paginaActual = min($paginaActual, $totalPagines);

$offset = ($paginaActual - 1) * $usuarisPerPagina;

// ==========================================
// CONSULTAR USUARIOS
// ==========================================

$usuaris = $modelUsuari->consultarUsuarisPaginats(
    $usuarisPerPagina,
    $offset
);
