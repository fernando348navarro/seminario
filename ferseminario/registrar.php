<?php
session_start();
require 'conexion.php';

// Obtener datos
$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$clave = $_POST['clave'] ?? '';
$fecha = $_POST['fecharegistro'] ?? '';

// Validaciones básicas
if (empty($nombre)) {
    die("Error: El nombre es obligatorio");
}

if (empty($correo)) {
    die("Error: El correo es obligatorio");
}

if (empty($clave)) {
    die("Error: La contraseña es obligatoria");
}

if (empty($fecha)) {
    die("Error: La fecha es obligatoria");
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("Error: Correo electrónico no válido");
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    die("Error: Formato de fecha inválido. Use AAAA-MM-DD");
}

if ($fecha > date('Y-m-d')) {
    die("Error: La fecha no puede ser futura");
}

// Hash de contraseña
$clave_hash = password_hash($clave, PASSWORD_DEFAULT);

// Insertar en BD
try {
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, clave, fecha_registro) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $clave_hash, $fecha);
    
    if ($stmt->execute()) {
        echo "Registro exitoso. Fecha registrada: $fecha";
    } else {
        echo "Error al registrar: " . $conn->error;
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

$conn->close();
?>