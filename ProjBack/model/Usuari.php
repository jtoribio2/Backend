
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
     * Registra un usuari tradicional.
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

    /**
     * Cerca un usuari pel seu identificador de GitHub.
     */
    public function consultarPerGithubId(string $githubId): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE github_id = :github_id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'github_id' => $githubId
        ]);

        return $consulta->fetch();
    }

    /**
     * Registra un usuari nou amb GitHub i el DNI completat.
     */
    public function registrarAmbGithubComplet(
        string $nombre,
        string $email,
        string $githubId,
        string $dni
    ): bool {
        $sql = "INSERT INTO usuarios (
                    nombre,
                    dni,
                    email,
                    password,
                    github_id,
                    rol
                )
                VALUES (
                    :nombre,
                    :dni,
                    :email,
                    NULL,
                    :github_id,
                    'USER'
                )";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'nombre' => trim($nombre),
            'dni' => strtoupper(trim($dni)),
            'email' => trim($email),
            'github_id' => $githubId
        ]);
    }

    /**
     * Completa les dades de DNI d'un compte de GitHub existent.
     */
    public function completarRegistreGithub(
        string $githubId,
        string $dni
    ): bool {
        $sql = "UPDATE usuarios
                SET dni = :dni
                WHERE github_id = :github_id
                AND dni IS NULL";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'dni' => strtoupper(trim($dni)),
            'github_id' => $githubId
        ]) && $consulta->rowCount() === 1;
    }

    /**
     * Vincula un compte tradicional existent amb GitHub.
     */
    public function vincularGithub(
        int $id,
        string $githubId
    ): bool {
        $sql = "UPDATE usuarios
                SET github_id = :github_id
                WHERE id = :id
                AND github_id IS NULL";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'github_id' => $githubId,
            'id' => $id
        ]) && $consulta->rowCount() === 1;
    }
}
