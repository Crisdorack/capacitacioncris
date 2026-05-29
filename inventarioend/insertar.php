<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];

$sql = "INSERT INTO productos(nombre, precio, cantidad)
VALUES('$nombre','$precio','$cantidad')";

if(mysqli_query($conexion, $sql)){
    header("Location: lista.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>
