<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../php/login.php");
    exit();
}
include("conexiones.php");
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['id'])) {
    header("Location: crud.php");
    exit();
}
$id = $_POST['id'];

if (!is_numeric($id) || $id <= 0) {
    header("Location: crud.php");
    exit();
}

$id = (int) $id;
$sql = "DELETE FROM aplicaciones WHERE id_app = ?";
$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: crud.php");
    exit();
} 
else {
    echo "Error al borrar la aplicacion";
}
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>