<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "verificador");

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

// Obtener datos JSON enviados desde JavaScript
$data = json_decode(file_get_contents("php://input"), true);

$usuario = $conexion->real_escape_string($data["usuario"]);
$noticia = $conexion->real_escape_string($data["noticia"]);
$resultado = $conexion->real_escape_string($data["resultado"]);

// Insertar en la base de datos
$sql = "INSERT INTO noticias_verificadas (usuario, noticia, resultado)
        VALUES ('$usuario', '$noticia', '$resultado')";

if ($conexion->query($sql) === TRUE) {
    echo "✅ Noticia guardada correctamente";
} else {
    echo "❌ Error al guardar: " . $conexion->error;
}

$conexion->close();
?>
