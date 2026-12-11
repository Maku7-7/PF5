<?php
session_start();

if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] == 'admin') {
        header("Location: ../php/admin.php");
        exit();
    } 
    else {
        header("Location: ../encuesta.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<header>
    <h1>Encuesta de dispositivos móviles</h1>
</header>
<main>
    <section class="login">
        <h2>Crear cuenta</h2>
        <p>Registra tus datos para participar</p>
        <?php if (isset($_GET["error"])) { ?>
            <p class="error">
                <?php
                if ($_GET["error"] == "existe") {
                    echo "Este usuario ya existe";
                } 
                else if ($_GET["error"] == "contrasena") {
                    echo "Las contraseñas no coinciden";
                } 
                else if ($_GET["error"] == "vacio") {
                    echo "Completa todos los campos";
                } 
                else if ($_GET["error"] == "corta") {
                    echo "La contraseña debe tener al menos 6 caracteres";
                } 
                else {
                    echo "No se pudo completar el registro";
                }
                ?>
            </p>
        <?php } ?>
        <form action="registrar.php" method="POST">
            <label for="usuario">Nombre de usuario:</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" required>
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" minlength="6" required>
            <label for="confirmar">Confirmar contraseña:</label>
            <input type="password" id="confirmar" name="confirmar" minlength="6" required>
            <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="../php/login.php">Iniciar sesión</a></p>
    </section>
</main>

<footer>
    <p>Proyecto final de programación</p>
</footer>

</body>
</html>

