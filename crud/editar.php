<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../php/login.php");
    exit();
}

include("conexiones.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {

    $id = $_POST['id_app'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $desarrollador = trim($_POST['desarrollador'] ?? '');

    if (!is_numeric($id) || empty($nombre) || empty($categoria)) {
        die("Faltan datos obligatorios");
    }

    if ($categoria != "Productiva" && $categoria != "No productiva") {
        die("Categoria no valida");
    }

    $sql = "UPDATE aplicaciones SET nombre = ?, categoria = ?, desarrollador = ? WHERE id_app = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "sssi", $nombre, $categoria, $desarrollador, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: crud.php");
        exit();
    } 
    else {
        echo "Error al actualizar";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: crud.php");
    exit();
}

$id = (int) $_GET['id'];

$sql_buscar = "SELECT * FROM aplicaciones WHERE id_app = ?";
$stmt = mysqli_prepare($conexion, $sql_buscar);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$res_buscar = mysqli_stmt_get_result($stmt);
$app = mysqli_fetch_assoc($res_buscar);

mysqli_stmt_close($stmt);

if (!$app) {
    header("Location: crud.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Aplicación | Uso Móvil</title>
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
        <li><a href="../php/encuesta.php" data-role="all">Responder Encuesta</a></li>
        <li><a href="../php/login.php" data-role="invitado">Iniciar Sesión</a></li>
        <li><a href="../registros/registro.php" data-role="invitado">Registrarse</a></li>
        <li><a href="../php/admin.php" data-role="admin">Dashboard</a></li>
        <li><a href="crud.php" data-role="admin">Gestionar Apps</a></li>
        <li><a href="../php/cerrar.php" data-role="admin" class="btn-salir">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="contenedor">
    <section class="intro-seccion">
      <h1>Editar Aplicación</h1>
      <hr class="linea-vino">
      <p>Modifica los datos de la aplicación seleccionada.</p>
    </section>

    <section class="card">
      <form action="editar.php" method="POST">
        <fieldset class="seccion-formulario">
          <legend>Datos de la App</legend>

          <input type="hidden" name="id_app" value="<?php echo htmlspecialchars($app['id_app']); ?>">

          <div class="grupo-campo">
            <label for="nombre">Nombre de la App:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($app['nombre']); ?>" required>
          </div>

          <div class="grupo-campo">
            <label for="categoria">Tipo / Categoría:</label>
            <select id="categoria" name="categoria" required>
              <option value="Productiva" <?php if($app['categoria'] == 'Productiva') echo 'selected'; ?>>Productiva</option>
              <option value="No productiva" <?php if($app['categoria'] == 'No productiva') echo 'selected'; ?>>No productiva</option>
            </select>
          </div>

          <div class="grupo-campo">
            <label for="desarrollador">Desarrollador:</label>
            <input type="text" id="desarrollador" name="desarrollador" value="<?php echo htmlspecialchars($app['desarrollador'] ?? ''); ?>">
          </div>
        </fieldset>

        <button type="submit" name="actualizar" class="btn btn-primario">Guardar Cambios</button>
        <a href="crud.php" class="btn">Cancelar</a>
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