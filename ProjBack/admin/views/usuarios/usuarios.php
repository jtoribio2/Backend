<?php

/**
 * Vista principal de administración de usuarios HABITATE.
 *
 * Variables recibidas desde UsuariosController.php.
 */

// Valores iniciales para el análisis estático de Intelephense.
// El controlador debe proporcionar los valores reales antes de cargar esta vista.
$totalUsuaris = $totalUsuaris ?? 0;
$paginaActual = $paginaActual ?? 1;
$totalPagines = $totalPagines ?? 1;
$usuaris = $usuaris ?? [];
$csrfToken = $csrfToken ?? '';
$usuariAutenticat = $usuariAutenticat ?? [];
$missatgeAdmin = $missatgeAdmin ?? null;

// Función para escapar texto.
function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrar usuarios | HABITATE</title>

    <link rel="stylesheet" href="<?= BASE_PATH ?>css/output.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>css/admin-usuarios.css">
</head>

<body class="min-h-screen bg-[#F8F7F4] text-[#252525]">

    <div class="flex min-h-screen flex-col">

        <!-- CABECERA -->
        <?php require __DIR__ . '/../../../views/viviendas/components/header.php'; ?>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="mx-auto w-full max-w-[1500px] flex-1 px-5 py-10 md:px-10">

            <!-- CABECERA DE LA PÁGINA -->
            <section class="mb-10 text-center">

                <p class="mb-3 text-xs font-bold uppercase tracking-[0.3em] text-[#805400]">
                    HABITATE · ADMINISTRACIÓN
                </p>

                <h1 class="text-3xl font-extrabold italic text-[#203B3B] md:text-5xl">
                    ADMINISTRAR USUARIOS
                </h1>

                <div class="mx-auto mt-5 h-1 w-20 bg-[#D8B56A]"></div>

                <p class="mt-4 text-sm text-[#595959]">
                    Gestiona los usuarios registrados en HABITATE.
                </p>

            </section>

            <!-- MENSAJES DEL CONTROLADOR -->
            <?php if ($missatgeAdmin !== null): ?>

                <div
                    role="alert"
                    class="mb-6 rounded-lg border px-5 py-4 text-sm font-semibold
                    <?= $missatgeAdmin['tipus'] === 'success'
                        ? 'border-green-300 bg-green-50 text-green-800'
                        : 'border-red-300 bg-red-50 text-red-800' ?>">

                    <?= escapar($missatgeAdmin['missatge']) ?>

                </div>

            <?php endif; ?>

            <!-- RESUMEN -->
            <section class="mb-8 flex flex-wrap items-center justify-between gap-5 rounded-xl border border-[#D8D6CF] bg-white p-6 shadow-sm">

                <div>

                    <p class="text-sm font-semibold text-[#595959]">
                        Total de usuarios registrados
                    </p>

                    <p class="mt-1 text-3xl font-extrabold text-[#203B3B]">
                        <?= (int) $totalUsuaris ?>
                    </p>

                </div>

                <div class="rounded-lg bg-[#203B3B] px-5 py-3 text-sm font-semibold text-white">
                    Página <?= (int) $paginaActual ?> de <?= (int) $totalPagines ?>
                </div>

            </section>

            <!-- TABLA DE USUARIOS -->
            <?php require __DIR__ . '/../components/tabla-usuarios.php'; ?>

            <!-- PAGINACIÓN -->
            <?php if ($totalPagines > 1): ?>

                <nav
                    class="mt-8 flex flex-wrap items-center justify-center gap-3"
                    aria-label="Paginación de usuarios">

                    <?php if ($paginaActual > 1): ?>

                        <a
                            href="<?= BASE_PATH ?>admin/usuarios.php?pagina=<?= $paginaActual - 1 ?>"
                            class="rounded-md border border-[#203B3B] bg-[#203B3B] px-5 py-3 text-sm font-semibold text-white transition-colors hover:border-[#805400] hover:bg-[#315858] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#805400]">

                            Anterior

                        </a>

                    <?php endif; ?>

                    <div class="flex flex-wrap items-center justify-center gap-2">

                        <?php for ($i = 1; $i <= $totalPagines; $i++): ?>

                            <a
                                href="<?= BASE_PATH ?>admin/usuarios.php?pagina=<?= $i ?>"
                                <?= $i === $paginaActual ? 'aria-current="page"' : '' ?>
                                class="<?= $i === $paginaActual
                                            ? 'border-[#203B3B] bg-[#203B3B] text-white'
                                            : 'border-[#D8D6CF] bg-white text-[#203B3B] hover:border-[#805400] hover:bg-[#F8F7F4]' ?> flex h-10 min-w-10 items-center justify-center rounded-md border px-3 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#805400]">

                                <?= $i ?>

                            </a>

                        <?php endfor; ?>

                    </div>

                    <?php if ($paginaActual < $totalPagines): ?>

                        <a
                            href="<?= BASE_PATH ?>admin/usuarios.php?pagina=<?= $paginaActual + 1 ?>"
                            class="rounded-md border border-[#203B3B] bg-[#203B3B] px-5 py-3 text-sm font-semibold text-white transition-colors hover:border-[#805400] hover:bg-[#315858] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#805400]">

                            Siguiente

                        </a>

                    <?php endif; ?>

                </nav>

            <?php endif; ?>

        </main>

        <!-- FOOTER -->
        <?php require __DIR__ . '/../../../views/viviendas/components/footer.php'; ?>

    </div>

</body>

</html>