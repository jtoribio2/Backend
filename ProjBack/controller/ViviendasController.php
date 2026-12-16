
<?php

/**
 * Controlador de viviendas.
 *
 * Gestiona las operaciones CRUD, la paginación
 * y los permisos de los usuarios de HABITATE.
 */

// Incluimos la conexión, el modelo y la autenticación.
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../model/Habitatge.php';
require_once __DIR__ . '/../config/auth.php';

// Creamos el modelo.
$model = new Habitatge($conexion);

// Recuperamos los datos del usuario autenticado.
$rolUsuari = is_array($usuariAutenticat ?? null)
    ? ($usuariAutenticat['rol'] ?? null)
    : null;

$dniUsuari = is_array($usuariAutenticat ?? null)
    ? ($usuariAutenticat['dni'] ?? null)
    : null;

// Comprobamos los permisos.
$estaAutenticat = $rolUsuari !== null;
$esAdmin = $rolUsuari === 'ADMIN';
$esUsuari = $rolUsuari === 'USER';
$potCrear = $esAdmin || $esUsuari;

// Variables para las vistas.
$errorsVivienda = [];

$datosVivienda = [
    'direccion' => '',
    'descripcio' => '',
    'preu' => ''
];

$mostrarFormulario = $potCrear;
$mostrarVistaFormulario = false;

/**
 * GESTIONAR OPERACIONES POST.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accio = $_POST['accion'] ?? '';

    // Crear y modificar utilizan la vista independiente.
    if (in_array($accio, ['crear', 'modificar'], true)) {
        $mostrarVistaFormulario = true;
    }

    // Comprobamos que el usuario esté autenticado.
    if (!$estaAutenticat || empty($dniUsuari)) {

        $errorsVivienda[] = 'Debes iniciar sesión para realizar esta operación.';
        $mostrarFormulario = false;

    } elseif (!in_array($accio, ['crear', 'modificar', 'eliminar'], true)) {

        $errorsVivienda[] = 'La operación solicitada no es válida.';

    } else {

        try {

            /**
             * CREAR VIVIENDA.
             */
            if ($accio === 'crear') {

                if (!$potCrear) {

                    $errorsVivienda[] = 'No tienes permisos para crear viviendas.';
                    $mostrarFormulario = false;

                } else {

                    $direccion = trim($_POST['direccion'] ?? '');
                    $descripcio = trim($_POST['descripcio'] ?? '');
                    $preuText = trim($_POST['preu'] ?? '');

                    $datosVivienda = [
                        'direccion' => $direccion,
                        'descripcio' => $descripcio,
                        'preu' => $preuText
                    ];

                    if ($direccion === '') {
                        $errorsVivienda[] = 'La dirección es obligatoria.';
                    }

                    if ($descripcio === '') {
                        $errorsVivienda[] = 'La descripción es obligatoria.';
                    }

                    $preu = null;

                    if ($preuText !== '') {

                        if (!is_numeric($preuText) || (float) $preuText < 0) {

                            $errorsVivienda[] = 'El precio debe ser un número igual o superior a cero.';

                        } elseif ((float) $preuText > PHP_INT_MAX) {

                            $errorsVivienda[] = 'El precio es demasiado elevado.';

                        } else {

                            $preu = (int) $preuText;
                        }
                    }

                    if (empty($errorsVivienda)) {

                        $model->insertar(
                            $direccion,
                            $descripcio,
                            $preu,
                            $dniUsuari
                        );

                        header('Location: viviendas.php?operacio=creada');
                        exit;
                    }
                }

            /**
             * MODIFICAR VIVIENDA.
             */
            } elseif ($accio === 'modificar') {

                $id = filter_var(
                    $_POST['id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $direccion = trim($_POST['direccion'] ?? '');
                $descripcio = trim($_POST['descripcio'] ?? '');
                $preuText = trim($_POST['preu'] ?? '');

                $datosVivienda = [
                    'id' => $id !== false && $id !== null ? $id : null,
                    'direccion' => $direccion,
                    'descripcio' => $descripcio,
                    'preu' => $preuText
                ];

                if ($id === false || $id === null || $id < 1) {
                    $errorsVivienda[] = 'La vivienda seleccionada no es válida.';
                }

                if ($direccion === '') {
                    $errorsVivienda[] = 'La dirección es obligatoria.';
                }

                if ($descripcio === '') {
                    $errorsVivienda[] = 'La descripción es obligatoria.';
                }

                $preu = null;

                if ($preuText !== '') {

                    if (!is_numeric($preuText) || (float) $preuText < 0) {

                        $errorsVivienda[] = 'El precio debe ser un número igual o superior a cero.';

                    } elseif ((float) $preuText > PHP_INT_MAX) {

                        $errorsVivienda[] = 'El precio es demasiado elevado.';

                    } else {

                        $preu = (int) $preuText;
                    }
                }

                if (empty($errorsVivienda)) {

                    // Recuperamos la vivienda original.
                    $habitatgeOriginal = $model->consultarPerId($id);

                    if (!$habitatgeOriginal) {

                        $errorsVivienda[] = 'No se ha encontrado la vivienda seleccionada.';

                    } else {

                        // Comprobamos los permisos del usuario.
                        $esPropietario = strtoupper(trim($habitatgeOriginal['dni_propietari']))
                            === strtoupper(trim($dniUsuari));

                        if (!$esAdmin && !$esPropietario) {

                            $errorsVivienda[] = 'No tienes permisos para editar esta vivienda.';

                        } else {

                            // Comprobamos si los datos han cambiado.
                            $sinCambios =
                                $direccion === $habitatgeOriginal['direccion']
                                && $descripcio === $habitatgeOriginal['descripcio']
                                && (string) $preu === (string) ($habitatgeOriginal['preu'] ?? '');

                            if ($sinCambios) {

                                $errorsVivienda[] = 'Tienes que cambiar algún dato para poder editar la vivienda.';

                            } else {

                                $modificat = $model->modificar(
                                    $id,
                                    $direccion,
                                    $descripcio,
                                    $preu,
                                    $dniUsuari,
                                    $esAdmin
                                );

                                if ($modificat) {

                                    header('Location: viviendas.php?operacio=modificada');
                                    exit;

                                } else {

                                    $errorsVivienda[] = 'No se ha podido modificar la vivienda. Comprueba que tienes permisos para hacerlo.';
                                }
                            }
                        }
                    }
                }

            /**
             * ELIMINAR VIVIENDA.
             */
            } elseif ($accio === 'eliminar') {

                $id = filter_var(
                    $_POST['id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if ($id === false || $id === null || $id < 1) {

                    $errorsVivienda[] = 'La vivienda seleccionada no es válida.';

                } else {

                    $eliminat = $model->esborrar(
                        $id,
                        $dniUsuari,
                        $esAdmin
                    );

                    if ($eliminat) {

                        header('Location: viviendas.php?operacio=eliminada');
                        exit;

                    } else {

                        $errorsVivienda[] = 'No se ha podido eliminar la vivienda. Comprueba que tienes permisos para hacerlo.';
                    }
                }
            }

        } catch (PDOException $e) {

            $errorsVivienda[] = 'Se ha producido un error al guardar los datos de la vivienda.';
        }
    }
}

/**
 * ABRIR FORMULARIO PARA CREAR.
 */
if (
    $_SERVER['REQUEST_METHOD'] === 'GET'
    && isset($_GET['crear'])
) {

    $mostrarVistaFormulario = true;

    if (!$potCrear) {

        $errorsVivienda[] = 'Debes iniciar sesión para crear una vivienda.';
        $mostrarFormulario = false;
    }
}

/**
 * CARGAR VIVIENDA PARA EDITAR.
 */
if (
    $_SERVER['REQUEST_METHOD'] === 'GET'
    && isset($_GET['editar'])
) {

    $mostrarVistaFormulario = true;

    $idEditar = filter_var(
        $_GET['editar'],
        FILTER_VALIDATE_INT
    );

    if (!$estaAutenticat || empty($dniUsuari)) {

        $errorsVivienda[] = 'Debes iniciar sesión para editar una vivienda.';
        $mostrarFormulario = false;

    } elseif ($idEditar === false || $idEditar < 1) {

        $errorsVivienda[] = 'La vivienda seleccionada no es válida.';
        $mostrarFormulario = false;

    } else {

        $habitatgeEditar = $model->consultarPerId($idEditar);

        if (!$habitatgeEditar) {

            $errorsVivienda[] = 'No se ha encontrado la vivienda seleccionada.';
            $mostrarFormulario = false;

        } else {

            $esPropietari = strtoupper(trim($habitatgeEditar['dni_propietari']))
                === strtoupper(trim($dniUsuari));

            if (!$esAdmin && !$esPropietari) {

                $errorsVivienda[] = 'No tienes permisos para editar esta vivienda.';
                $mostrarFormulario = false;

            } else {

                $datosVivienda = [
                    'id' => (int) $habitatgeEditar['id'],
                    'direccion' => $habitatgeEditar['direccion'],
                    'descripcio' => $habitatgeEditar['descripcio'],
                    'preu' => $habitatgeEditar['preu'] ?? ''
                ];

                $mostrarFormulario = true;
            }
        }
    }
}

/**
 * PAGINACIÓN.
 */
$opcionsPerPagina = [5, 10, 15, 20];

$habitatgesPerPagina = filter_input(
    INPUT_GET,
    'per_pagina',
    FILTER_VALIDATE_INT
);

if (
    $habitatgesPerPagina === false ||
    $habitatgesPerPagina === null ||
    !in_array($habitatgesPerPagina, $opcionsPerPagina, true)
) {
    $habitatgesPerPagina = 5;
}

// Número total de viviendas.
$totalHabitatges = $model->comptarTots();

// Número total de páginas.
$totalPagines = max(
    1,
    (int) ceil($totalHabitatges / $habitatgesPerPagina)
);

// Página solicitada.
$paginaActual = filter_input(
    INPUT_GET,
    'pagina',
    FILTER_VALIDATE_INT
);

if (
    $paginaActual === false ||
    $paginaActual === null ||
    $paginaActual < 1
) {
    $paginaActual = 1;
}

if ($paginaActual > $totalPagines) {
    $paginaActual = $totalPagines;
}

// Desplazamiento.
$offset = ($paginaActual - 1) * $habitatgesPerPagina;

// Viviendas de la página actual.
$viviendas = $model->consultarPaginats(
    $habitatgesPerPagina,
    $offset
);

/**
 * CARGAR LA VISTA CORRESPONDIENTE.
 */
if ($mostrarVistaFormulario) {

    require_once __DIR__ . '/../views/vivienda-form.php';

} else {

    require_once __DIR__ . '/../views/viviendas.php';
}
