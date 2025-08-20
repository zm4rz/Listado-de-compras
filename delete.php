<?php
include("connection.php");

$con = connection();

$id = $_GET['ID'];

$sql = "DELETE FROM listado_de_compras WHERE ID = '$id'";
$elim = mysqli_query($con, $sql);

if ($elim) {
    header("Location: index.php");
    exit(); 
} else {
    echo "Error al eliminar el producto: " . mysqli_error($con);
}
?>