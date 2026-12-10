<?php
session_start();
require_once "../php/conexion.php";
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    header("Location: index.html");
    exit();
}
$nombre = trim($_POST['nombre']);
$categoria = trim($_POST['categoria']);
$desarrollador = trim($_POST['desarrollador']);

if(empty($nombre) || empty($categoria)){
    echo "Faltan datos obligatorios";
    exit();
}
if($categoria != "Productiva" && $categoria != "No productiva"){
    echo "Categoria no valida";
    exit();
}

$sql = "INSERT INTO aplicaciones (nombre, categoria, desarrollador) VALUES ('$nombre', '$categoria', '$desarrollador')";
$res = mysqli_query($conn, $sql);
if($res){
    header("Location: crud.php");
    exit();
}
else{
    echo "No se pudo guardar";
}
?>

