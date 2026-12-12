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
    <title>Iniciar Sesión | Encuesta Uso Móvil</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

  <header class="encabezado-principal">
    <div class="contenedor-logo">
      <img src="../img/logocbt.jpg" alt="Logo CBTis 217" class="logo">
    </div>

    <button id="btn-menu" class="boton-menu" aria-label="Abrir menú" aria-expanded="false">
      ☰
    </button>

    <nav id="menu-principal" class="menu-principal" data-rol="invitado">
      <ul>
        <li><a href="encuesta.php" data-role="all">Responder Encuesta</a></li>
        <li><a href="login.php" data-role="invitado">Iniciar Sesión</a></li>
        <li><a href="../registros/registro.php" data-role="invitado">Registrarse</a></li>
        <li><a href="admin.php" data-role="admin">Dashboard</a></li>
        <li><a href="../crud/crud.php" data-role="admin">Gestionar Apps</a></li>
        <li><a href="cerrar.php" data-role="admin" class="btn-salir">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="contenedor">
    <section class="intro-seccion">
      <h1 id="titulo-login">Iniciar Sesión</h1>
      <hr class="linea-vino">
      <p>Ingresa tus datos para continuar al sistema de encuesta de dispositivos móviles.</p>
    </section>

    <section class="card card-login" aria-labelledby="titulo-login">
      <div id="caja-alerta" class="alert oculto" role="alert"></div>

      <?php if (isset($_GET["error"])) { ?>
        <div class="alert alert-error" role="alert">Usuario o contraseña incorrectos</div>
      <?php } ?>

      <?php if (isset($_GET["registro"])) { ?>
        <div class="alert alert-exito" role="alert">¡Cuenta creada correctamente! Ya puedes iniciar sesión.</div>
      <?php } ?>

      <form id="form-login" action="validarLogin.php" method="POST" novalidate>
        <fieldset>
          <legend class="solo-lectores">Credenciales de usuario</legend>

          <div class="grupo-campo">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>
          </div>

          <div class="grupo-campo">
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>
          </div>

          <button type="submit" class="btn btn-primario btn-ancho">Ingresar</button>
        </fieldset>
      </form>

      <footer class="card-footer">
        <p>¿No tienes cuenta? <a href="../registros/registro.php">Regístrate aquí</a></p>
      </footer>
    </section>
  </main>

  <footer class="pie-pagina">
    <p>Diciembre de 2026 | CBTis 217 | Proyecto Final Programación 5° Semestre</p>
  </footer>

  <script src="../js/navbar.js"></script>
  <script src="../js/validaciones.js"></script>
</body>
</html>