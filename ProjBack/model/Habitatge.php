
<?php

/**
 * Model Habitatge
 *
 * Gestiona les operacions CRUD dels habitatges
 * mitjançant PDO i Prepared Statements.
 *
 * Controla els permisos segons el DNI del propietari
 * i el rol de l'usuari autenticat.
 */

class Habitatge
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Insereix un habitatge.
     *
     * El DNI del propietari l'ha de proporcionar
     * el controlador a partir de l'usuari autenticat.
     */
    public function insertar(
        string $direccion,
        string $descripcio,
        ?int $preu,
        string $dni_propietari
    ): bool {
        $sql = "INSERT INTO habitatges
                (direccion, descripcio, preu, dni_propietari)
                VALUES (:direccion, :descripcio, :preu, :dni_propietari)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'direccion' => $direccion,
            'descripcio' => $descripcio,
            'preu' => $preu,
            'dni_propietari' => strtoupper(trim($dni_propietari))
        ]);
    }

    /**
     * Retorna tots els habitatges.
     */
    public function consultarTots(): array
    {
        $sql = "SELECT * FROM habitatges ORDER BY id DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    /**
     * Cerca un habitatge pel seu ID.
     */
    public function consultarPerId(int $id): array|false
    {
        $sql = "SELECT * FROM habitatges WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'id' => $id
        ]);

        return $consulta->fetch();
    }

    /**
     * Modifica un habitatge.
     *
     * Un USER només pot modificar els seus habitatges.
     * Un ADMIN pot modificar qualsevol habitatge.
     *
     * No permet modificar el DNI del propietari.
     */
    public function modificar(
        int $id,
        string $direccion,
        string $descripcio,
        ?int $preu,
        ?string $dniUsuari,
        bool $esAdmin
    ): bool {

        if (!$esAdmin && empty($dniUsuari)) {
            return false;
        }

        $sql = "UPDATE habitatges
                SET direccion = :direccion,
                    descripcio = :descripcio,
                    preu = :preu
                WHERE id = :id";

        $parametres = [
            'id' => $id,
            'direccion' => $direccion,
            'descripcio' => $descripcio,
            'preu' => $preu
        ];

        if (!$esAdmin) {
            $sql .= " AND dni_propietari = :dni";

            $parametres['dni'] = strtoupper(trim($dniUsuari));
        }

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute($parametres)
            && $consulta->rowCount() > 0;
    }

    /**
     * Esborra un habitatge.
     *
     * Un USER només pot eliminar els seus habitatges.
     * Un ADMIN pot eliminar qualsevol habitatge.
     */
    public function esborrar(
        int $id,
        ?string $dniUsuari,
        bool $esAdmin
    ): bool {

        if (!$esAdmin && empty($dniUsuari)) {
            return false;
        }

        $sql = "DELETE FROM habitatges WHERE id = :id";

        $parametres = [
            'id' => $id
        ];

        if (!$esAdmin) {
            $sql .= " AND dni_propietari = :dni";

            $parametres['dni'] = strtoupper(trim($dniUsuari));
        }

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametres);

        return $consulta->rowCount() > 0;
    }

    /**
     * Cerca habitatges pel DNI del propietari.
     */
    public function consultarPerDni(string $dni): array
    {
        $sql = "SELECT * FROM habitatges
                WHERE dni_propietari = :dni
                ORDER BY id DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'dni' => strtoupper(trim($dni))
        ]);

        return $consulta->fetchAll();
    }

    /**
     * Retorna el nombre total d'habitatges registrats.
     */
    public function comptarTots(): int
    {
        $sql = "SELECT COUNT(*) FROM habitatges";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return (int) $consulta->fetchColumn();
    }

    /**
     * Retorna els habitatges corresponents a una pàgina.
     */
    public function consultarPaginats(
        int $limit,
        int $offset
    ): array {
        $sql = "SELECT *
                FROM habitatges
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bindValue(':limit', $limit, PDO::PARAM_INT);
        $consulta->bindValue(':offset', $offset, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetchAll();
    }

    /**
     * Guarda la ruta de una fotografía asociada a un habitatge.
     */
    public function insertarFoto(
        int $habitatgeId,
        string $ruta
    ): bool {
        $sql = "INSERT INTO habitatge_fotos
                (habitatge_id, ruta)
                VALUES (:habitatge_id, :ruta)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            'habitatge_id' => $habitatgeId,
            'ruta' => $ruta
        ]);
    }

    /**
     * Consulta todas las fotografías de un habitatge.
     */
    public function consultarFotos(int $habitatgeId): array
    {
        $sql = "SELECT id, habitatge_id, ruta, data_pujada
                FROM habitatge_fotos
                WHERE habitatge_id = :habitatge_id
                ORDER BY id ASC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            'habitatge_id' => $habitatgeId
        ]);

        return $consulta->fetchAll();
    }

    /**
     * Consulta una fotografía por su ID y vivienda.
     */
    public function consultarFotoPorId(
        int $fotoId,
        int $habitatgeId
    ): array|false {
        $sql = "SELECT id, habitatge_id, ruta
                FROM habitatge_fotos
                WHERE id = :id
                AND habitatge_id = :habitatge_id";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            'id' => $fotoId,
            'habitatge_id' => $habitatgeId
        ]);

        return $consulta->fetch();
    }

    /**
     * Elimina el registro de una fotografía.
     */
    public function eliminarFoto(
        int $fotoId,
        int $habitatgeId
    ): bool {
        $sql = "DELETE FROM habitatge_fotos
                WHERE id = :id
                AND habitatge_id = :habitatge_id";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            'id' => $fotoId,
            'habitatge_id' => $habitatgeId
        ]);

        return $consulta->rowCount() > 0;
    }
}
