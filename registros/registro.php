<?php
session_start();
if (isset($_SESSION["rol"])) {
    header("Location: encuesta.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuario</title>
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
                else if ($_GET["error"] == "contr") {
                    echo "Las contraseñas no coinciden";
                } 
                else if ($_GET["error"] == "vacio") {
                    echo "Completa todos los campos";
                } 
                else if ($_GET["error"] == "corta") {
                    echo "La contraseña debe tener al menos 6 caracteres";
                }
                ?>
            </p>
        <?php } ?>
        <form action="registrar.php" method="POST">
            <label for="usuario">Nombre de usuario:</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" required>
            <label for="contr">Contraseña:</label>
            <input type="password" id="contr" name="contr" minlength="6" required>
            <label for="confirmar">Confirmar contraseña:</label>
            <input type="password" id="confirmar" name="confirmar" minlength="6" required>
            <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
    </section>
</main>

<footer>
    <p>Proyecto final de programación</p>
</footer>

</body>
</html>
