
<?php

/**
 * Servicio de imágenes de HABITATE.
 *
 * Valida las imágenes recibidas, las convierte a WebP
 * y las guarda en uploads/viviendas/{id}/.
 */

class ImagenService
{
    private const MAX_SIZE = 8388608; // 8 MB
    private const MAX_PIXELS = 40000000;
    private const WEBP_QUALITY = 82;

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
     * Sube y convierte una imagen a WebP.
     *
     * Devuelve la ruta relativa para guardar en MySQL.
     *
     * @throws RuntimeException
     */
    public function subirImagen(array $archivo, int $habitatgeId): string
    {
        if ($habitatgeId <= 0) {
            throw new RuntimeException('Identificador de vivienda no válido.');
        }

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

        $informacion = @getimagesize($archivo['tmp_name']);

        if ($informacion === false) {
            throw new RuntimeException('El archivo no es una imagen válida.');
        }

        $ancho = (int) $informacion[0];
        $alto = (int) $informacion[1];

        if (
            $ancho <= 0 ||
            $alto <= 0 ||
            $ancho > (int) (self::MAX_PIXELS / $alto)
        ) {
            throw new RuntimeException(
                'Las dimensiones de la imagen son demasiado grandes.'
            );
        }

        $imagen = @imagecreatefromstring(
            file_get_contents($archivo['tmp_name'])
        );

        if ($imagen === false) {
            throw new RuntimeException(
                'No se ha podido procesar este formato de imagen.'
            );
        }

        $directorioDestino = $this->directorioBase
            . DIRECTORY_SEPARATOR
            . $habitatgeId;

        if (
            !is_dir($directorioDestino) &&
            !mkdir($directorioDestino, 0755, true) &&
            !is_dir($directorioDestino)
        ) {
            imagedestroy($imagen);

            throw new RuntimeException(
                'No se ha podido crear el directorio de imágenes.'
            );
        }

        $nombreArchivo = bin2hex(random_bytes(16)) . '.webp';

        $rutaAbsoluta = $directorioDestino
            . DIRECTORY_SEPARATOR
            . $nombreArchivo;

        imagealphablending($imagen, false);
        imagesavealpha($imagen, true);

        $guardada = imagewebp(
            $imagen,
            $rutaAbsoluta,
            self::WEBP_QUALITY
        );

        imagedestroy($imagen);

        if (!$guardada) {
            if (is_file($rutaAbsoluta)) {
                unlink($rutaAbsoluta);
            }

            throw new RuntimeException(
                'No se ha podido convertir la imagen a WebP.'
            );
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
