
<?php
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}
    require_once "conexion.php";
    $sqlApps = "SELECT
                a.nombre,
                AVG(r.horas_diarias) AS promedio
            FROM aplicaciones a
            LEFT JOIN respuestas_encuesta r
                ON a.id_app = r.id_app
            GROUP BY a.id_app, a.nombre
            ORDER BY a.id_app";
    $apps = $conexion->query($sqlApps)->fetchAll(PDO::FETCH_ASSOC);
    $sqlCategorias = "SELECT
                    categoria,
                    AVG(total_categoria) AS promedio
                  FROM (
                    SELECT a.categoria, r.id_usuario, r.edad,
                        DATE(r.fecha_respuesta) AS fecha,
                        SUM(r.horas_diarias) AS total_categoria
                    FROM respuestas_encuesta r
                    INNER JOIN aplicaciones a
                        ON r.id_app = a.id_app
                    GROUP BY
                        a.categoria,
                        r.id_usuario,
                        r.edad,
                        DATE(r.fecha_respuesta)
                  ) AS datos
                  GROUP BY categoria";

    $categorias = $conexion->query($sqlCategorias)->fetchAll(PDO::FETCH_ASSOC);
    $sqlEdades = "SELECT
                grupo_edad,
                AVG(total_horas) AS promedio
              FROM (
                SELECT
                    r.id_usuario,
                    r.edad,
                    DATE(r.fecha_respuesta) AS fecha,
                    CASE
                        WHEN r.edad BETWEEN 10 AND 14 THEN '10 a 14 años'
                        WHEN r.edad BETWEEN 15 AND 17 THEN '15 a 17 años'
                        WHEN r.edad BETWEEN 18 AND 24 THEN '18 a 24 años'
                        ELSE '25 años o más'
                    END AS grupo_edad,
                    SUM(r.horas_diarias) AS total_horas
                FROM respuestas_encuesta r
                GROUP BY
                    r.id_usuario,
                    r.edad,
                    DATE(r.fecha_respuesta)
              ) AS datos
              GROUP BY grupo_edad
              ORDER BY MIN(edad)";

    $edades = $conexion->query($sqlEdades)->fetchAll(PDO::FETCH_ASSOC);
    $nombresApps = array_column($apps, "nombre");
    $horasApps = array_map("floatval", array_column($apps, "promedio"));
    $nombresCategorias = array_column($categorias, "categoria");
    $horasCategorias = array_map("floatval", array_column($categorias, "promedio"));
    $gruposEdad = array_column($edades, "grupo_edad");
    $horasEdad = array_map("floatval", array_column($edades, "promedio"));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Estadísticas</title>
    <link rel="stylesheet" href="../css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <li><a href="admin.php" data-role="admin">Dashboard</a></li>
        <li><a href="cerrar.php" data-role="encuestado" class="btn-salir">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

<main class="contenedor">

    <section class="intro-seccion">
        <h1>Reportes y Estadísticas</h1>
        <hr class="linea-vino">
        <p>Estadísticas sobre el uso de dispositivos móviles.</p>
    </section>

    <section class="card">
        <h2>1. Horas de uso por aplicación</h2>
        <p>Promedio de horas diarias dedicadas a cada aplicación.</p>
        <canvas id="graficaApps"></canvas>
    </section>

    <section class="card">
        <h2>2. Uso productivo y no productivo</h2>
        <p>Promedio de horas diarias por categoría.</p>
        <canvas id="graficaCategorias"></canvas>
    </section>

    <section class="card">
        <h2>3. Uso del móvil por grupo de edad</h2>
        <p>Promedio de horas diarias según la edad de los encuestados.</p>
        <canvas id="graficaEdades"></canvas>
    </section>

    <a href="admin.php">Volver al panel de administrador</a>

</main>

<script>
const nombresApps = <?php echo json_encode($nombresApps); ?>;
const horasApps = <?php echo json_encode($horasApps); ?>;
const nombresCategorias = <?php echo json_encode($nombresCategorias); ?>;
const horasCategorias = <?php echo json_encode($horasCategorias); ?>;
const gruposEdad = <?php echo json_encode($gruposEdad); ?>;
const horasEdad = <?php echo json_encode($horasEdad); ?>;

new Chart(document.getElementById("graficaApps"), {
    type: "bar",
    data: {
        labels: nombresApps,
        datasets: [{
            label: "Horas diarias",
            data: horasApps,
            backgroundColor: "#800020"
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: "Horas"
                }
            }
        }
    }
});

new Chart(document.getElementById("graficaCategorias"), {
    type: "pie",
    data: {
        labels: nombresCategorias,
        datasets: [{
            data: horasCategorias,
            backgroundColor: ["#800020", "#d4a017"]
        }]
    },
    options: {
        responsive: true
    }
});

new Chart(document.getElementById("graficaEdades"), {
    type: "bar",
    data: {
        labels: gruposEdad,
        datasets: [{
            label: "Horas diarias",
            data: horasEdad,
            backgroundColor: "#526b8a"
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: "Horas"
                }
            }
        }
    }
});
</script>

</body>
</html>
