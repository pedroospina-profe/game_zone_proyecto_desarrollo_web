<?php
$host = "localhost";
$user = "root";
$pass = ""; // Por defecto en XAMPP viene vacío
$db   = "tienda_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Error de conexión: " . $conn->connect_error]));
}
$conn->set_charset("utf8mb4");
?>