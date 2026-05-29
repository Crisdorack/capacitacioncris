<?php
$conexion = mysqli_connect("localhost", "root", "", "inventario");

if (!$conexion) {
    die("Error de conexion: " .mysqli_connect_error());
} 

    $nombre = $_POST['nombre'] ?? "";
    $precio = $_POST['precio'] ?? "";
    $cantidad = $_POST['cantidad'] ?? "";

if ($nombre == "" || $precio == "" || $cantidad == "") {
    echo "<p style='color:red;'>Error: rellenar todos los campos es obligatorio.</p>";
} else {

    $sql = "INSERT INTO productos (nombre, precio, cantidad)
            VALUES ('$nombre', '$precio', '$cantidad')";
    
    if (mysqli_query($conexion, $sql)) {
        header("location: lista.php");
        exit();
    } else {
        echo "Error en SQL: " . mysqli_error($conexion);
    }
}
?>