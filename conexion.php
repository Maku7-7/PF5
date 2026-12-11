<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "bd";

try {
    $conexion = new PDO("mysql:host=$servidor; dbname=$bd; charset=utf8", $usuario, $clave);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexion: " . $e->getMessage());
}

// aqui remplacen los mnombres de las variables de la funcion por los que tengan ustedes
function registrarUsuario($conexion, $nombre_usuario, $contra) {
    $nombre_usuario = trim($nombre_usuario);

    if (empty($nombre_usuario) || empty($contra)) {
        return "ingresa todos los datos del usuario";
    }

    try {
        $contra_encriptada = password_hash($contra, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuario (usuario, contra) VALUES (:usuario, :contra)";
        $stmt = $conexion->prepare($sql);
        
        $stmt->execute([
            ':usuario' => $nombre_usuario,
            ':contra' => $contra_encriptada
        ]);

        return "Usuario registrado con exito";
    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}


?>