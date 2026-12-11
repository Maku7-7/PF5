<?php
$conexion = mysqli_connect("localhost", "root", "", "bd");
if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}
mysqli_set_charset($conexion, "utf8mb4");
?>