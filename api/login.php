<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

$datos = json_decode(file_get_contents('php://input'), true);

$email = $datos['email'] ?? '';
$password = $datos['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email y contraseña son obligatorios']);
    exit();
}

$sql = "SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || !password_verify($password, $usuario['password'])) {
    echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas']);
    exit();
}

$_SESSION['usuario_id'] = $usuario['id'];
$_SESSION['nombre'] = $usuario['nombre'];
$_SESSION['email'] = $usuario['email'];
$_SESSION['rol'] = $usuario['rol'];

unset($usuario['password']);

echo json_encode([
    'success' => true,
    'message' => 'Login correcto',
    'usuario' => $usuario
]);
?>