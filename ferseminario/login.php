<?php
require 'conexion.php';

header('Content-Type: application/json'); // Para responder en JSON

$correo = $_POST['correo'] ?? '';
$clave = $_POST['clave'] ?? '';


if (empty($correo) || empty($clave)) {
    echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
    exit;
}


$stmt = $conn->prepare("SELECT nombre, clave FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();
    
    if (password_verify($clave, $usuario['clave'])) {
        echo json_encode([
            'success' => true,
            'nombre' => $usuario['nombre']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Correo no registrado']);
}

$stmt->close();
$conn->close();
?>