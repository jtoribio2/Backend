
<?php
/**
 * Component: llistat d'habitatges.
 *
 * Variable rebuda:
 * @var array $viviendas
 */
?>

<!-- TARJETAS DE VIVIENDAS -->
<div class="property-grid" id="property-grid">

    <?php foreach ($viviendas as $vivienda): ?>

        <?php require __DIR__ . '/property-card.php'; ?>

    <?php endforeach; ?>

</div>
