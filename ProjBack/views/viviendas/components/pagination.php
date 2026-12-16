
<?php
/**
 * Component: selector i navegació de paginació.
 *
 * Variables rebudes:
 * @var int $paginaActual
 * @var int $totalPagines
 * @var int $habitatgesPerPagina
 * @var bool $mostrarSelector
 * @var bool $mostrarNavegacio
 */

$mostrarSelector = $mostrarSelector ?? true;
$mostrarNavegacio = $mostrarNavegacio ?? true;
?>

<?php if ($mostrarSelector): ?>

    <form
        method="GET"
        action="viviendas.php"
        class="pagination-size">

        <label for="per_pagina">
            Viviendas por página:
        </label>

        <select
            name="per_pagina"
            id="per_pagina"
            onchange="guardarPaginacion(this)">

            <?php foreach ([5, 10, 15, 20] as $cantidad): ?>

                <option
                    value="<?= $cantidad ?>"
                    <?= $habitatgesPerPagina === $cantidad ? 'selected' : '' ?>>

                    <?= $cantidad ?>

                </option>

            <?php endforeach; ?>

        </select>

        <noscript>
            <button type="submit" class="pagination-link">
                Aplicar
            </button>
        </noscript>

    </form>

<?php endif; ?>

<?php if ($mostrarNavegacio): ?>

    <nav
        class="pagination"
        aria-label="Navegación entre páginas de viviendas">

        <?php if ($paginaActual > 1): ?>

            <a
                href="?pagina=<?= $paginaActual - 1 ?>&per_pagina=<?= $habitatgesPerPagina ?>"
                class="pagination-link"
                rel="prev"
                aria-label="Ir a la página anterior">

                <span aria-hidden="true">←</span>
                Anterior

            </a>

        <?php else: ?>

            <span class="pagination-disabled" aria-disabled="true">
                <span aria-hidden="true">←</span>
                Anterior
            </span>

        <?php endif; ?>

        <p class="pagination-info" aria-live="polite">
            Página
            <span class="pagination-current">
                <?= $paginaActual ?>
            </span>
            de <?= $totalPagines ?>
        </p>

        <?php if ($paginaActual < $totalPagines): ?>

            <a
                href="?pagina=<?= $paginaActual + 1 ?>&per_pagina=<?= $habitatgesPerPagina ?>"
                class="pagination-link"
                rel="next"
                aria-label="Ir a la página siguiente">

                Siguiente
                <span aria-hidden="true">→</span>

            </a>

        <?php else: ?>

            <span class="pagination-disabled" aria-disabled="true">
                Siguiente
                <span aria-hidden="true">→</span>
            </span>

        <?php endif; ?>

    </nav>

<?php endif; ?>

<script src="<?= BASE_PATH ?>js/viviendas/pagination.js" defer></script>
