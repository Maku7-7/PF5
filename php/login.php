<?php
session_start();
if (isset($_SESSION["rol"])) {
    if ($_SESSION["rol"] == "admin") {
        header("Location: admin.php");
    } 
    else {
        header("Location: encuesta.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<header>
    <h1>Encuesta de dispositivos móviles</h1>
</header>

<main>
    <section class="login">
        <h2>Iniciar sesión</h2>
        <p>Ingresa tus datos para continuar</p>

        <?php if (isset($_GET["error"])) { ?>
            <p class="error">Usuario o contraseña incorrectos</p>
        <?php } ?>

        <form action="validarLogin.php" method="POST">
            <?php if (isset($_GET["registro"])) { ?>
            <p>¡Cuenta creada correctamente! Ya puedes iniciar sesión.</p>
            <?php } ?>
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>
            <button type="submit">Ingresar</button>
        </form>
        <p>¿No tienes cuenta? <a href="../registros/registro.php">Regístrate aquí</a></p>
    </section>
</main>

<footer>
    <p>Diciembre de 2026 | CBTis 217 | Proyecto Final Programación 5° Semestre</p>
</footer>

</body>
</html>
