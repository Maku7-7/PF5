<?php
include("conexion.php");

if(isset($_POST['actualizar'])){
    $id = $_POST['id_app'];
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $desarrollador = $_POST['desarrollador'];
    $sql = "UPDATE aplicaciones SET nombre='$nombre', categoria='$categoria', desarrollador='$desarrollador' WHERE id_app=$id";
    $res = mysqli_query($conn, $sql);
    
    if($res){
        header("Location: crud.php");
        exit();
    }
    else{
        echo "Error al actualizar";
    }
}
$id = $_GET['id'];
$sqlBuscar = "SELECT * FROM aplicaciones WHERE id_app = $id";
$resBuscar = mysqli_query($conn, $sqlBuscar);
$app = mysqli_fetch_assoc($resBuscar);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Aplicacion</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <h1>Sistema de Encuesta Movil</h1>
    </header>
    <main>
        <section>
            <h2>Editar Aplicacion</h2>
            <form action="editar_app.php" method="POST">
                <input type="hidden" name="id_app" value="<?php echo $app['id_app']; ?>">
                <label for="nombre">Nombre de la App:</label><br>
                <input type="text" id="nombre" name="nombre" value="<?php echo $app['nombre']; ?>" required><br><br>
                <label for="categoria">Tipo / Categoria:</label><br>
                <select id="categoria" name="categoria" required>

                    <option value="Productiva" <?php if($app['categoria'] == 'Productiva') echo 'selected'; ?>>Productiva</option>
                    <option value="No productiva" <?php if($app['categoria'] == 'No productiva') echo 'selected'; ?>>No productiva</option>
                </select><br><br>
                
                <label for="desarrollador">Desarrollador:</label><br>
                <input type="text" id="desarrollador" name="desarrollador" value="<?php echo $app['desarrollador']; ?>"><br><br>
                <button type="submit" name="actualizar">Guardar Cambios</button>
                <a href="crud.php">Cancelar</a>
            </form>
        </section>
    </main>

</body>
</html>
