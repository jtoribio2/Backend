
<?php

/**
 * SEED PRINCIPAL - HABITATE
 *
 * Ejecuta la carga inicial de datos de demostración.
 *
 * Uso desde la terminal, situado en la raíz del proyecto:
 * php database/seeds/seed.php
 */

// Evitar que el Seed se ejecute desde el navegador.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Acceso no permitido. Ejecuta este archivo desde la terminal.\n");
}

require_once __DIR__ . '/../../config/connect.php';

try {
    // Comprobar la conexión.
    if (!isset($conexion) || !$conexion instanceof PDO) {
        throw new RuntimeException(
            'No se ha podido establecer la conexión con la base de datos.'
        );
    }

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "\n====================================\n";
    echo "       HABITATE - SEED DEMO\n";
    echo "====================================\n\n";

    // Comprobar si ya existen datos.
    $consulta = $conexion->query(
        "SELECT
            (SELECT COUNT(*) FROM usuarios) AS total_usuarios,
            (SELECT COUNT(*) FROM habitatges) AS total_habitatges"
    );

    $totales = $consulta->fetch(PDO::FETCH_ASSOC);

    if (
        (int) $totales['total_usuarios'] > 0 ||
        (int) $totales['total_habitatges'] > 0
    ) {
        echo "La base de datos ya contiene información.\n";
        echo "No se han insertado datos para evitar duplicados.\n\n";
        exit(0);
    }

    echo "Base de datos vacía. Iniciando Seed...\n\n";

    // Comprobar que existen los archivos necesarios.
    $archivosSeed = [
        __DIR__ . '/usuarios.seed.php',
        __DIR__ . '/habitatges.seed.php',
    ];

    foreach ($archivosSeed as $archivo) {
        if (!file_exists($archivo)) {
            throw new RuntimeException(
                'No se encuentra el archivo: ' . basename($archivo)
            );
        }
    }

    // Ejecutar todos los Seeds dentro de una transacción.
    $conexion->beginTransaction();

    try {
        require __DIR__ . '/usuarios.seed.php';
        require __DIR__ . '/habitatges.seed.php';

        $conexion->commit();

        echo "\n====================================\n";
        echo "       SEED COMPLETADO\n";
        echo "====================================\n\n";

    } catch (Throwable $e) {

        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }

        throw $e;
    }

} catch (Throwable $e) {

    echo "\nERROR AL EJECUTAR EL SEED:\n";
    echo $e->getMessage() . "\n";

    exit(1);
}
