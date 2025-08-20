<?php
include("connection.php");

$con = connection();

$id = $_GET['ID']; // El ID debe ser pasado como GET con clave 'ID'

$sql = "SELECT * FROM listado_de_compras WHERE ID='$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>

    <!-- Bootstrap CSS (opcional, recomendado) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">EDITAR PRODUCTO</h2>
    <form action="edit_crud.php" method="post" class="row g-3">
        
        <!-- Campo oculto con el ID -->
        <input type="hidden" name="ID" value="<?= $row['ID'] ?>">

        <div class="col-md-4">
            <input type="text" name="product" class="form-control" placeholder="Producto" value="<?= $row['Producto'] ?>">
        </div>
        <div class="col-md-4">
            <input type="text" name="quantity" class="form-control" placeholder="Cantidad" value="<?= $row['Cantidad'] ?>">
        </div>
        <div class="col-md-4">
            <input type="text" name="state" class="form-control" placeholder="Estado" value="<?= $row['Estado'] ?>">
        </div>
        <div class="col-12">
            <input type="submit" value="ACTUALIZAR" class="btn btn-primary">
        </div>
    </form>
</div>

</body>
</html>