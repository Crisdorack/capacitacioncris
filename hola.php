<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hola PHP</title>
</head>
<body>
    <h2> system information </h2>

    <?php 
    $nombre = "sistema de inventario";
    $version_sistema = "1.0";
    $fecha = date("d/m/Y");
    ?>

    <p><strong>Nombre:</strong> <?= $nombre ?></p>
    <p><strong>Version:</strong> <?= $version_sistema ?></p>
    <p><strong>Fecha:</strong> <?= $fecha ?></p>
    

</body>
</html>