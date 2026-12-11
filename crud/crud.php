<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../php/login.php");
    exit();
}

include("conexiones.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestionar Apps | Uso Móvil</title>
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
        <li><a href="../php/encuesta.html" data-role="all">Responder Encuesta</a></li>
        <li><a href="../php/index.html" data-role="invitado">Iniciar Sesión</a></li>
        <li><a href="../php/dashboard.php" data-role="admin">Dashboard</a></li>
        <li><a href="../php/crud.php" data-role="admin">Gestionar Apps</a></li>
        <li><a href="../php/reportes.php" data-role="admin">Reportes</a></li>
        <li><a href="../php/logout.php" data-role="admin" class="btn-salir">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>
  <main class="contenedor">
    <section class="intro-seccion">
      <h1>Gestión de Aplicaciones</h1>
      <hr class="linea-vino">
      <p>Agrega, modifica o elimina las aplicaciones disponibles para la encuesta.</p>
    </section>

    <section class="card">
      <h2>Agregar Aplicación</h2>
      <form action="guardar.php" method="POST" id="formApp">
        <fieldset class="seccion-formulario">
          <legend>Datos de la App</legend>

          <div class="grupo-campo">
            <label for="nombre">Nombre de la App:</label>
            <input type="text" id="nombre" name="nombre" required>
          </div>

          <div class="grupo-campo">
            <label for="categoria">Tipo / Categoría:</label>
            <select id="categoria" name="categoria" required>
              <option value="">Selecciona una opción...</option>
              <option value="Productiva">Productiva</option>
              <option value="No productiva">No productiva</option>
            </select>
          </div>

          <div class="grupo-campo">
            <label for="desarrollador">Desarrollador:</label>
            <input type="text" id="desarrollador" name="desarrollador">
          </div>
        </fieldset>
        <button type="submit" class="btn btn-primario">Guardar App</button>
      </form>
    </section>

    <section class="card">
      <h2>Lista de Aplicaciones</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Desarrollador</th>
            <th>Opciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM aplicaciones";
          $res = mysqli_query($conn, $sql);
          while($row = mysqli_fetch_assoc($res)){
              echo "<tr>";
              echo "<td>" . $row['id_app'] . "</td>";
              echo "<td>" . $row['nombre'] . "</td>";
              echo "<td>" . $row['categoria'] . "</td>";
              echo "<td>" . $row['desarrollador'] . "</td>";
              echo "<td>";
              echo "<a href='editar.php?id=" . $row['id_app'] . "'>Editar</a> ";
              echo "<form action='Eliminar.php' method='POST' style='display:inline;'>";
              echo "<input type='hidden' name='id' value='" . $row['id_app'] . "'>";
              echo "<button type='submit' class='btn-borrar'>Eliminar</button>";
              echo "</form>";
              echo "</td>";
              echo "</tr>";
          }
          ?>
        </tbody>
      </table>
    </section>
  </main>

  <footer class="pie-pagina">
    <p>Diciembre de 2026 | CBTis 217 | Proyecto Final Programación 5° Semestre</p>
  </footer>

  <script src="../js/navbar.js"></script>
  <script src="../js/validaciones.js"></script>
</body>
</html>
