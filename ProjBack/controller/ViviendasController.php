
<?php

/**
 * Controlador d'habitatges.
 *
 * Gestiona les operacions CRUD, la paginació
 * i els permisos dels usuaris de HABITATE.
 */

// Incloem la connexió, el model i l'autenticació.
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../model/Habitatge.php';
require_once __DIR__ . '/../config/auth.php';

// Creem el model.
$model = new Habitatge($conexion);

// Recuperem les dades de l'usuari autenticat.
$rolUsuari = is_array($usuariAutenticat ?? null)
    ? ($usuariAutenticat['rol'] ?? null)
    : null;

$dniUsuari = is_array($usuariAutenticat ?? null)
    ? ($usuariAutenticat['dni'] ?? null)
    : null;

// Comprovem els permisos.
$estaAutenticat = $rolUsuari !== null;
$esAdmin = $rolUsuari === 'ADMIN';
$esUsuari = $rolUsuari === 'USER';
$potCrear = $esAdmin || $esUsuari;

// Variables per a la vista.
$errorsVivienda = [];

$datosVivienda = [
    'direccion' => '',
    'descripcio' => '',
    'preu' => ''
];

/**
 * Gestionem les operacions enviades mitjançant POST.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accio = $_POST['accion'] ?? '';

    // Comprovem que l'usuari estigui autenticat.
    if (!$estaAutenticat || empty($dniUsuari)) {

        $errorsVivienda[] = 'Has d iniciar sessió per fer aquesta operació.';

    } elseif (!in_array($accio, ['crear', 'modificar', 'eliminar'], true)) {

        $errorsVivienda[] = 'L\'operació sol·licitada no és vàlida.';

    } else {

        try {

            // CREAR HABITATGE
            if ($accio === 'crear') {

                if (!$potCrear) {

                    $errorsVivienda[] = 'No tens permisos per crear habitatges.';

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
                        $errorsVivienda[] = 'La direcció és obligatòria.';
                    }

                    if ($descripcio === '') {
                        $errorsVivienda[] = 'La descripció és obligatòria.';
                    }

                    $preu = null;

                    if ($preuText !== '') {

                        if (!is_numeric($preuText) || (float) $preuText < 0) {

                            $errorsVivienda[] = 'El preu ha de ser un número igual o superior a zero.';

                        } elseif ((float) $preuText > PHP_INT_MAX) {

                            $errorsVivienda[] = 'El preu és massa elevat.';

                        } else {

                            $preu = (int) $preuText;
                        }
                    }

                    if (empty($errorsVivienda)) {

                        // El DNI prové sempre de l'usuari autenticat.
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

            // MODIFICAR HABITATGE
            } elseif ($accio === 'modificar') {

                $id = filter_var(
                    $_POST['id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $direccion = trim($_POST['direccion'] ?? '');
                $descripcio = trim($_POST['descripcio'] ?? '');
                $preuText = trim($_POST['preu'] ?? '');

                $datosVivienda = [
                    'direccion' => $direccion,
                    'descripcio' => $descripcio,
                    'preu' => $preuText
                ];

                if ($id === false || $id === null || $id < 1) {
                    $errorsVivienda[] = 'L\'habitatge seleccionat no és vàlid.';
                }

                if ($direccion === '') {
                    $errorsVivienda[] = 'La direcció és obligatòria.';
                }

                if ($descripcio === '') {
                    $errorsVivienda[] = 'La descripció és obligatòria.';
                }

                $preu = null;

                if ($preuText !== '') {

                    if (!is_numeric($preuText) || (float) $preuText < 0) {

                        $errorsVivienda[] = 'El preu ha de ser un número igual o superior a zero.';

                    } elseif ((float) $preuText > PHP_INT_MAX) {

                        $errorsVivienda[] = 'El preu és massa elevat.';

                    } else {

                        $preu = (int) $preuText;
                    }
                }

                if (empty($errorsVivienda)) {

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

                        $errorsVivienda[] = 'No s\'ha pogut modificar l\'habitatge. Comprova que tinguis permisos per fer-ho.';
                    }
                }

            // ELIMINAR HABITATGE
            } elseif ($accio === 'eliminar') {

                $id = filter_var(
                    $_POST['id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if ($id === false || $id === null || $id < 1) {

                    $errorsVivienda[] = 'L\'habitatge seleccionat no és vàlid.';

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

                        $errorsVivienda[] = 'No s\'ha pogut eliminar l\'habitatge. Comprova que tinguis permisos per fer-ho.';
                    }
                }
            }

        } catch (PDOException $e) {

            $errorsVivienda[] = 'S\'ha produït un error en guardar les dades de l\'habitatge.';
        }
    }
}

// OPCIONS DE PAGINACIÓ.
$opcionsPerPagina = [5, 10, 15, 20];

$habitatgesPerPagina = filter_input(
    INPUT_GET,
    'per_pagina',
    FILTER_VALIDATE_INT
);

// Si el valor no és vàlid, establim 5 per defecte.
if (
    $habitatgesPerPagina === false ||
    $habitatgesPerPagina === null ||
    !in_array($habitatgesPerPagina, $opcionsPerPagina, true)
) {
    $habitatgesPerPagina = 5;
}

// Obtenim el nombre total d'habitatges.
$totalHabitatges = $model->comptarTots();

// Calculem el nombre total de pàgines.
$totalPagines = max(
    1,
    (int) ceil($totalHabitatges / $habitatgesPerPagina)
);

// Obtenim la pàgina sol·licitada.
$paginaActual = filter_input(
    INPUT_GET,
    'pagina',
    FILTER_VALIDATE_INT
);

// Si la pàgina no és vàlida, establim la primera.
if (
    $paginaActual === false ||
    $paginaActual === null ||
    $paginaActual < 1
) {
    $paginaActual = 1;
}

// Evitem accedir a una pàgina superior a l'última.
if ($paginaActual > $totalPagines) {
    $paginaActual = $totalPagines;
}

// Calculem el desplaçament.
$offset = ($paginaActual - 1) * $habitatgesPerPagina;

// Obtenim els habitatges de la pàgina actual.
$viviendas = $model->consultarPaginats(
    $habitatgesPerPagina,
    $offset
);

// Carreguem la vista.
require_once __DIR__ . '/../views/viviendas.php';
