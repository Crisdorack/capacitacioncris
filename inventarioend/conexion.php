<?php
$conexion = mysqli_connect("localhost", "root", "", "inventario");

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}
?>
