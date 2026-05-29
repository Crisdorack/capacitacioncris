<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hola PHP</title>
</head>
<body>

<h2>Información del Sistema</h2>

<?php
// Variables
$nombre = "Sistema de Inventario";
$version_sistema = "1.0";
$fecha = date("d/m/Y");

// Mostrar datos
echo "<p><strong>Nombre:</strong> $nombre</p>";
echo "<p><strong>Versión:</strong> $version_sistema</p>";
echo "<p><strong>Fecha:</strong> $fecha</p>";
?>

</body>
</html>