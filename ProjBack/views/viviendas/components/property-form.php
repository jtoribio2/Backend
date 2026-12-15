
<?php
/**
 * Component: formulari de creació i modificació d'habitatges.
 *
 * Variables rebudes:
 * @var bool $potCrear
 * @var array $errorsVivienda
 * @var array $datosVivienda
 */

$idVivienda = $datosVivienda['id'] ?? null;

$esEdicion = !empty($idVivienda);

$accionFormulario = $esEdicion
    ? 'modificar'
    : 'crear';
?>

<?php if ($potCrear): ?>

    <section class="property-form-section" aria-labelledby="property-form-title">

        <h2 id="property-form-title">
            <?= $esEdicion ? 'Modificar vivienda' : 'Añadir una vivienda' ?>
        </h2>

        <!-- ERRORS -->
        <?php if (!empty($errorsVivienda)): ?>

            <div class="form-errors" role="alert">

                <ul>
                    <?php foreach ($errorsVivienda as $error): ?>

                        <li>
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </li>

                    <?php endforeach; ?>
                </ul>

            </div>

        <?php endif; ?>

        <!-- FORMULARI -->
        <form method="POST" action="viviendas.php">

            <input
                type="hidden"
                name="accion"
                value="<?= $accionFormulario ?>">

            <?php if ($esEdicion): ?>

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $idVivienda ?>">

            <?php endif; ?>

            <div class="form-group">

                <label for="direccion">
                    Dirección
                </label>

                <input
                    type="text"
                    id="direccion"
                    name="direccion"
                    value="<?= htmlspecialchars(
                        $datosVivienda['direccion'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    required>

            </div>

            <div class="form-group">

                <label for="descripcio">
                    Descripción
                </label>

                <textarea
                    id="descripcio"
                    name="descripcio"
                    rows="4"
                    required><?= htmlspecialchars(
                        $datosVivienda['descripcio'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></textarea>

            </div>

            <div class="form-group">

                <label for="preu">
                    Precio de venta (€)
                </label>

                <input
                    type="number"
                    id="preu"
                    name="preu"
                    min="0"
                    step="1"
                    value="<?= htmlspecialchars(
                        (string) ($datosVivienda['preu'] ?? ''),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>">

            </div>

            <button type="submit">
                <?= $esEdicion ? 'Guardar cambios' : 'Crear vivienda' ?>
            </button>

        </form>

    </section>

<?php endif; ?>
