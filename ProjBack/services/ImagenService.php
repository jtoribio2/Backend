
<?php

/**
 * Servicio de imágenes de HABITATE.
 *
 * Valida las imágenes recibidas, las redimensiona,
 * las convierte a WebP y las guarda en uploads/viviendas/{id}/.
 */

class ImagenService
{
    private const MAX_SIZE = 8388608; // 8 MB
    private const MAX_PIXELS = 40000000;

    private const MAX_WIDTH = 1200;
    private const MAX_HEIGHT = 1200;

    private const WEBP_QUALITY = 68;

    private string $directorioBase;

    public function __construct()
    {
        $this->directorioBase = dirname(__DIR__)
            . DIRECTORY_SEPARATOR
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'viviendas';
    }

    /**
     * Procesa una imagen subida mediante un formulario.
     */
    public function subirImagen(array $archivo, int $habitatgeId): string
    {
        if (!isset($archivo['error']) || is_array($archivo['error'])) {
            throw new RuntimeException('Archivo no válido.');
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                $this->obtenerErrorSubida((int) $archivo['error'])
            );
        }

        if (
            empty($archivo['tmp_name']) ||
            !is_uploaded_file($archivo['tmp_name'])
        ) {
            throw new RuntimeException('La imagen subida no es válida.');
        }

        if (
            !isset($archivo['size']) ||
            $archivo['size'] <= 0 ||
            $archivo['size'] > self::MAX_SIZE
        ) {
            throw new RuntimeException(
                'La imagen debe ocupar como máximo 8 MB.'
            );
        }

        $contenido = file_get_contents($archivo['tmp_name']);

        if ($contenido === false) {
            throw new RuntimeException(
                'No se ha podido leer la imagen.'
            );
        }

        return $this->guardarDesdeContenido(
            $contenido,
            $habitatgeId
        );
    }

    /**
     * Procesa una imagen descargada o recibida como contenido binario.
     *
     * Utilizado también por el Seed.
     */
    public function guardarDesdeContenido(
        string $contenido,
        int $habitatgeId
    ): string {
        if ($habitatgeId <= 0) {
            throw new RuntimeException(
                'Identificador de vivienda no válido.'
            );
        }

        if (
            $contenido === '' ||
            strlen($contenido) > self::MAX_SIZE
        ) {
            throw new RuntimeException(
                'La imagen debe ocupar como máximo 8 MB.'
            );
        }

        $informacion = @getimagesizefromstring($contenido);

        if ($informacion === false) {
            throw new RuntimeException(
                'El archivo no es una imagen válida.'
            );
        }

        $anchoOriginal = (int) $informacion[0];
        $altoOriginal = (int) $informacion[1];

        if (
            $anchoOriginal <= 0 ||
            $altoOriginal <= 0 ||
            $anchoOriginal > (int) (self::MAX_PIXELS / $altoOriginal)
        ) {
            throw new RuntimeException(
                'Las dimensiones de la imagen son demasiado grandes.'
            );
        }

        $imagenOriginal = @imagecreatefromstring($contenido);

        if ($imagenOriginal === false) {
            throw new RuntimeException(
                'No se ha podido procesar este formato de imagen.'
            );
        }

        $imagenFinal = null;

        try {
            $factor = min(
                self::MAX_WIDTH / $anchoOriginal,
                self::MAX_HEIGHT / $altoOriginal,
                1
            );

            $anchoFinal = max(
                1,
                (int) round($anchoOriginal * $factor)
            );

            $altoFinal = max(
                1,
                (int) round($altoOriginal * $factor)
            );

            $imagenFinal = imagecreatetruecolor(
                $anchoFinal,
                $altoFinal
            );

            if ($imagenFinal === false) {
                throw new RuntimeException(
                    'No se ha podido preparar la imagen.'
                );
            }

            imagealphablending($imagenFinal, false);
            imagesavealpha($imagenFinal, true);

            $transparente = imagecolorallocatealpha(
                $imagenFinal,
                0,
                0,
                0,
                127
            );

            imagefill($imagenFinal, 0, 0, $transparente);

            $redimensionada = imagecopyresampled(
                $imagenFinal,
                $imagenOriginal,
                0,
                0,
                0,
                0,
                $anchoFinal,
                $altoFinal,
                $anchoOriginal,
                $altoOriginal
            );

            if (!$redimensionada) {
                throw new RuntimeException(
                    'No se ha podido redimensionar la imagen.'
                );
            }
        } catch (Throwable $e) {
            if ($imagenFinal !== null && $imagenFinal !== false) {
                imagedestroy($imagenFinal);
            }

            imagedestroy($imagenOriginal);

            throw $e;
        }

        imagedestroy($imagenOriginal);

        $directorioDestino = $this->directorioBase
            . DIRECTORY_SEPARATOR
            . $habitatgeId;

        if (
            !is_dir($directorioDestino) &&
            !mkdir($directorioDestino, 0755, true) &&
            !is_dir($directorioDestino)
        ) {
            imagedestroy($imagenFinal);

            throw new RuntimeException(
                'No se ha podido crear el directorio de imágenes.'
            );
        }

        try {
            $nombreArchivo = bin2hex(random_bytes(16)) . '.webp';

            $rutaAbsoluta = $directorioDestino
                . DIRECTORY_SEPARATOR
                . $nombreArchivo;

            $guardada = imagewebp(
                $imagenFinal,
                $rutaAbsoluta,
                self::WEBP_QUALITY
            );

            if (!$guardada) {
                if (is_file($rutaAbsoluta)) {
                    unlink($rutaAbsoluta);
                }

                throw new RuntimeException(
                    'No se ha podido convertir la imagen a WebP.'
                );
            }
        } finally {
            imagedestroy($imagenFinal);
        }

        return 'uploads/viviendas/'
            . $habitatgeId
            . '/'
            . $nombreArchivo;
    }

    /**
     * Elimina un archivo físico de imagen.
     */
    public function eliminarImagen(string $ruta): bool
    {
        $prefijo = 'uploads/viviendas/';

        if (strpos($ruta, $prefijo) !== 0) {
            return false;
        }

        $rutaRelativa = substr($ruta, strlen($prefijo));

        if (
            $rutaRelativa === '' ||
            strpos($rutaRelativa, '..') !== false ||
            strpos($rutaRelativa, '/') === false
        ) {
            return false;
        }

        $rutaAbsoluta = dirname(__DIR__)
            . DIRECTORY_SEPARATOR
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'viviendas'
            . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $rutaRelativa);

        $baseReal = realpath($this->directorioBase);
        $archivoReal = realpath($rutaAbsoluta);

        if (
            $baseReal === false ||
            $archivoReal === false ||
            strpos(
                $archivoReal,
                $baseReal . DIRECTORY_SEPARATOR
            ) !== 0 ||
            !is_file($archivoReal)
        ) {
            return false;
        }

        return unlink($archivoReal);
    }

    /**
     * Traduce errores de subida de PHP.
     */
    private function obtenerErrorSubida(int $codigo): string
    {
        switch ($codigo) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'La imagen supera el tamaño permitido.';

            case UPLOAD_ERR_PARTIAL:
                return 'La imagen se ha subido parcialmente.';

            case UPLOAD_ERR_NO_FILE:
                return 'No se ha seleccionado ninguna imagen.';

            case UPLOAD_ERR_NO_TMP_DIR:
                return 'No existe el directorio temporal de PHP.';

            case UPLOAD_ERR_CANT_WRITE:
                return 'No se ha podido guardar la imagen.';

            default:
                return 'Se ha producido un error al subir la imagen.';
        }
    }
}
