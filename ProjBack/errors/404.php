
<?php

require_once __DIR__ . '/../config/app.php';

http_response_code(404);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Página no encontrada | HABITATE</title>

    <link rel="stylesheet" href="<?= BASE_PATH ?>css/output.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>css/global.css">
</head>

<body class="flex min-h-screen items-center justify-center bg-[#F8F7F4] px-5 text-[#252525]">

    <main class="w-full max-w-lg rounded-xl border border-[#D8D6CF] bg-white p-10 text-center shadow-lg">

        <p class="mb-4 text-xs font-bold uppercase tracking-[0.3em] text-[#805400]">
            HABITATE · NAVEGACIÓN
        </p>

        <h1 class="text-7xl font-extrabold text-[#203B3B]">
            404
        </h1>

        <div class="mx-auto my-6 h-1 w-20 bg-[#D8B56A]"></div>

        <h2 class="mb-4 text-2xl font-bold text-[#203B3B]">
            Página no encontrada
        </h2>

        <p class="mb-8 text-sm leading-6 text-[#595959]">
            Lo sentimos, la página que buscas no existe o ha sido movida.
        </p>

        <a
            href="<?= BASE_PATH ?>viviendas.php"
            class="inline-block rounded-lg bg-[#203B3B] px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-[#315858]">

            Volver al inicio

        </a>

    </main>

</body>
</html>
