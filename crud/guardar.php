<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../php/login.php");
    exit();
}

include("conexiones.php");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: crud.php");
    exit();
}

$nombre = trim($_POST['nombre'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$desarrollador = trim($_POST['desarrollador'] ?? '');

if (empty($nombre) || empty($categoria)) {
    die("Faltan datos obligatorios");
}

if ($categoria != "Productiva" && $categoria != "No productiva") {
    die("Categoria no valida");
}

$sql = "INSERT INTO aplicaciones (nombre, categoria, desarrollador) VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "sss", $nombre, $categoria, $desarrollador);

if (mysqli_stmt_execute($stmt)) {
    header("Location: crud.php");
    exit();
} 
else {
    echo "No se pudo guardar la aplicacion";
}

mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
