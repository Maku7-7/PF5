<?php
include("conexiones.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD de Aplicaciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <h1>Sistema de Encuesta Movil</h1>
    </header>

    <nav>
        <a href="dashboard.php">Inicio</a>
        <a href="crud_apps.php">Apps</a>
        <a href="encuesta.php">Encuesta</a>
        <a href="reportes.php">Reportes</a>
        <a href="logout.php">Salir</a>
    </nav>

    <main>
        <section>
            <h2>Agregar Aplicacion</h2>
            <form action="guardar_app.php" method="POST" id="formApp">
                <label for="nombre">Nombre de la App:</label><br>
                <input type="text" id="nombre" name="nombre" required><br><br>

                <label for="categoria">Tipo / Categoria:</label><br>
                <select id="categoria" name="categoria" required>
                    <option value="">Selecciona una opcion</option>
                    <option value="Productiva">Productiva</option>
                    <option value="No productiva">No productiva</option>
                </select><br><br>

                <label for="desarrollador">Desarrollador:</label><br>
                <input type="text" id="desarrollador" name="desarrollador"><br><br>

                <button type="submit">Guardar App</button>
            </form>
        </section>

        <section>
            <h2>Lista de Aplicaciones</h2>
            <table border="1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoria</th>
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
                        echo "<a href='editar_app.php?id=" . $row['id_app'] . "'>Editar</a> ";
                        echo "<a href='eliminar_app.php?id=" . $row['id_app'] . "' class='btn-borrar'>Eliminar</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>Proyecto Final Programacion</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>

