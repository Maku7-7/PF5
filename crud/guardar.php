<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$categoria = $_POST['categoria'];
$desarrollador = $_POST['desarrollador'];
$sql = "INSERT INTO aplicaciones (nombre, categoria, desarrollador) VALUES ('$nombre', '$categoria', '$desarrollador')";
$res = mysqli_query($conn, $sql);

if($res){
    header("Location: crud.php");
}
else{
    echo "No se pudo guardar";
}
?>
