<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

 $datos = json_decode(file_get_contents('php://input'), true);

 $nombre = $datos['nombre'] ?? '';
 $email = $datos['email'] ?? '';
 $password = $datos['password'] ?? '';
 $objetivos = $datos['objetivos'] ?? [];

if (empty($nombre) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'El email no es válido']);
    exit();
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 8 caracteres']);
    exit();
}

 $sql_check = "SELECT id FROM usuarios WHERE email = ?";
 $stmt = $conexion->prepare($sql_check);
 $stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => false, 'message' => 'Este email ya está registrado']);
    exit();
}

 $password_hash = password_hash($password, PASSWORD_DEFAULT);
 $objetivos_json = json_encode($objetivos);

 $sql = "INSERT INTO usuarios (nombre, email, password, objetivos) VALUES (?, ?, ?, ?)";
 $stmt = $conexion->prepare($sql);

try {
    $stmt->execute([$nombre, $email, $password_hash, $objetivos_json]);
    $user_id = $conexion->lastInsertId();

    $_SESSION['usuario_id'] = $user_id;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['email'] = $email;
    $_SESSION['rol'] = 'usuario';

    echo json_encode([
        'success' => true,
        'message' => 'Usuario registrado correctamente',
        'user_id' => $user_id
    ]);
} catch (PDOException $e) {
    error_log('registro.php PDOException: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al registrar. Inténtalo de nuevo.']);
}
?>