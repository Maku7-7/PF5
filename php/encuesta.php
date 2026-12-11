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
  <title>Responder Encuesta | Uso Móvil</title>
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

    <nav id="menu-principal" class="menu-principal" data-rol="encuestado">
      <ul>
        <li><a href="encuesta.php" data-role="all">Responder Encuesta</a></li>
        <li><a href="login.php" data-role="invitado">Iniciar Sesión</a></li>
        <li><a href="../registros/registro.php" data-role="invitado">Registrarse</a></li>
        <li><a href="admin.php" data-role="admin">Dashboard</a></li>
        <li><a href="../crud/crud.php" data-role="admin">Gestionar Apps</a></li>
        <li><a href="cerrar.php" data-role="encuestado" class="btn-salir">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="contenedor">
    <section class="intro-seccion">
      <h1 id="titulo-encuesta">Encuesta sobre Uso de Dispositivos Móviles</h1>
      <hr class="linea-vino">
      <p>Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>. Registra tus datos generales y las horas aproximadas que dedicas al día a cada aplicación.</p>
    </section>

    <section class="card card-encuesta" aria-labelledby="titulo-encuesta">
      <div id="caja-alerta" class="alert oculto" role="alert"></div>

      <form id="form-encuesta" action="guardar_encuesta.php" method="POST" novalidate>

        <fieldset class="seccion-formulario">
          <legend>Datos Generales</legend>

          <div class="grupo-campo">
            <label for="edad">Edad (años):</label>
            <input type="number" id="edad" name="edad" min="10" max="100" placeholder="Ej. 17" required>
          </div>

          <div class="grupo-campo">
            <label for="genero">Género:</label>
            <select id="genero" name="genero" required>
              <option value="">Selecciona una opción...</option>
              <option value="Femenino">Femenino</option>
              <option value="Masculino">Masculino</option>
              <option value="Otro">Otro / Prefiero no decir</option>
            </select>
          </div>
        </fieldset>

        <fieldset class="seccion-formulario">
          <legend>Tiempo de Uso Diario (0 a 24 horas)</legend>

          <div class="lista-apps-encuesta">
            <article class="item-app">
              <label for="app_1">WhatsApp (Comunicación):</label>
              <input type="number" id="app_1" name="horas[1]" class="input-horas" min="0" max="24" step="0.5" value="0">
            </article>

            <article class="item-app">
              <label for="app_2">TikTok (Entretenimiento):</label>
              <input type="number" id="app_2" name="horas[2]" class="input-horas" min="0" max="24" step="0.5" value="0">
            </article>

            <article class="item-app">
              <label for="app_3">Google Classroom (Productiva):</label>
              <input type="number" id="app_3" name="horas[3]" class="input-horas" min="0" max="24" step="0.5" value="0">
            </article>

            <article class="item-app">
              <label for="app_4">Duolingo (Educativa):</label>
              <input type="number" id="app_4" name="horas[4]" class="input-horas" min="0" max="24" step="0.5" value="0">
            </article>
          </div>
        </fieldset>

        <button type="submit" class="btn btn-primario btn-ancho">Enviar Respuestas</button>
      </form>
    </section>
  </main>

  <footer class="pie-pagina">
    <p>Diciembre de 2026 | CBTis 217 | Proyecto Final Programación 5° Semestre</p>
  </footer>

  <script src="../js/navbar.js"></script>
  <script src="../js/validaciones.js"></script>
</body>
</html>