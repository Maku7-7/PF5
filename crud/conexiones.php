<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "CRUD";
$conn = mysqli_connect($servidor, $usuario, $clave, $bd);

if(!$conn){
    die("Error de conexion");
}
mysqli_set_charset($conn, "utf8mb4");
?>