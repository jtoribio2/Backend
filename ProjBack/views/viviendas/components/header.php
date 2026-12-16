
<?php

require_once __DIR__ . '/../../../config/app.php';

?>

<header class="flex shrink-0 items-center justify-between border-b-[3px] border-[#203B3B] pl-1 pr-1">

    <!-- LOGO -->
    <a
        href="<?= BASE_PATH ?>viviendas.php"
        class="block h-14 w-64 shrink-0"
        aria-label="HABITATE, ir a inicio">

        <img
            src="<?= BASE_PATH ?>assets/images/logo.svg"
            alt=""
            class="h-full w-full object-contain object-left px-8">

    </a>

    <!-- VALORACIÓN -->
    <button
        type="button"
        class="flex items-center gap-3 rounded-md p-2 text-4xl text-[#a16d0d] transition-colors hover:bg-[#203B3B]/10"
        aria-label="Valoración de HABITATE">

        <span aria-hidden="true">★</span>
        <span aria-hidden="true">★</span>
        <span aria-hidden="true">★</span>
        <span aria-hidden="true">★</span>

    </button>

    <!-- MENÚ DESPLEGABLE DEL COMPTE -->
    <?php require __DIR__ . '/menu-dropdown.php'; ?>

</header>

<!-- JAVASCRIPT DEL MENÚ DESPLEGABLE -->
<script
    src="<?= BASE_PATH ?>js/viviendas/menu-dropdown.js"
    defer>
</script>
