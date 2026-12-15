
<?php
/**
 * Component: formulari de creació i modificació d'habitatges.
 *
 * Variables rebudes:
 * @var bool $potCrear
 * @var bool $mostrarFormulario
 * @var array $errorsVivienda
 * @var array $datosVivienda
 */

$idVivienda = $datosVivienda['id'] ?? null;
$esEdicion = !empty($idVivienda);

$accionFormulario = $esEdicion ? 'modificar' : 'crear';
?>

<?php if ($mostrarFormulario ?? $potCrear): ?>

    <main class="property-form-page">

        <section class="property-form-card" aria-labelledby="property-form-title">

            <!-- CABECERA DEL FORMULARIO -->
            <div class="property-form-heading">

                <span class="property-form-eyebrow">
                    HABITATE · INMOBILIARIA
                </span>

                <div class="property-form-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 10.5 12 3l9 7.5"></path>
                        <path d="M5 9v12h14V9"></path>
                        <path d="M9 21v-7h6v7"></path>
                    </svg>
                </div>

                <h1 id="property-form-title">
                    <?= $esEdicion ? 'Modificar vivienda' : 'Añadir una vivienda' ?>
                </h1>

                <div class="property-form-decoration"></div>

                <p>
                    <?= $esEdicion
                        ? 'Actualiza la información de tu propiedad.'
                        : 'Completa los datos para publicar una nueva propiedad.' ?>
                </p>

            </div>

            <!-- ERRORES -->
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

            <!-- FORMULARIO -->
            <form method="POST" action="viviendas.php" class="property-form">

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

                <div class="property-form-fields">

                    <!-- DIRECCIÓN -->
                    <div class="form-group">
                        <label for="direccion">
                            Dirección de la vivienda
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="direccion"
                            name="direccion"
                            placeholder="Ej. Carrer del Portal 9, Blanes"
                            value="<?= htmlspecialchars(
                                $datosVivienda['direccion'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            required>
                    </div>

                    <!-- DESCRIPCIÓN -->
                    <div class="form-group">
                        <label for="descripcio">
                            Descripción
                            <span>*</span>
                        </label>

                        <textarea
                            id="descripcio"
                            name="descripcio"
                            rows="5"
                            placeholder="Describe las características de la vivienda..."
                            required><?= htmlspecialchars(
                                $datosVivienda['descripcio'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?></textarea>
                    </div>

                    <!-- PRECIO -->
                    <div class="form-group">
                        <label for="preu">
                            Precio de venta (€)
                        </label>

                        <div class="property-price-input">
                            <input
                                type="number"
                                id="preu"
                                name="preu"
                                min="0"
                                step="1"
                                placeholder="Ej. 285000"
                                value="<?= htmlspecialchars(
                                    (string) ($datosVivienda['preu'] ?? ''),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>">

                            <span>€</span>
                        </div>
                    </div>

                </div>

                <!-- ACCIONES -->
                <div class="property-form-actions">

                    <a href="viviendas.php" class="property-form-cancel">
                        Cancelar
                    </a>

                    <button type="submit" class="property-form-submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m5 12 4 4L19 6"></path>
                        </svg>

                        <?= $esEdicion ? 'Guardar cambios' : 'Publicar vivienda' ?>
                    </button>

                </div>

            </form>

        </section>

    </main>

<?php endif; ?>
