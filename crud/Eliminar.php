<?php
include("conexion.php");

$id = $_GET['id'];
$sql = "DELETE FROM aplicaciones WHERE id_app = $id";
$res = mysqli_query($conn, $sql);

if($res){
    header("Location: crud.php");
}
else{
    echo "Error al borrar";
}
?>
