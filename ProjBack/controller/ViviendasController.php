
<?php

/**
 * Controlador de viviendas.
 *
 * Gestiona las operaciones CRUD, la subida y eliminación de fotografías,
 * la paginación y los permisos de los usuarios de HABITATE.
 */

// Incluimos la conexión, el modelo, la autenticación y el servicio de imágenes.
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../model/Habitatge.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../services/ImagenService.php';

// Creamos el modelo y el servicio de imágenes.
$model = new Habitatge($conexion);
$imagenService = new ImagenService();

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

$fotografiasVivienda = [];

$mostrarFormulario = $potCrear;
$mostrarVistaFormulario = false;

// Rutas de las imágenes subidas durante esta petición.
$rutasSubidas = [];

/**
 * Normaliza el array de archivos enviado por el formulario.
 */
$obtenerArchivos = static function (): array {
    $archivos = [];

    if (
        !isset($_FILES['fotos']) ||
        !isset($_FILES['fotos']['name']) ||
        !is_array($_FILES['fotos']['name'])
    ) {
        return $archivos;
    }

    foreach ($_FILES['fotos']['name'] as $indice => $nombre) {
        $error = $_FILES['fotos']['error'][$indice] ?? UPLOAD_ERR_NO_FILE;

        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $archivos[] = [
            'name' => $nombre,
            'type' => $_FILES['fotos']['type'][$indice] ?? '',
            'tmp_name' => $_FILES['fotos']['tmp_name'][$indice] ?? '',
            'error' => $error,
            'size' => $_FILES['fotos']['size'][$indice] ?? 0
        ];
    }

    return $archivos;
};

/**
 * Normaliza los identificadores de fotografías que se quieren eliminar.
 */
$obtenerIdsFotografiasEliminar = static function (): array {
    $ids = $_POST['eliminar_fotos'] ?? [];

    if (!is_array($ids)) {
        throw new RuntimeException(
            'La selección de fotografías no es válida.'
        );
    }

    $resultado = [];

    foreach ($ids as $id) {
        $idValidado = filter_var($id, FILTER_VALIDATE_INT);

        if ($idValidado === false || $idValidado < 1) {
            throw new RuntimeException(
                'Se ha seleccionado una fotografía no válida.'
            );
        }

        $resultado[] = (int) $idValidado;
    }

    return array_values(array_unique($resultado));
};

/**
 * Sube las fotografías de una vivienda y registra sus rutas en la BD.
 *
 * @throws Throwable Si alguna fotografía no se puede guardar.
 */
$guardarFotografias = function (
    int $idVivienda,
    array $archivos
) use (
    $imagenService,
    $model,
    &$rutasSubidas
): void {

    foreach ($archivos as $archivo) {

        $ruta = $imagenService->subirImagen(
            $archivo,
            $idVivienda
        );

        $rutasSubidas[] = $ruta;

        if (!$model->insertarFoto($idVivienda, $ruta)) {
            throw new RuntimeException(
                'No se ha podido guardar la fotografía en la base de datos.'
            );
        }
    }
};

/**
 * Elimina físicamente los archivos subidos durante una operación fallida.
 */
$limpiarFotografiasSubidas = static function (
    array $rutas
) use ($imagenService): void {

    foreach ($rutas as $ruta) {
        try {
            $imagenService->eliminarImagen($ruta);
        } catch (Throwable $e) {
            // Evitamos que un error de limpieza oculte el error original.
        }
    }
};

/**
 * GESTIONAR OPERACIONES POST.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accio = $_POST['accion'] ?? '';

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

                        $conexion->beginTransaction();

                        // Insertamos primero la vivienda.
                        $model->insertar(
                            $direccion,
                            $descripcio,
                            $preu,
                            $dniUsuari
                        );

                        // Recuperamos el ID generado por MySQL.
                        $idNuevaVivienda = (int) $conexion->lastInsertId();

                        if ($idNuevaVivienda < 1) {
                            throw new RuntimeException(
                                'No se ha podido obtener el identificador de la vivienda.'
                            );
                        }

                        // Subimos y registramos las fotografías.
                        $archivos = $obtenerArchivos();

                        $guardarFotografias(
                            $idNuevaVivienda,
                            $archivos
                        );

                        $conexion->commit();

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

                            // Recuperamos las nuevas fotografías.
                            $archivos = $obtenerArchivos();
                            $hayFotografiasNuevas = !empty($archivos);

                            // Recuperamos las fotografías que se quieren eliminar.
                            $idsFotografiasEliminar = $obtenerIdsFotografiasEliminar();
                            $hayFotografiasEliminar = !empty($idsFotografiasEliminar);

                            if (
                                $sinCambios &&
                                !$hayFotografiasNuevas &&
                                !$hayFotografiasEliminar
                            ) {

                                $errorsVivienda[] = 'Tienes que cambiar algún dato, añadir o eliminar alguna fotografía para poder editar la vivienda.';
                            } else {

                                // Comprobamos que todas las fotografías pertenecen
                                // realmente a esta vivienda.
                                $fotografiasEliminar = [];

                                foreach ($idsFotografiasEliminar as $idFoto) {

                                    $fotografia = $model->consultarFotoPorId(
                                        $idFoto,
                                        $id
                                    );

                                    if (!$fotografia) {
                                        throw new RuntimeException(
                                            'Una de las fotografías seleccionadas no pertenece a esta vivienda.'
                                        );
                                    }

                                    $fotografiasEliminar[] = $fotografia;
                                }

                                $conexion->beginTransaction();

                                // Actualizamos los datos solamente si han cambiado.
                                if (!$sinCambios) {

                                    $modificat = $model->modificar(
                                        $id,
                                        $direccion,
                                        $descripcio,
                                        $preu,
                                        $dniUsuari,
                                        $esAdmin
                                    );

                                    if (!$modificat) {
                                        throw new RuntimeException(
                                            'No se ha podido modificar la vivienda.'
                                        );
                                    }
                                }

                                // Añadimos las nuevas fotografías.
                                if ($hayFotografiasNuevas) {

                                    $guardarFotografias(
                                        $id,
                                        $archivos
                                    );
                                }

                                // Eliminamos los registros de las fotografías seleccionadas.
                                foreach ($fotografiasEliminar as $fotografia) {

                                    $eliminada = $model->eliminarFoto(
                                        (int) $fotografia['id'],
                                        $id
                                    );

                                    if (!$eliminada) {
                                        throw new RuntimeException(
                                            'No se ha podido eliminar una de las fotografías.'
                                        );
                                    }
                                }

                                // Confirmamos todos los cambios de base de datos.
                                $conexion->commit();

                                // Una vez confirmada la transacción, eliminamos
                                // los archivos físicos correspondientes.
                                foreach ($fotografiasEliminar as $fotografia) {

                                    if (!empty($fotografia['ruta'])) {
                                        $imagenService->eliminarImagen(
                                            $fotografia['ruta']
                                        );
                                    }
                                }

                                header('Location: viviendas.php?operacio=modificada');
                                exit;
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

                    // Recuperamos las fotografías antes de eliminar la vivienda.
                    $fotografias = $model->consultarFotos($id);

                    // Eliminamos la vivienda y sus registros de fotografías.
                    $eliminat = $model->esborrar(
                        $id,
                        $dniUsuari,
                        $esAdmin
                    );

                    if ($eliminat) {

                        // Eliminamos también los archivos físicos.
                        foreach ($fotografias as $fotografia) {

                            if (!empty($fotografia['ruta'])) {
                                $imagenService->eliminarImagen(
                                    $fotografia['ruta']
                                );
                            }
                        }

                        header('Location: viviendas.php?operacio=eliminada');
                        exit;
                    } else {

                        $errorsVivienda[] = 'No se ha podido eliminar la vivienda. Comprueba que tienes permisos para hacerlo.';
                    }
                }
            }
        } catch (Throwable $e) {

            // Si hay una transacción abierta, deshacemos los cambios.
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }

            // Eliminamos las fotografías que se hayan subido parcialmente.
            $limpiarFotografiasSubidas($rutasSubidas);

            $errorsVivienda[] = 'Se ha producido un error al guardar los datos de la vivienda. Comprueba las fotografías y vuelve a intentarlo.';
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
 * CARGAR LAS FOTOGRAFÍAS EXISTENTES DEL FORMULARIO.
 *
 * También se ejecuta después de un error al modificar,
 * para que la galería siga apareciendo.
 */
if (
    $mostrarVistaFormulario &&
    !empty($datosVivienda['id']) &&
    $estaAutenticat &&
    !empty($dniUsuari)
) {

    $idFormulario = (int) $datosVivienda['id'];

    $habitatgeFormulario = $model->consultarPerId($idFormulario);

    if ($habitatgeFormulario) {

        $esPropietarioFormulario =
            strtoupper(trim($habitatgeFormulario['dni_propietari']))
            === strtoupper(trim($dniUsuari));

        if ($esAdmin || $esPropietarioFormulario) {

            $fotografiasVivienda = $model->consultarFotos(
                $idFormulario
            );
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

// Cargar las fotografías de cada vivienda.
foreach ($viviendas as &$vivienda) {
    $vivienda['fotografias'] = $model->consultarFotos(
        (int) $vivienda['id']
    );
}

unset($vivienda);

/**
 * CARGAR LA VISTA CORRESPONDIENTE.
 */
if ($mostrarVistaFormulario) {

    require_once __DIR__ . '/../views/vivienda-form.php';
} else {

    require_once __DIR__ . '/../views/viviendas.php';
}
