<?php
session_start();

if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] == 'admin') {
        header("Location: ../php/admin.php");
        exit();
    } 
    else {
        header("Location: ../php/encuesta.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Encuesta Uso Móvil</title>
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
        <li><a href="../php/encuesta.php" data-role="all">Responder Encuesta</a></li>
        <li><a href="../php/login.php" data-role="invitado">Iniciar Sesión</a></li>
        <li><a href="registro.php" data-role="invitado">Registrarse</a></li>
        <li><a href="../php/admin.php" data-role="admin">Dashboard</a></li>
        <li><a href="../crud/crud.php" data-role="admin">Gestionar Apps</a></li>
        <li><a href="../php/cerrar.php" data-role="admin" class="btn-salir">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="contenedor">
    <section class="intro-seccion">
      <h1 id="titulo-registro">Crear Cuenta</h1>
      <hr class="linea-vino">
      <p>Registra tus datos para participar en la encuesta sobre el uso de dispositivos móviles.</p>
    </section>

    <section class="card card-login" aria-labelledby="titulo-registro">
      <div id="caja-alerta" class="alert oculto" role="alert"></div>

      <?php if (isset($_GET["error"])) { ?>
        <div class="alert alert-error" role="alert">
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
        </div>
      <?php } ?>

      <form id="form-registro" action="registrar.php" method="POST" novalidate>
        <fieldset>
          <legend class="solo-lectores">Datos de registro</legend>

          <div class="grupo-campo">
            <label for="usuario">Nombre de usuario:</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" required>
          </div>

          <div class="grupo-campo">
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" minlength="6" required>
          </div>

          <div class="grupo-campo">
            <label for="confirmar">Confirmar contraseña:</label>
            <input type="password" id="confirmar" name="confirmar" minlength="6" required>
          </div>

          <button type="submit" class="btn btn-primario btn-ancho">Registrarse</button>
        </fieldset>
      </form>

      <footer class="card-footer">
        <p>¿Ya tienes cuenta? <a href="../php/login.php">Iniciar sesión</a></p>
      </footer>
    </section>
  </main>

  <footer class="pie-pagina">
    <p>Diciembre de 2026 | CBTis 217 | Proyecto Final Programación 5° Semestre</p>
  </footer>

  <script src="../js/navbar.js"></script>
</body>
</html>