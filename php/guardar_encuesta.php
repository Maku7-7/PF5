<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "encuestado") {
    header("Location: login.php");
    exit();
}
require_once "conexion.php";
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: encuesta.php");
    exit();
}
$id_usuario = $_SESSION["id"];
$edad = filter_input(INPUT_POST, "edad", FILTER_VALIDATE_INT);
$genero = $_POST["genero"] ?? "";
$horas = $_POST["horas"] ?? [];
if ($edad === false || $edad < 10 || $edad > 100) {
    die("La edad debe estar entre 10 y 100 años.");
}
if (!in_array($genero, ["Femenino", "Masculino", "Otro"])) {
    die("Selecciona un género.");
}
try {
    $conexion->beginTransaction();

    $sql = $conexion->prepare(
        "INSERT INTO respuestas_encuesta
        (id_usuario, id_app, edad, genero, horas_diarias)
        VALUES (?, ?, ?, ?, ?)"
    );
    for ($i = 1; $i <= 4; $i++) {
        if (!isset($horas[$i]) || !is_numeric($horas[$i])) {
            throw new Exception("Faltan datos de alguna aplicación.");
        }

        $cantidad = (float)$horas[$i];

        if ($cantidad < 0 || $cantidad > 24) {
            throw new Exception("Las horas deben estar entre 0 y 24.");
        }
        $sql->execute([
            $id_usuario,
            $i,
            $edad,
            $genero,
            $cantidad
        ]);
    }
    $conexion->commit();
    header("Location: encuesta.php?enviada=1");
    exit();
} catch (Exception $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    die("Error al guardar las respuestas: " . $e->getMessage());
}
?>