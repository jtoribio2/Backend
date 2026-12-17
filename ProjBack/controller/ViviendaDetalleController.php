
<?php

/**
 * Controlador del detalle de una vivienda.
 *
 * Recupera una vivienda por su identificador y prepara
 * sus datos y fotografías para mostrarlos.
 */

// Configuración y conexión.
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/connect.php';

// Modelo.
require_once __DIR__ . '/../model/Habitatge.php';

// Autenticación.
require_once __DIR__ . '/../config/auth.php';

// Recuperamos y validamos el identificador.
$idVivienda = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

// Si el identificador no es válido, mostramos un error 404.
if (!$idVivienda || $idVivienda <= 0) {
    http_response_code(404);
    require __DIR__ . '/../errors/404.php';
    exit;
}

// Creamos el modelo.
$modelHabitatge = new Habitatge($conexion);

// Consultamos la vivienda.
$vivienda = $modelHabitatge->consultarPerId($idVivienda);

// Si la vivienda no existe, mostramos un error 404.
if (!$vivienda) {
    http_response_code(404);
    require __DIR__ . '/../errors/404.php';
    exit;
}

// Recuperamos todas las fotografías de la vivienda.
$fotografiasVivienda = $modelHabitatge->consultarFotos(
    (int) $idVivienda
);

// Comprobamos los permisos del usuario.
$esAdmin = isset($usuariAutenticat)
    && $usuariAutenticat['rol'] === 'ADMIN';

$dniActual = $usuariAutenticat['dni'] ?? null;

$esPropietario = $dniActual !== null
    && strtoupper(trim($dniActual)) === strtoupper(
        trim($vivienda['dni_propietari'])
    );

// Determinamos si puede gestionar esta vivienda.
$potGestionar = $esAdmin || $esPropietario;
