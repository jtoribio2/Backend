<?php

/**
 * Vista principal del catàleg d'habitatges HABITATE.
 *
 * Variables rebudes des del controlador:
 * @var array $viviendas
 * @var int $totalHabitatges
 * @var int $paginaActual
 * @var int $totalPagines
 * @var int $habitatgesPerPagina
 * @var bool $potCrear
 */
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Todas las viviendas | HABITATE</title>

    <meta
        name="description"
        content="Consulta todas las viviendas de HABITATE y encuentra tu próximo hogar.">

    <link rel="stylesheet" href="./css/output.css">
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/viviendas.css">
</head>

<body class="min-h-screen bg-[#F8F7F4] text-[#252525]">

    <!-- ENLLAÇ PER SALTAR AL CONTINGUT -->
    <a href="#main" class="skip-link">
        Saltar al contenido principal
    </a>

    <div class="flex min-h-screen flex-col">

        <!-- CABECERA -->
        <?php require __DIR__ . '/viviendas/components/header.php'; ?>

        <!-- CONTENIDO PRINCIPAL -->
        <main id="main" class="page-container flex-1" tabindex="-1">

            <!-- TÍTULO -->
            <section class="page-heading" aria-labelledby="page-title">

                <p class="eyebrow">
                    HABITATE · INMOBILIARIA
                </p>

                <h1 id="page-title" class="page-title">
                    TODAS LAS VIVIENDAS
                </h1>

                <div class="title-decoration" aria-hidden="true"></div>

                <p class="page-description">
                    Descubre nuestra selección de viviendas y encuentra tu próximo hogar.
                </p>

                <?php require __DIR__ . '/viviendas/components/add-property.php'; ?>

            </section>

            <!-- BUSCADOR Y CONTADOR -->
            <?php require __DIR__ . '/viviendas/components/search.php'; ?>

            <!-- SELECTOR DE RESULTADOS POR PÁGINA -->
            <?php
            $mostrarSelector = true;
            $mostrarNavegacio = false;

            require __DIR__ . '/viviendas/components/pagination.php';
            ?>

            <!-- CATÁLOGO -->
            <section aria-labelledby="catalog-title">

                <div class="catalog-heading">

                    <h2 id="catalog-title" class="catalog-title">
                        Catálogo de viviendas
                    </h2>

                    <span class="catalog-label" aria-hidden="true">
                        HABITATE
                    </span>

                </div>

                <!-- LISTADO DE VIVIENDAS -->
                <?php require __DIR__ . '/viviendas/components/property-list.php'; ?>

                <!-- MENSAJE SIN RESULTADOS -->
                <?php require __DIR__ . '/viviendas/components/no-results.php'; ?>

                <!-- NAVEGACIÓN DE PÁGINAS -->
                <?php
                $mostrarSelector = false;
                $mostrarNavegacio = true;

                require __DIR__ . '/viviendas/components/pagination.php';
                ?>

            </section>

        </main>

        <!-- FOOTER -->
        <?php require __DIR__ . '/viviendas/components/footer.php'; ?>

    </div>

    <!-- JAVASCRIPT DEL MENÚ -->
    <script src="./js/viviendas/menu-dropdown.js" defer></script>

    <!-- BUSCADOR DINÁMICO -->
    <script src="./js/viviendas/search.js" defer></script>
    <script src="<?= BASE_PATH ?>js/viviendas/property-card.js" defer></script>

</body>

</html>