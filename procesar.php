<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Procesar</title>
</head>
<body>

<h2>Resultado</h2>

<?php
$nombre = $_POST['nombre'];
$categoria = $_POST['categoria'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];
$descripcion = $_POST['descripcion'];

if ($nombre == "" || $categoria == "" || $precio == "" || $cantidad == "" || $descripcion == "") {
    echo "<p style='color:red;'>Error: rellenar todos los campos es obligatorio.</p>";
} else {
    echo "<p stlye='color:blue;'>¡Enviado correctamente!</p>";

    echo "<h3> Datos recibidos:</h3>";
    echo "nombre: $nombre <br>";
    echo "categoria: $categoria <br>";
    echo "cantidad: $cantidad <br>";
    echo "precio: $precio <br>";
    echo "descripcion: $descripcion <br>";
}
?>
</body>
</html>
