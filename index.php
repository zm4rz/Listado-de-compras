<?php
include("connection.php");

$con = connection();
$sql = "SELECT * FROM listado_de_compras";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Añadir Producto</h2>
    <form action="insertar_crud.php" method="post" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="product" class="form-control" placeholder="Producto" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="quantity" class="form-control" placeholder="Cantidad" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="state" class="form-control" placeholder="Estado" required>
        </div>
        <div class="col-12">
            <input type="submit" value="Añadir Producto" class="btn btn-primary">
        </div>
    </form>

    <hr class="my-5">

    <h2 class="mb-4">Productos existentes</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>PRODUCTO</th>
                    <th>CANTIDAD</th>
                    <th>ESTADO</th>
                    <th>EDITAR</th>
                    <th>ELIMINAR</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($query)): ?>
                <tr>
                    <td><?= $row['ID'] ?></td>
                    <td><?= $row['Producto'] ?></td>
                    <td><?= $row['Cantidad'] ?></td>
                    <td><?= $row['Estado'] ?></td>
                    <td><a href="update.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-warning">Editar</a></td>
                    <td><a href="delete.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-danger">Eliminar</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle (optional, for interactivity) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>