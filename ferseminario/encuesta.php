<?php
// Incluir archivo de conexión
require_once 'conexion.php';

// Procesar datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar que todos los campos requeridos están presentes
    if(empty($_POST['frecuencia']) || empty($_POST['app_verificacion'])) {
        die("Por favor complete todos los campos requeridos");
    }
    
    $frecuencia = $conn->real_escape_string($_POST['frecuencia']);
    $medio = $conn->real_escape_string($_POST['medio'] ?? '');
    $app_verificacion = $conn->real_escape_string($_POST['app_verificacion']);
    
    // Insertar en la base de datos
    $sql = "INSERT INTO encuestas_noticias (frecuencia, medio, app_verificacion, fecha) 
            VALUES ('$frecuencia', '$medio', '$app_verificacion', NOW())";
    
    if ($conn->query($sql) === TRUE) {
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Gracias</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                h2 { color: #2c89e8; }
                .btn { background-color: #2c89e8; color: white; padding: 10px 20px; 
                       text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
            </style>
        </head>
        <body>
            <h2>¡Gracias por participar en nuestra encuesta!</h2>
            <p>Tus respuestas han sido registradas correctamente.</p>
            <a href='javascript:history.back()' class='btn'>Volver</a>
        </body>
        </html>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>