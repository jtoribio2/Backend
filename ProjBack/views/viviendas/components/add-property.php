
<?php
/**
 * Component: botón para añadir una vivienda.
 *
 * Variable recibida:
 * @var bool $potCrear
 */
?>

<?php if ($potCrear): ?>

    <div class="add-property-container">

        <a href="viviendas.php?crear=1" class="add-property-card">

            <div class="add-property-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M3 10.5 12 3l9 7.5"></path>
                    <path d="M5 9v12h14V9"></path>
                    <path d="M9 21v-7h6v7"></path>
                    <path d="M19 4v6"></path>
                    <path d="M16 7h6"></path>
                </svg>
            </div>

            <div class="add-property-text">
                <span class="add-property-title">
                    Añadir una vivienda
                </span>

                <span class="add-property-description">
                    Publica una nueva propiedad en HABITATE
                </span>
            </div>

            <div class="add-property-arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </div>

        </a>

    </div>

<?php endif; ?>
