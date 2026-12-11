
<?php
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Administración Uso Móvil</title>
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


    <nav id="menu-principal" class="menu-principal" data-rol="admin">
      <ul>
        <li><a href="reportes.php">Consultar reportes y estadísticas</a></li>
        <li><a href="verRespuesta.php">Consultar respuestas</a></li>
        <li><a href="encuesta.php" data-role="all">Responder Encuesta</a></li>
        <li><a href="login.php" data-role="invitado">Iniciar Sesión</a></li>
        <li><a href="http://localhost/PF5/registros/registro.php">Registrarse</a></li>
        <li><a href="admin.php" data-role="admin">Dashboard</a></li>
        <li><a href="../crud/crud.php" data-role="admin">Gestionar Apps</a></li>
        <li><a href="cerrar.php" data-role="admin" class="btn-salir">Cerrar Sesión</a></li>
      </ul>
</nav>

  </header>

  <main class="contenedor">

    <section class="intro-seccion">
      <h1>Panel de Administración</h1>
      <hr class="linea-vino">
      <p>Resumen general de participación y métricas del sistema de encuestas.</p>
    </section>

    <section class="grid-resumen" aria-label="Estadísticas generales">

      <article class="card tarjeta-metrica">
        <h2>Total Encuestados</h2>
        <p class="dato-grande" id="total-encuestados">124</p>
        <span>Participaciones registradas</span>
      </article>

      <article class="card tarjeta-metrica">
        <h2>Apps Registradas</h2>
        <p class="dato-grande" id="total-apps">12</p>
        <span>Activas en el catálogo</span>
      </article>

      <article class="card tarjeta-metrica">
        <h2>Promedio Diario</h2>
        <p class="dato-grande" id="promedio-horas">4.5 hrs</p>
        <span>Uso general por usuario</span>
      </article>

      <article class="card tarjeta-metrica">
        <h2>App Más Usada</h2>
        <p class="dato-grande" id="app-top">WhatsApp</p>
        <span>Mayor tiempo acumulado</span>
      </article>

    </section>

    <section class="card panel-accesos">
      <h2>Acciones Rápidas</h2>
      <div class="botones-accion">
        <a href="../crud/crud.php" class="btn btn-primario">Administrar Aplicaciones</a>
        <a href="reportes.php" class="btn btn-primario">Ver Reportes y Gráficos</a>
      </div>
    </section>

  </main>

  <footer class="pie-pagina">
    <p>Diciembre de 2026 | CBTis 217 | Proyecto Final Programación 5° Semestre</p>
  </footer>

  <script src="../js/navbar.js"></script>

</body>
</html>