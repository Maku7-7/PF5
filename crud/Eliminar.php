<?php
session_start();
require_once "../php/conexion.php";

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    header("Location: index.html");
    exit();
}
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: crud.php");
    exit();
}
$id = $_GET['id'];
$sql = "DELETE FROM aplicaciones WHERE id_app = $id";
$res = mysqli_query($conn, $sql);
if($res){
    header("Location: crud.php");
    exit();
}
else{
    echo "Error al borrar";
}
?>
