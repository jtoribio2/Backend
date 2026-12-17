
<?php
/**
 * Vista del detalle de una vivienda de HABITATE.
 *
 * Variables recibidas desde ViviendaDetalleController:
 * @var array $vivienda
 * @var bool $esAdmin
 * @var bool $esPropietario
 * @var bool $potGestionar
 * @var array|null $usuariAutenticat
 * @var array $fotografiasVivienda
 */

require_once __DIR__ . '/../config/app.php';

// Escapamos los datos para mostrarlos de forma segura.
$direccion = htmlspecialchars(
    $vivienda['direccion'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$descripcion = htmlspecialchars(
    $vivienda['descripcio'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$dniPropietario = htmlspecialchars(
    $vivienda['dni_propietari'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$precio = $vivienda['preu'] !== null
    ? number_format((float) $vivienda['preu'], 0, ',', '.') . ' €'
    : 'Precio no disponible';

$referencia = str_pad(
    (string) $vivienda['id'],
    3,
    '0',
    STR_PAD_LEFT
);

// Evitamos errores si no hay fotografías.
$fotografiasVivienda = $fotografiasVivienda ?? [];

// Preparamos las rutas de las fotografías.
$rutasFotografias = [];

foreach ($fotografiasVivienda as $fotografia) {
    if (!empty($fotografia['ruta'])) {
        $rutasFotografias[] = BASE_PATH . ltrim(
            $fotografia['ruta'],
            '/'
        );
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $direccion ?> | HABITATE</title>

    <meta
        name="description"
        content="Consulta todos los detalles de esta vivienda en HABITATE.">

    <link rel="stylesheet" href="<?= BASE_PATH ?>css/output.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>css/viviendas.css">

    <!-- ESTILOS DE LA NAVEGACIÓN Y GALERÍA -->
    <style>
        .property-detail-navigation {
            margin-bottom: 35px;
        }

        .back-to-catalog {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            min-height: 46px;
            padding: 10px 18px;
            border: 1px solid #D8D6CF;
            border-radius: 8px;
            background-color: #FFFFFF;
            color: #203B3B;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition:
                background-color 0.2s ease,
                border-color 0.2s ease,
                color 0.2s ease,
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .back-to-catalog svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform 0.2s ease;
        }

        .back-to-catalog:hover {
            background-color: #203B3B;
            border-color: #203B3B;
            color: #FFFFFF;
            transform: translateX(-3px);
            box-shadow: 0 4px 12px rgba(32, 59, 59, 0.12);
        }

        .back-to-catalog:hover svg {
            transform: translateX(-3px);
        }

        .back-to-catalog:focus-visible {
            outline: 3px solid #C49A55;
            outline-offset: 4px;
        }

        /* GALERÍA DE FOTOGRAFÍAS */

        .property-detail-gallery {
            width: 100%;
            background: #EAE7DF;
        }

        .property-detail-main-image {
            width: 100%;
            height: 440px;
            overflow: hidden;
        }

        .property-detail-main-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .property-detail-thumbnails {
            display: flex;
            gap: 12px;
            padding: 16px;
            overflow-x: auto;
            background: #FFFFFF;
        }

        .property-detail-thumbnail {
            flex: 0 0 100px;
            height: 75px;
            padding: 0;
            overflow: hidden;
            border: 2px solid transparent;
            border-radius: 8px;
            background: transparent;
            cursor: pointer;
        }

        .property-detail-thumbnail img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .property-detail-thumbnail.active {
            border-color: #203B3B;
        }

        .property-detail-thumbnail:hover {
            border-color: #C49A55;
        }

        .property-detail-thumbnail:focus-visible {
            outline: 3px solid #C49A55;
            outline-offset: 3px;
        }

        .property-detail-placeholder {
            display: flex;
            min-height: 288px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            padding: 32px;
            background: #EAE7DF;
        }

        @media (max-width: 600px) {
            .property-detail-navigation {
                margin-bottom: 25px;
            }

            .back-to-catalog {
                font-size: 13px;
                padding: 9px 14px;
            }

            .property-detail-main-image {
                height: 280px;
            }

            .property-detail-thumbnail {
                flex-basis: 80px;
                height: 65px;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-[#F8F7F4] text-[#252525]">

    <a href="#main" class="skip-link">
        Saltar al contenido principal
    </a>

    <div class="flex min-h-screen flex-col">

        <!-- CABECERA -->
        <?php require __DIR__ . '/viviendas/components/header.php'; ?>

        <!-- CONTENIDO PRINCIPAL -->
        <main
            id="main"
            class="page-container flex-1"
            tabindex="-1">

            <!-- NAVEGACIÓN -->
            <nav
                aria-label="Navegación de la vivienda"
                class="property-detail-navigation">

                <a
                    href="<?= BASE_PATH ?>viviendas.php"
                    class="back-to-catalog">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="m12 19-7-7 7-7"></path>
                    </svg>

                    <span>Volver al catálogo</span>

                </a>

            </nav>

            <!-- CABECERA DEL DETALLE -->
            <section
                class="page-heading"
                aria-labelledby="property-title">

                <p class="eyebrow">
                    HABITATE · INMOBILIARIA
                </p>

                <h1 id="property-title" class="page-title">
                    DETALLE DE LA VIVIENDA
                </h1>

                <div
                    class="title-decoration"
                    aria-hidden="true">
                </div>

                <p class="page-description">
                    Consulta toda la información de esta propiedad.
                </p>

            </section>

            <!-- DETALLE DE LA PROPIEDAD -->
            <article
                class="mx-auto mt-10 w-full max-w-4xl overflow-hidden rounded-xl border border-[#D8D2C6] bg-white shadow-sm">

                <!-- GALERÍA DE FOTOGRAFÍAS -->
                <?php if (!empty($rutasFotografias)): ?>

                    <section
                        class="property-detail-gallery"
                        aria-label="Fotografías de la vivienda">

                        <!-- IMAGEN PRINCIPAL -->
                        <div class="property-detail-main-image">

                            <img
                                id="imagen-principal"
                                src="<?= htmlspecialchars(
                                    $rutasFotografias[0],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                alt="Fotografía principal de <?= $direccion ?>"
                                loading="eager">

                        </div>

                        <!-- MINIATURAS -->
                        <?php if (count($rutasFotografias) > 1): ?>

                            <div class="property-detail-thumbnails">

                                <?php foreach ($rutasFotografias as $indice => $rutaFoto): ?>

                                    <button
                                        type="button"
                                        class="property-detail-thumbnail <?= $indice === 0 ? 'active' : '' ?>"
                                        data-image="<?= htmlspecialchars(
                                            $rutaFoto,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        aria-label="Mostrar fotografía <?= $indice + 1 ?>"
                                        aria-pressed="<?= $indice === 0 ? 'true' : 'false' ?>">

                                        <img
                                            src="<?= htmlspecialchars(
                                                $rutaFoto,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            alt="Fotografía <?= $indice + 1 ?> de la vivienda"
                                            loading="lazy">

                                    </button>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                    </section>

                <?php else: ?>

                    <!-- IMAGEN PLACEHOLDER SI NO HAY FOTOGRAFÍAS -->
                    <div
                        class="property-detail-placeholder"
                        role="img"
                        aria-label="Imagen de la vivienda no disponible">

                        <svg
                            viewBox="0 0 64 64"
                            class="h-20 w-20 fill-none stroke-[#203B3B]"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">

                            <path d="M8 29 L32 9 L56 29"></path>
                            <path d="M14 26 V55 H50 V26"></path>
                            <path d="M26 55 V38 H38 V55"></path>
                            <path d="M22 29 H25"></path>
                            <path d="M39 29 H42"></path>

                        </svg>

                        <p class="text-sm text-[#555]">
                            Imagen no disponible
                        </p>

                    </div>

                <?php endif; ?>

                <!-- INFORMACIÓN -->
                <div class="space-y-8 p-6 sm:p-10">

                    <!-- REFERENCIA Y ESTADO -->
                    <div class="flex flex-wrap items-center justify-between gap-4">

                        <span class="text-sm font-semibold tracking-wider text-[#777]">
                            REF. #<?= htmlspecialchars($referencia, ENT_QUOTES, 'UTF-8') ?>
                        </span>

                        <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-medium text-green-800">
                            Disponible
                        </span>

                    </div>

                    <!-- DIRECCIÓN -->
                    <section aria-labelledby="direccion-title">

                        <p class="mb-2 text-sm uppercase tracking-wider text-[#777]">
                            Dirección
                        </p>

                        <h2
                            id="direccion-title"
                            class="text-2xl font-bold text-[#203B3B] sm:text-3xl">

                            <?= $direccion ?>

                        </h2>

                    </section>

                    <hr class="border-[#E5E0D7]">

                    <!-- DESCRIPCIÓN -->
                    <section aria-labelledby="descripcion-title">

                        <h2
                            id="descripcion-title"
                            class="mb-3 text-lg font-semibold text-[#203B3B]">

                            Descripción

                        </h2>

                        <p class="leading-7 text-[#555]">
                            <?= nl2br($descripcion) ?>
                        </p>

                    </section>

                    <hr class="border-[#E5E0D7]">

                    <!-- PRECIO -->
                    <section
                        aria-labelledby="precio-title"
                        class="rounded-lg bg-[#203B3B] p-6 text-white">

                        <p
                            id="precio-title"
                            class="mb-2 text-sm uppercase tracking-wider text-[#D8D2C6]">

                            Precio de venta

                        </p>

                        <p class="text-3xl font-bold sm:text-4xl">
                            <?= htmlspecialchars($precio, ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    </section>

                    <hr class="border-[#E5E0D7]">

                    <!-- PROPIETARIO -->
                    <section aria-labelledby="propietario-title">

                        <h2
                            id="propietario-title"
                            class="mb-3 text-lg font-semibold text-[#203B3B]">

                            Información del propietario

                        </h2>

                        <div class="flex flex-col gap-2">

                            <span class="text-sm text-[#777]">
                                DNI del propietario
                            </span>

                            <span class="font-medium">
                                <?= $dniPropietario ?>
                            </span>

                        </div>

                    </section>

                    <!-- ACCIONES -->
                    <?php if ($potGestionar): ?>

                        <hr class="border-[#E5E0D7]">

                        <section
                            aria-label="Acciones de gestión"
                            class="property-actions">

                            <!-- EDITAR -->
                            <form
                                method="GET"
                                action="<?= BASE_PATH ?>viviendas.php">

                                <input
                                    type="hidden"
                                    name="editar"
                                    value="<?= (int) $vivienda['id'] ?>">

                                <button
                                    type="submit"
                                    class="edit-button">

                                    Editar vivienda

                                </button>

                            </form>

                            <!-- ELIMINAR -->
                            <form
                                method="POST"
                                action="<?= BASE_PATH ?>viviendas.php"
                                onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta vivienda?');">

                                <input
                                    type="hidden"
                                    name="accion"
                                    value="eliminar">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $vivienda['id'] ?>">

                                <button
                                    type="submit"
                                    class="delete-button">

                                    Eliminar vivienda

                                </button>

                            </form>

                        </section>

                    <?php endif; ?>

                </div>

            </article>

        </main>

        <!-- FOOTER -->
        <?php require __DIR__ . '/viviendas/components/footer.php'; ?>

    </div>

    <!-- JAVASCRIPT -->
    <script src="<?= BASE_PATH ?>js/viviendas/menu-dropdown.js" defer></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const imagenPrincipal = document.getElementById('imagen-principal');

            const miniaturas = document.querySelectorAll(
                '.property-detail-thumbnail'
            );

            if (!imagenPrincipal || miniaturas.length === 0) {
                return;
            }

            miniaturas.forEach(function (miniatura) {

                miniatura.addEventListener('click', function () {

                    const nuevaImagen = miniatura.dataset.image;

                    if (!nuevaImagen) {
                        return;
                    }

                    imagenPrincipal.src = nuevaImagen;

                    miniaturas.forEach(function (elemento) {
                        elemento.classList.remove('active');
                        elemento.setAttribute('aria-pressed', 'false');
                    });

                    miniatura.classList.add('active');
                    miniatura.setAttribute('aria-pressed', 'true');

                });

            });

        });
    </script>

</body>

</html>
