
<?php

/**
 * Configuración de la conexión a MySQL mediante PDO.
 * Las credenciales se obtienen del archivo .env.
 */

// Cargamos las variables de entorno.
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

// Recuperamos los datos de conexión.
$host = $_ENV['DB_HOST'] ?? 'localhost';
$database = $_ENV['DB_DATABASE'] ?? '';
$username = $_ENV['DB_USERNAME'] ?? '';
$password = $_ENV['DB_PASSWORD'] ?? '';

// Opciones de PDO.
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {

    // Creamos la conexión con MySQL.
    $conexion = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        $options
    );

} catch (PDOException $e) {

    // Registramos el error sin exponer detalles internos.
    error_log(
        'Error de conexión a la base de datos: ' . $e->getMessage()
    );

    // Detenemos la ejecución si falla la conexión.
    die('No se ha podido conectar con la base de datos.');
}
