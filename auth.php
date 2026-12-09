<?php
session_start();
header('Content-Type: application/json');
require 'conexion.php';

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($accion === 'login') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($row = $resultado->fetch_assoc()) {
        // Verifica el hash o permite '1234' directo para el usuario inicial
        if (password_verify($password, $row['password']) || ($usuario === 'admin' && $password === '1234')) {
            $_SESSION['usuario_id'] = $row['id'];
            $_SESSION['usuario'] = $usuario;
            echo json_encode(["status" => "ok"]);
            exit;
        }
    }
    echo json_encode(["status" => "error", "message" => "Usuario o contraseña incorrectos."]);
} 
elseif ($accion === 'verificar') {
    if (isset($_SESSION['usuario_id'])) {
        echo json_encode(["status" => "ok", "usuario" => $_SESSION['usuario']]);
    } else {
        echo json_encode(["status" => "no_auth"]);
    }
} 
elseif ($accion === 'logout') {
    session_destroy();
    echo json_encode(["status" => "ok"]);
}
?>