
<?php
require_once "../php/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"]);
    $contrasena = $_POST["contrasena"];
    $confirmar = $_POST["confirmar"];
    if (empty($usuario) || empty($contrasena) || empty($confirmar)) {
        header("Location: registro.php?error=vacio");
        exit();
    }
    if (strlen($contrasena) < 6) {
        header("Location: registro.php?error=corta");
        exit();
    }
    if ($contrasena != $confirmar) {
        header("Location: registro.php?error=contrasena");
        exit();
    }
    $consulta = $conexion->prepare("SELECT id FROM usuario WHERE usuario = ?");
    $consulta->execute([$usuario]);
    if ($consulta->fetch()) {
        header("Location: registro.php?error=existe");
        exit();
    }
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
    $rol = "encuestado";
    $sql = $conexion->prepare("INSERT INTO usuario (usuario, contra, rol) VALUES (?, ?, ?)");
    $sql->execute([$usuario, $hash, $rol]);
    header("Location: ../php/login.php?registro=ok");
    exit();
} else {
    header("Location: registro.php");
    exit();
}
?>
