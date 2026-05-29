<?php include("conexion.php"); ?>

<?php
$total = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM productos"))[0];
$stock = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM productos WHERE cantidad > 0"))[0];
$agotados = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM productos WHERE cantidad = 0"))[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <h2>Dashboard</h2>
    
    <div class="row text-center">

        <div class="col-md-4">
        <div class="card shadow">
        <div class="card-body">
        <h5>Total Productos</h5>
        <p class="fs-3"><?php echo $total; ?></p>
        </div>
        </div>
        </div>

        <div class="col-md-4">
        <div class="card shadow">
        <div class="card-body">
        <h5>En Stock</h5>
        <p class="fs-3"><?php echo $stock; ?></p>
        </div>
        </div>
        </div>

        <div class="col-md-4">
        <div class="card shadow">
        <div class="card-body">
        <h5>Agotado</h5>
        <p class="fs-3"><?php echo $agotados; ?></p>
        </div>
        </div>
        </div>

</div>

<a href="form.html" class="btn btn-primary mt-4">Agregar Producto</a>
<a href="lista.php" class="btn btn-success mt-4">Ver lista</a>

</div>
</body>
</html>
