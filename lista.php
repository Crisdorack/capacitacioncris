<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lista de productos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
<div class="container mt-5">
    <h2>Lista de productos</h2>

    <a href="from3.html" class="btn btn-primary mb-3">Agregar producto</a>

<?php
$conexion = mysqli_connect("localhost", "root", "", "inventario");

if (!$conexion) {
    die("Error de conexion: " .mysqli_connect_error());
} 

$resultado = mysqli_query($conexion, "SELECT * FROM productos");

if (mysqli_num_rows($resultado) >0) {
?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Cantidad</th>
        </tr>
    </thead>

    <tbody>
        <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['precio']; ?></td>
            <td><?php echo $fila['cantidad']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php
} else {
    echo "<p class='text-danger'>No hay productos registrados</p>";
}
?>
</div>
</body>
</html>