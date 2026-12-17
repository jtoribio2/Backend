
<?php

/**
 * SEED DE HABITATGES - HABITATE
 *
 * Crea 30 viviendas ficticias y descarga sus fotografías.
 * Todas las imágenes pasan por ImagenService para:
 * - Redimensionar a un máximo de 1200 x 1200 píxeles.
 * - Convertir a WebP con calidad 68.
 * - Guardarse en uploads/viviendas/{id}/.
 *
 * Requisitos:
 * - PHP 8.0
 * - PDO
 * - Extensión cURL
 * - GD con soporte WebP
 */

echo "Creando viviendas de demostración...\n";

// Cargar el servicio centralizado de imágenes.
require_once dirname(__DIR__, 2)
    . DIRECTORY_SEPARATOR
    . 'services'
    . DIRECTORY_SEPARATOR
    . 'ImagenService.php';

// Comprobar soporte para descargar imágenes.
if (!function_exists('curl_init')) {
    throw new RuntimeException(
        'La extensión cURL de PHP no está habilitada.'
    );
}

// Comprobar soporte WebP.
if (!function_exists('imagewebp')) {
    throw new RuntimeException(
        'GD no tiene soporte para convertir imágenes a WebP.'
    );
}

// Inicializar servicio de imágenes.
$imagenService = new ImagenService();

// Comprobar usuarios de demostración.
$consultaUsuarios = $conexion->query(
    "SELECT dni FROM usuarios
     WHERE email IN (
        'carlos@habitate-demo.com',
        'laura@habitate-demo.com',
        'david@habitate-demo.com'
     )
     ORDER BY id ASC"
);

$dnisDisponibles = $consultaUsuarios->fetchAll(PDO::FETCH_COLUMN);

if (count($dnisDisponibles) !== 3) {
    throw new RuntimeException(
        'No se encuentran los tres usuarios de demostración. Ejecuta primero el Seed de usuarios.'
    );
}

// Fotografías de Pexels.
$imagenes = [
    'https://images.pexels.com/photos/7587880/pexels-photo-7587880.jpeg',
    'https://images.pexels.com/photos/8134821/pexels-photo-8134821.jpeg',
    'https://images.pexels.com/photos/5490352/pexels-photo-5490352.jpeg',
    'https://images.pexels.com/photos/19168388/pexels-photo-19168388.jpeg',
    'https://images.pexels.com/photos/19227220/pexels-photo-19227220.jpeg',
    'https://images.pexels.com/photos/20858565/pexels-photo-20858565.jpeg',
];

// 30 viviendas ficticias.
$viviendas = [
    ['direccion' => 'C/ Major 12, Blanes', 'descripcio' => 'Casa familiar con jardín', 'preu' => 245000],
    ['direccion' => 'C/ Ample 8, Blanes', 'descripcio' => 'Piso luminoso y amplio', 'preu' => 185000],
    ['direccion' => 'Av. Mediterrani 21', 'descripcio' => 'Chalet con terraza', 'preu' => 320000],
    ['direccion' => 'C/ Girona 15, Blanes', 'descripcio' => 'Apartamento reformado', 'preu' => 165000],
    ['direccion' => 'C/ Vila 4, Blanes', 'descripcio' => 'Casa cerca del centro', 'preu' => 275000],
    ['direccion' => 'C/ Mar 17, Lloret', 'descripcio' => 'Piso con vistas al mar', 'preu' => 210000],
    ['direccion' => 'C/ Sant Pere 9', 'descripcio' => 'Casa de estilo moderno', 'preu' => 295000],
    ['direccion' => 'Av. Fenals 32', 'descripcio' => 'Apartamento con piscina', 'preu' => 230000],
    ['direccion' => 'C/ Costa 11, Lloret', 'descripcio' => 'Casa con patio privado', 'preu' => 260000],
    ['direccion' => 'C/ Marina 6, Lloret', 'descripcio' => 'Piso recién reformado', 'preu' => 175000],
    ['direccion' => 'C/ Centre 14, Girona', 'descripcio' => 'Piso céntrico', 'preu' => 195000],
    ['direccion' => 'C/ Nou 3, Girona', 'descripcio' => 'Casa tradicional', 'preu' => 285000],
    ['direccion' => 'Av. França 18, Girona', 'descripcio' => 'Vivienda con garaje', 'preu' => 315000],
    ['direccion' => 'C/ Pedra 7, Girona', 'descripcio' => 'Apartamento acogedor', 'preu' => 155000],
    ['direccion' => 'C/ Migdia 22, Girona', 'descripcio' => 'Casa con terraza grande', 'preu' => 340000],
    ['direccion' => 'C/ Estació 5, Vidreres', 'descripcio' => 'Casa independiente', 'preu' => 225000],
    ['direccion' => 'C/ Església 10', 'descripcio' => 'Piso familiar', 'preu' => 145000],
    ['direccion' => 'C/ Montseny 16', 'descripcio' => 'Casa con jardín amplio', 'preu' => 275000],
    ['direccion' => 'Av. Catalunya 9', 'descripcio' => 'Chalet moderno', 'preu' => 360000],
    ['direccion' => 'C/ Pi 13, Vidreres', 'descripcio' => 'Casa de dos plantas', 'preu' => 250000],
    ['direccion' => 'C/ Nou 19, Tordera', 'descripcio' => 'Piso luminoso', 'preu' => 160000],
    ['direccion' => 'C/ Riera 6, Tordera', 'descripcio' => 'Casa con patio', 'preu' => 230000],
    ['direccion' => 'Av. Costa Brava 25', 'descripcio' => 'Chalet con piscina', 'preu' => 395000],
    ['direccion' => 'C/ Llevant 8, Tordera', 'descripcio' => 'Apartamento moderno', 'preu' => 180000],
    ['direccion' => 'C/ Mont 3, Calella', 'descripcio' => 'Piso cerca de playa', 'preu' => 215000],
    ['direccion' => 'C/ Església 12', 'descripcio' => 'Casa reformada', 'preu' => 290000],
    ['direccion' => 'Av. Mar 20, Calella', 'descripcio' => 'Apartamento con balcón', 'preu' => 195000],
    ['direccion' => 'C/ Centre 7, Malgrat', 'descripcio' => 'Casa familiar', 'preu' => 240000],
    ['direccion' => 'C/ Pineda 15', 'descripcio' => 'Piso con terraza', 'preu' => 170000],
    ['direccion' => 'Av. Mediterrani 10', 'descripcio' => 'Vivienda de diseño', 'preu' => 330000],
];

// Directorio físico de fotografías.
$directorioBase = dirname(__DIR__, 2)
    . DIRECTORY_SEPARATOR
    . 'uploads'
    . DIRECTORY_SEPARATOR
    . 'viviendas';

// Rutas físicas creadas durante el Seed.
$rutasCreadas = [];

// Contador de fotografías guardadas correctamente.
$totalFotografiasGuardadas = 0;

/**
 * Descarga una imagen y la devuelve como contenido binario.
 */
$descargarImagen = static function (string $url): string {

    $curl = curl_init($url);

    if ($curl === false) {
        throw new RuntimeException(
            'No se ha podido iniciar la descarga de una fotografía.'
        );
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_MAXFILESIZE => 8 * 1024 * 1024,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_USERAGENT => 'HABITATE-Demo-Seed/1.0',
        CURLOPT_HTTPHEADER => [
            'Accept: image/jpeg,image/png,image/webp,image/avif'
        ],
    ]);

    $contenido = curl_exec($curl);
    $codigoHTTP = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);

    curl_close($curl);

    if ($contenido === false || $codigoHTTP !== 200) {
        throw new RuntimeException(
            'No se ha podido descargar una fotografía. HTTP: '
            . $codigoHTTP . '. ' . $error
        );
    }

    if (strlen($contenido) > 8 * 1024 * 1024) {
        throw new RuntimeException(
            'Una fotografía supera el límite de 8 MB.'
        );
    }

    return $contenido;
};

/**
 * Descarga una fotografía y utiliza ImagenService
 * para redimensionarla y convertirla a WebP.
 */
$guardarImagenWebp = static function (
    string $url,
    int $idVivienda
) use (
    $descargarImagen,
    $imagenService,
    $directorioBase,
    &$rutasCreadas
): string {

    $contenido = $descargarImagen($url);

    // Procesar la imagen con el servicio centralizado.
    $ruta = $imagenService->guardarDesdeContenido(
        $contenido,
        $idVivienda
    );

    // Registrar la ruta física para poder limpiar en caso de error.
    $rutaAbsoluta = dirname(__DIR__, 2)
        . DIRECTORY_SEPARATOR
        . str_replace(
            '/',
            DIRECTORY_SEPARATOR,
            $ruta
        );

    $rutasCreadas[] = $rutaAbsoluta;

    return $ruta;
};

// Preparar consultas.
$sqlVivienda = "INSERT INTO habitatges
    (direccion, descripcio, preu, dni_propietari)
    VALUES
    (:direccion, :descripcio, :preu, :dni_propietari)";

$sqlFotografia = "INSERT INTO habitatge_fotos
    (habitatge_id, ruta)
    VALUES
    (:habitatge_id, :ruta)";

$consultaVivienda = $conexion->prepare($sqlVivienda);
$consultaFotografia = $conexion->prepare($sqlFotografia);

try {

    foreach ($viviendas as $indice => $vivienda) {

        // Repartir las viviendas entre los tres usuarios.
        $dniPropietario = $dnisDisponibles[$indice % 3];

        // Insertar vivienda.
        $consultaVivienda->execute([
            'direccion' => $vivienda['direccion'],
            'descripcio' => $vivienda['descripcio'],
            'preu' => $vivienda['preu'],
            'dni_propietari' => $dniPropietario,
        ]);

        $idVivienda = (int) $conexion->lastInsertId();

        if ($idVivienda < 1) {
            throw new RuntimeException(
                'No se ha podido obtener el ID de una vivienda.'
            );
        }

        echo "\nVivienda creada: {$vivienda['direccion']} "
            . "(ID {$idVivienda})\n";

        // Descargar dos fotografías por vivienda.
        for ($i = 0; $i < 2; $i++) {

            $indiceImagen = ($indice * 2 + $i) % count($imagenes);

            $ruta = null;

            try {

                $ruta = $guardarImagenWebp(
                    $imagenes[$indiceImagen],
                    $idVivienda
                );

                // Registrar fotografía en MySQL.
                $consultaFotografia->execute([
                    'habitatge_id' => $idVivienda,
                    'ruta' => $ruta,
                ]);

                $totalFotografiasGuardadas++;

                echo "  Fotografía guardada: {$ruta}\n";

            } catch (Throwable $e) {

                // Si falla el registro en MySQL, eliminar el archivo creado.
                if ($ruta !== null) {
                    $imagenService->eliminarImagen($ruta);

                    $rutaAbsoluta = dirname(__DIR__, 2)
                        . DIRECTORY_SEPARATOR
                        . str_replace(
                            '/',
                            DIRECTORY_SEPARATOR,
                            $ruta
                        );

                    $indiceRuta = array_search(
                        $rutaAbsoluta,
                        $rutasCreadas,
                        true
                    );

                    if ($indiceRuta !== false) {
                        unset($rutasCreadas[$indiceRuta]);
                    }
                }

                echo "  AVISO: Fotografía omitida.\n";
                echo "  Motivo: {$e->getMessage()}\n";
            }
        }
    }

    echo "\n====================================\n";
    echo "       RESUMEN DEL SEED\n";
    echo "====================================\n";

    echo "Viviendas creadas: "
        . count($viviendas)
        . "\n";

    echo "Fotografías guardadas: "
        . $totalFotografiasGuardadas
        . "\n";

    echo "Fotografías omitidas: "
        . ((count($viviendas) * 2) - $totalFotografiasGuardadas)
        . "\n";

    echo "\nSeed de viviendas completado.\n";

} catch (Throwable $e) {

    // El Seed principal hará rollback de la base de datos.
    // Aquí eliminamos los archivos físicos creados.
    foreach ($rutasCreadas as $ruta) {
        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }

    throw $e;
}
