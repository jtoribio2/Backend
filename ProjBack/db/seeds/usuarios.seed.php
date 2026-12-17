
<?php

/**
 * SEED DE USUARIOS - HABITATE
 *
 * Crea usuarios ficticios para la demostración.
 *
 * Requiere:
 * - Conexión PDO en $conexion.
 * - Tabla usuarios.
 */

echo "Creando usuarios de demostración...\n";

// Contraseña común para las cuentas de demostración.
$passwordDemo = password_hash(
    'HabitateDemo2026!',
    PASSWORD_DEFAULT
);

if ($passwordDemo === false) {
    throw new RuntimeException(
        'No se ha podido generar la contraseña de demostración.'
    );
}

$usuarios = [
    [
        'nombre' => 'Administrador Demo',
        'dni' => '00000000T',
        'email' => 'admin@habitate-demo.com',
        'password' => $passwordDemo,
        'rol' => 'ADMIN',
    ],
    [
        'nombre' => 'Carlos Martínez',
        'dni' => '00000001R',
        'email' => 'carlos@habitate-demo.com',
        'password' => $passwordDemo,
        'rol' => 'USER',
    ],
    [
        'nombre' => 'Laura Fernández',
        'dni' => '00000002W',
        'email' => 'laura@habitate-demo.com',
        'password' => $passwordDemo,
        'rol' => 'USER',
    ],
    [
        'nombre' => 'David Rodríguez',
        'dni' => '00000003A',
        'email' => 'david@habitate-demo.com',
        'password' => $passwordDemo,
        'rol' => 'USER',
    ],
];

$sql = "INSERT INTO usuarios
        (nombre, dni, email, password, rol)
        VALUES
        (:nombre, :dni, :email, :password, :rol)";

$consulta = $conexion->prepare($sql);

foreach ($usuarios as $usuario) {
    $consulta->execute([
        'nombre' => $usuario['nombre'],
        'dni' => $usuario['dni'],
        'email' => $usuario['email'],
        'password' => $usuario['password'],
        'rol' => $usuario['rol'],
    ]);

    echo "Usuario creado: {$usuario['email']}\n";
}

echo "Usuarios de demostración creados correctamente.\n";
