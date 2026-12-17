
<?php
/**
 * Component: targeta individual d'un habitatge.
 *
 * Variables rebudes:
 * @var array $vivienda
 * @var array|null $usuariAutenticat
 * @var bool $esAdmin
 */

$dniActual = $usuariAutenticat['dni'] ?? null;

$esPropietario = $dniActual !== null
    && strtoupper(trim($dniActual)) === strtoupper(trim($vivienda['dni_propietari']));

$potGestionar = $esAdmin || $esPropietario;

$urlDetalle = BASE_PATH . 'vivienda.php?id=' . (int) $vivienda['id'];

$tieneFotografia = !empty($vivienda['fotografias'][0]['ruta']);

$urlFotografia = $tieneFotografia
    ? BASE_PATH . ltrim($vivienda['fotografias'][0]['ruta'], '/')
    : null;
?>

<article
    class="property-card"
    tabindex="0"
    role="link"
    aria-label="Ver detalles de la vivienda: <?= htmlspecialchars($vivienda['direccion'], ENT_QUOTES, 'UTF-8') ?>"
    data-url="<?= htmlspecialchars($urlDetalle, ENT_QUOTES, 'UTF-8') ?>"
    data-search="<?= htmlspecialchars(
        $vivienda['direccion'] . ' ' .
        $vivienda['descripcio'] . ' ' .
        $vivienda['dni_propietari'],
        ENT_QUOTES,
        'UTF-8'
    ) ?>">

    <!-- IMAGEN -->
    <div
        class="property-image"
        role="img"
        aria-label="<?= $tieneFotografia
            ? 'Fotografía de la vivienda'
            : 'Imagen de la vivienda no disponible' ?>">

        <span class="property-reference">
            REF. #<?= str_pad($vivienda['id'], 3, '0', STR_PAD_LEFT) ?>
        </span>

        <span class="property-status">
            Disponible
        </span>

        <?php if ($tieneFotografia): ?>

            <img
                src="<?= htmlspecialchars($urlFotografia, ENT_QUOTES, 'UTF-8') ?>"
                alt="Fotografía de la vivienda"
                loading="lazy"
                decoding="async"
                fetchpriority="low"
                width="600"
                height="400"
                style="width: 100%; height: 100%; object-fit: cover;">

        <?php else: ?>

            <div class="image-placeholder" aria-hidden="true">
                <svg viewBox="0 0 64 64">
                    <path d="M8 29 L32 9 L56 29"></path>
                    <path d="M14 26 V55 H50 V26"></path>
                    <path d="M26 55 V38 H38 V55"></path>
                    <path d="M22 29 H25"></path>
                    <path d="M39 29 H42"></path>
                </svg>

                <span>Imagen no disponible</span>
            </div>

        <?php endif; ?>

    </div>

    <!-- INFORMACIÓN -->
    <div class="property-content">

        <p class="property-location-label">Dirección</p>

        <h3 class="property-address">
            <?= htmlspecialchars($vivienda['direccion'], ENT_QUOTES, 'UTF-8') ?>
        </h3>

        <p class="property-description-label">Descripción</p>

        <p class="property-description">
            <?= htmlspecialchars($vivienda['descripcio'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <!-- PRECIO -->
        <div class="property-price">
            <span class="price-label">Precio de venta</span>

            <span class="price-value">
                <?= $vivienda['preu'] !== null
                    ? number_format((float) $vivienda['preu'], 0, ',', '.') . ' €'
                    : 'Precio no disponible' ?>
            </span>
        </div>

        <!-- PROPIETARIO -->
        <div class="property-owner">
            <span class="owner-label">DNI propietario</span>

            <span class="owner-value">
                <?= htmlspecialchars($vivienda['dni_propietari'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <!-- ACCIONES -->
        <?php if ($potGestionar): ?>

            <div class="property-actions">

                <!-- EDITAR -->
                <form method="GET" action="<?= BASE_PATH ?>viviendas.php">
                    <input
                        type="hidden"
                        name="editar"
                        value="<?= (int) $vivienda['id'] ?>">

                    <button type="submit" class="edit-button">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                        </svg>
                        Editar
                    </button>
                </form>

                <!-- ELIMINAR -->
                <form
                    method="POST"
                    action="<?= BASE_PATH ?>viviendas.php"
                    onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta vivienda?');">

                    <input type="hidden" name="accion" value="eliminar">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $vivienda['id'] ?>">

                    <button type="submit" class="delete-button">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 6h18"></path>
                            <path d="M8 6V4h8v2"></path>
                            <path d="m19 6-1 14H6L5 6"></path>
                            <path d="M10 11v5"></path>
                            <path d="M14 11v5"></path>
                        </svg>
                        Eliminar
                    </button>
                </form>

            </div>

        <?php endif; ?>

    </div>

</article>
