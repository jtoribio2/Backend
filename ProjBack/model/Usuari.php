
<?php

/**
 * Model Usuari
 *
 * Gestiona les operacions relacionades amb els usuaris:
 * registre, consulta, autenticació i administració mitjançant PDO.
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

    /**
     * Recupera els usuaris paginats.
     */
    public function consultarUsuarisPaginats(
        int $limit,
        int $offset
    ): array {
        $sql = "SELECT
                    id,
                    nombre,
                    dni,
                    email,
                    rol,
                    github_id
                FROM usuarios
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bindValue(':limit', $limit, PDO::PARAM_INT);
        $consulta->bindValue(':offset', $offset, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compta el nombre total d'usuaris registrats.
     */
    public function comptarUsuaris(): int
    {
        $sql = "SELECT COUNT(*) FROM usuarios";

        $consulta = $this->conexion->query($sql);

        return (int) $consulta->fetchColumn();
    }

    // ==========================================
    // RECUPERACIÓ DE CONTRASENYA
    // ==========================================

    /**
     * Guarda el hash d'un token de recuperació.
     *
     * El token caduca al cap de 30 minuts.
     * Si l'usuari ja té un token, se substitueix.
     */
    public function guardarTokenRecuperacio(
        int $userId,
        string $tokenHash
    ): bool {
        $sql = "INSERT INTO password_resets (
                    user_id,
                    token_hash,
                    expires_at
                )
                VALUES (
                    :user_id,
                    :token_hash,
                    DATE_ADD(NOW(), INTERVAL 30 MINUTE)
                )
                ON DUPLICATE KEY UPDATE
                    token_hash = :token_hash_update,
                    expires_at = DATE_ADD(NOW(), INTERVAL 30 MINUTE),
                    created_at = CURRENT_TIMESTAMP";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'user_id' => $userId,
            'token_hash' => $tokenHash,
            'token_hash_update' => $tokenHash
        ]);
    }

    /**
     * Consulta un token de recuperació vàlid.
     */
    public function consultarTokenRecuperacio(
        string $tokenHash
    ): array|false {
        $sql = "SELECT
                    pr.user_id,
                    pr.expires_at,
                    u.email
                FROM password_resets pr
                INNER JOIN usuarios u
                    ON u.id = pr.user_id
                WHERE pr.token_hash = :token_hash
                AND pr.expires_at > NOW()
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            'token_hash' => $tokenHash
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Restableix la contrasenya i consumeix el token.
     *
     * Comprova novament la validesa del token
     * dins de la transacció per evitar reutilitzacions.
     */
    public function restablirPassword(
        string $tokenHash,
        string $nuevaPassword
    ): bool {
        try {
            $this->conexion->beginTransaction();

            // Comprovem que el token existeix i no ha caducat.
            $sqlToken = "SELECT user_id
                         FROM password_resets
                         WHERE token_hash = :token_hash
                         AND expires_at > NOW()
                         FOR UPDATE";

            $consultaToken = $this->conexion->prepare($sqlToken);

            $consultaToken->execute([
                'token_hash' => $tokenHash
            ]);

            $userId = $consultaToken->fetchColumn();

            if ($userId === false) {
                $this->conexion->rollBack();
                return false;
            }

            // Generem el hash segur de la nova contrasenya.
            $passwordHash = password_hash(
                $nuevaPassword,
                PASSWORD_DEFAULT
            );

            if ($passwordHash === false) {
                throw new RuntimeException(
                    'No s\'ha pogut generar el hash de la contrasenya.'
                );
            }

            // Actualitzem la contrasenya de l'usuari.
            $sqlPassword = "UPDATE usuarios
                            SET password = :password
                            WHERE id = :id";

            $consultaPassword = $this->conexion->prepare($sqlPassword);

            $consultaPassword->execute([
                'password' => $passwordHash,
                'id' => $userId
            ]);

            if ($consultaPassword->rowCount() !== 1) {
                $this->conexion->rollBack();
                return false;
            }

            // Eliminem el token perquè no es pugui reutilitzar.
            $sqlEliminar = "DELETE FROM password_resets
                            WHERE token_hash = :token_hash";

            $consultaEliminar = $this->conexion->prepare($sqlEliminar);

            $consultaEliminar->execute([
                'token_hash' => $tokenHash
            ]);

            // Confirmem els canvis.
            $this->conexion->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            error_log(
                'Error restablint la contrasenya: ' . $e->getMessage()
            );

            return false;
        }
    }

    // ==========================================
    // ADMINISTRACIÓ D'USUARIS
    // ==========================================

    /**
     * Comprova si un email pertany a un altre usuari.
     */
    public function existeixEmailEnAltreUsuari(
        string $email,
        int $id
    ): bool {
        $sql = "SELECT COUNT(*)
                FROM usuarios
                WHERE email = :email
                AND id != :id";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            'email' => trim($email),
            'id' => $id
        ]);

        return (int) $consulta->fetchColumn() > 0;
    }

    /**
     * Comprova si un DNI pertany a un altre usuari.
     */
    public function existeixDniEnAltreUsuari(
        string $dni,
        int $id
    ): bool {
        $sql = "SELECT COUNT(*)
                FROM usuarios
                WHERE dni = :dni
                AND id != :id";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            'dni' => strtoupper(trim($dni)),
            'id' => $id
        ]);

        return (int) $consulta->fetchColumn() > 0;
    }

    /**
     * Actualitza les dades personals d'un usuari.
     */
    public function actualitzarUsuari(
        int $id,
        string $nombre,
        string $dni,
        string $email
    ): bool {
        $sql = "UPDATE usuarios
                SET nombre = :nombre,
                    dni = :dni,
                    email = :email
                WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'nombre' => trim($nombre),
            'dni' => strtoupper(trim($dni)),
            'email' => trim($email),
            'id' => $id
        ]);
    }

    /**
     * Canvia el rol d'un usuari.
     */
    public function cambiarRol(
        int $id,
        string $rol
    ): bool {
        if (!in_array($rol, ['USER', 'ADMIN'], true)) {
            return false;
        }

        $sql = "UPDATE usuarios
                SET rol = :rol
                WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'rol' => $rol,
            'id' => $id
        ]);
    }

    /**
     * Elimina un usuari i totes les seves vivendes publicades.
     */
    public function eliminarUsuari(int $id): bool
    {
        try {
            // Iniciem una transacció.
            $this->conexion->beginTransaction();

            // Recuperem el DNI de l'usuari.
            $sqlUsuari = "SELECT dni
                          FROM usuarios
                          WHERE id = :id
                          FOR UPDATE";

            $consultaUsuari = $this->conexion->prepare($sqlUsuari);

            $consultaUsuari->execute([
                'id' => $id
            ]);

            $dni = $consultaUsuari->fetchColumn();

            // Comprovem que l'usuari existeix.
            if ($dni === false) {
                $this->conexion->rollBack();
                return false;
            }

            // Eliminem les vivendes publicades per l'usuari.
            if ($dni !== null && $dni !== '') {
                $sqlHabitatges = "DELETE FROM habitatges
                                  WHERE dni_propietari = :dni";

                $consultaHabitatges = $this->conexion->prepare($sqlHabitatges);

                $consultaHabitatges->execute([
                    'dni' => $dni
                ]);
            }

            // Eliminem l'usuari.
            $sqlEliminar = "DELETE FROM usuarios
                            WHERE id = :id";

            $consultaEliminar = $this->conexion->prepare($sqlEliminar);

            $consultaEliminar->execute([
                'id' => $id
            ]);

            // Comprovem que s'ha eliminat correctament.
            if ($consultaEliminar->rowCount() !== 1) {
                $this->conexion->rollBack();
                return false;
            }

            // Confirmem els canvis.
            $this->conexion->commit();

            return true;

        } catch (Throwable $e) {

            // Desfem els canvis si es produeix un error.
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            error_log(
                'Error eliminant usuari: ' . $e->getMessage()
            );

            return false;
        }
    }
}
