<?php
include("connection.php");

$con = connection();

$id = null; 
$product = $_POST['product'];
$quantity = $_POST['quantity'];
$state = $_POST['state'];

$sql = "INSERT INTO listado_de_compras VALUES ('$id', '$product', '$quantity', '$state')";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
    exit(); 
} else {
    echo "Error al insertar: " . mysqli_error($con);
}
?>