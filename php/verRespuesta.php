<?php
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}

require_once "conexion.php";

$sql = "SELECT
            u.usuario,
            a.nombre AS aplicacion,
            r.edad,
            r.genero,
            r.horas_diarias,
            r.fecha_respuesta
        FROM respuestas_encuesta r
        INNER JOIN usuario u ON r.id_usuario = u.id
        INNER JOIN aplicaciones a ON r.id_app = a.id_app
        ORDER BY r.fecha_respuesta DESC";

$consulta = $conexion->query($sql);
$respuestas = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respuestas de Encuestas</title>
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
        <h1>Respuestas de Encuestas</h1>
        <hr class="linea-vino">
        <p>Consulta las respuestas registradas por los encuestados.</p>
    </section>

    <section class="card">
        <p>Total de respuestas: <?php echo count($respuestas); ?></p>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Aplicación</th>
                        <th>Edad</th>
                        <th>Género</th>
                        <th>Horas diarias</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($respuestas as $fila): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila["usuario"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["aplicacion"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["edad"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["genero"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["horas_diarias"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["fecha_respuesta"]); ?></td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($respuestas)): ?>
                    <tr>
                        <td colspan="6">Todavía no hay respuestas registradas.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="admin.php">Volver al panel</a>
    </section>
</main>

</body>
</html>