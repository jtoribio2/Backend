
<?php
/**
 * Component: buscador i comptador d'habitatges.
 *
 * Variable rebuda:
 * @var int $totalHabitatges
 */
?>

<section class="toolbar" aria-label="Búsqueda de viviendas">

    <!-- BUSCADOR -->
    <div class="search-area">

        <label for="search" class="search-label">
            Buscar vivienda
        </label>

        <div class="search-box">

            <span class="search-icon" aria-hidden="true">
                ⌕
            </span>

            <input
                type="search"
                id="search"
                class="search-input"
                placeholder="Dirección, descripción o DNI..."
                autocomplete="off"
                aria-controls="property-grid"
                aria-describedby="search-help">

        </div>

        <span id="search-help" class="sr-only">
            Escribe para filtrar las viviendas por dirección, descripción o DNI del propietario.
        </span>

    </div>

    <!-- CONTADOR -->
    <div class="total-box">

        <span
            class="total-number"
            id="total-properties"
            aria-live="polite"
            aria-atomic="true">
            <?= (int) $totalHabitatges ?>
        </span>

        <div>
            <p class="total-label">Viviendas</p>
            <p class="total-subtitle">Registradas</p>
        </div>

    </div>

</section>
