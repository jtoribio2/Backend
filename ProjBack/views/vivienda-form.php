
<?php
/**
 * Vista independent per crear o editar habitatges.
 */
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= !empty($datosVivienda['id'])
            ? 'Modificar vivienda'
            : 'Añadir vivienda' ?>
    </title>

    <link rel="stylesheet" href="./css/output.css">
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/viviendas.css">
</head>

<body>

    <?php require __DIR__ . '/viviendas/components/header.php'; ?>

    <main class="container">

        <?php require __DIR__ . '/viviendas/components/property-form.php'; ?>

    </main>

    <?php require __DIR__ . '/viviendas/components/footer.php'; ?>

</body>

</html>
