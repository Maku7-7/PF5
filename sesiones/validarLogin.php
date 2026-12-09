<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $contrasena = $_POST["contrasena"];
    $sql = $conexion->prepare("SELECT * FROM usuario WHERE usuario = ?");
    $sql->execute([$usuario]);
    $datos = $sql->fetch(PDO::FETCH_ASSOC);

    if ($datos && password_verify($contrasena, $datos["contra"])) {
        session_regenerate_id(true);
        $_SESSION["id"] = $datos["id"];
        $_SESSION["usuario"] = $datos["usuario"];
        $_SESSION["rol"] = $datos["rol"];
        if ($datos["rol"] == "admin") {
            header("Location: admin.php");
        } 
        else {
            header("Location: encuesta.php");
        }
        exit();
    } 
    else {
        header("Location: login.php?error=1");
        exit();
    }
} 
else {
    header("Location: login.php");
    exit();
}
?>
