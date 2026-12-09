<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "encuestado") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <h1>Encuesta de dispositivos móviles</h1>
</header>

<main>
    <section class="login">
        <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?></h2>
        <p>Vas a realizar una encuesta.</p>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </section>
</main>
</body>
</html>
