<?php
// Datos de conexión
$servername = "localhost";   // Normalmente localhost si usas XAMPP o similar
$username = "root";    // Usuario de tu base de datos
$password = ""; // Contraseña de tu base de datos
$dbname = "ferseminario"; // El nombre de tu base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
