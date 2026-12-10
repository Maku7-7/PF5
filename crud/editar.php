<?php
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    header("Location: index.html");
    exit();
}

require_once "../php/conexion.php";

if(isset($_POST['actualizar'])){
    $id = $_POST['id_app'];
    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $desarrollador = trim($_POST['desarrollador']);

    if(empty($id) || empty($nombre) || empty($categoria)){
        echo "Faltan datos obligatorios";
        exit();
    }

    if($categoria != "Productiva" && $categoria != "No productiva"){
        echo "Categoria no valida";
        exit();
    }

    $sql = "UPDATE aplicaciones SET nombre='$nombre', categoria='$categoria', desarrollador='$desarrollador' WHERE id_app=$id";
    $res = mysqli_query($conn, $sql);

    if($res){
        header("Location: crud.php");
        exit();
    }else{
        echo "Error al actualizar";
        exit();
    }
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: crud.php");
    exit();
}

$id = $_GET['id'];
$sql_buscar = "SELECT * FROM aplicaciones WHERE id_app = $id";
$res_buscar = mysqli_query($conn, $sql_buscar);
$app = mysqli_fetch_assoc($res_buscar);

if(!$app){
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
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

  <header class="encabezado-principal">
    <div class="contenedor-logo">
      <img src="img/logocbt.jpg" alt="Logo CBTis 217" class="logo">
    </div>

    <button id="btn-menu" class="boton-menu" aria-label="Abrir menú" aria-expanded="false">
      ☰
    </button>

    <nav id="menu-principal" class="menu-principal" data-rol="admin">
      <ul>
        <li><a href="encuesta.html" data-role="all">Responder Encuesta</a></li>
        <li><a href="index.html" data-role="invitado">Iniciar Sesión</a></li>
        <li><a href="dashboard.php" data-role="admin">Dashboard</a></li>
        <li><a href="crud.php" data-role="admin">Gestionar Apps</a></li>
        <li><a href="reportes.php" data-role="admin">Reportes</a></li>
        <li><a href="logout.php" data-role="admin" class="btn-salir">Cerrar Sesión</a></li>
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
      <form action="editar_app.php" method="POST">
        <fieldset class="seccion-formulario">
          <legend>Datos de la App</legend>
          <input type="hidden" name="id_app" value="<?php echo $app['id_app']; ?>">

          <div class="grupo-campo">
            <label for="nombre">Nombre de la App:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $app['nombre']; ?>" required>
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
            <input type="text" id="desarrollador" name="desarrollador" value="<?php echo $app['desarrollador']; ?>">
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

  <script src="js/navbar.js"></script>
  <script src="js/validaciones.js"></script>
</body>
</html>
