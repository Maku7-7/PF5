<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "bd";

try {
    $conexion = new PDO("mysql:host=$servidor; dbname=$bd; charset=utf8", $usuario, $clave);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch (PDOException $e) {
    die("Error de conexion: " . $e->getMessage());
}
mysqli_set_charset($e, "utf8mb4");
?>
