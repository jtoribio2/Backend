<?php

/**
 * Model Usuari
 *
 * Gestiona les operacions relacionades amb els usuaris:
 * registre, consulta i autenticació mitjançant PDO.
 */

class Usuari
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Comprova si un correu ja està registrat.
     */
    public function existeixEmail(string $email): bool
    {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE email = :email";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'email' => $email
        ]);

        return (int) $consulta->fetchColumn() > 0;
    }

    /**
     * Comprova si un DNI ja està registrat.
     */
    public function existeixDni(string $dni): bool
    {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE dni = :dni";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'dni' => strtoupper(trim($dni))
        ]);

        return (int) $consulta->fetchColumn() > 0;
    }

    /**
     * Registra un usuari nou amb el rol USER.
     */
    public function registrar(
        string $nombre,
        string $dni,
        string $email,
        string $password
    ): bool {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (
                    nombre,
                    dni,
                    email,
                    password,
                    rol
                )
                VALUES (
                    :nombre,
                    :dni,
                    :email,
                    :password,
                    'USER'
                )";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'nombre' => trim($nombre),
            'dni' => strtoupper(trim($dni)),
            'email' => trim($email),
            'password' => $passwordHash
        ]);
    }

    /**
     * Cerca un usuari pel seu correu electrònic.
     */
    public function consultarPerEmail(string $email): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'email' => trim($email)
        ]);

        return $consulta->fetch();
    }

    /**
     * Cerca un usuari pel seu identificador.
     */
    public function consultarPerId(int $id): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'id' => $id
        ]);

        return $consulta->fetch();
    }
}