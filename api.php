<?php
session_start();
header('Content-Type: application/json');
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "No autorizado"]);
    exit;
}

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

// Registrar un nuevo producto en el catálogo
if ($accion === 'crear_producto') {
    $nombre = trim($_POST['nombre']);
    $p_compra = floatval($_POST['precio_compra']);
    $p_venta = floatval($_POST['precio_venta']);

    $stmt = $conn->prepare("INSERT INTO productos (nombre, stock, precio_compra, precio_venta) VALUES (?, 0, ?, ?)");
    $stmt->bind_param("sdd", $nombre, $p_compra, $p_venta);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "ok", "message" => "Producto creado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "El producto ya existe o datos inválidos"]);
    }
}

// Registrar Compra (suma stock) o Venta (resta stock)
elseif ($accion === 'registrar_movimiento') {
    $producto_id = intval($_POST['producto_id']);
    $tipo = $_POST['tipo']; // 'COMPRA' o 'VENTA'
    $cantidad = intval($_POST['cantidad']);

    if ($cantidad <= 0) {
        echo json_encode(["status" => "error", "message" => "La cantidad debe ser mayor a 0"]);
        exit;
    }

    // Obtener datos actuales del producto
    $stmt = $conn->prepare("SELECT stock, precio_compra, precio_venta FROM productos WHERE id = ?");
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();

    if (!$prod) {
        echo json_encode(["status" => "error", "message" => "Producto no encontrado"]);
        exit;
    }

    if ($tipo === 'VENTA' && $prod['stock'] < $cantidad) {
        echo json_encode(["status" => "error", "message" => "Stock insuficiente. Disponible: " . $prod['stock']]);
        exit;
    }

    $precio_unitario = ($tipo === 'COMPRA') ? $prod['precio_compra'] : $prod['precio_venta'];
    $total = $precio_unitario * $cantidad;
    $nuevo_stock = ($tipo === 'COMPRA') ? ($prod['stock'] + $cantidad) : ($prod['stock'] - $cantidad);

    // Transacción para asegurar integridad
    $conn->begin_transaction();
    try {
        $upd = $conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
        $upd->bind_param("ii", $nuevo_stock, $producto_id);
        $upd->execute();

        $ins = $conn->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, precio_unitario, total) VALUES (?, ?, ?, ?, ?)");
        $ins->bind_param("isidd", $producto_id, $tipo, $cantidad, $precio_unitario, $total);
        $ins->execute();

        $conn->commit();
        echo json_encode(["status" => "ok", "message" => "$tipo registrada exitosamente"]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["status" => "error", "message" => "Error al procesar la operación"]);
    }
}

// Listar inventario y últimos movimientos
elseif ($accion === 'obtener_datos') {
    $productos = $conn->query("SELECT * FROM productos ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
    
    $movimientos = $conn->query("
        SELECT m.id, p.nombre AS producto, m.tipo, m.cantidad, m.precio_unitario, m.total, m.fecha 
        FROM movimientos m 
        JOIN productos p ON m.producto_id = p.id 
        ORDER BY m.fecha DESC LIMIT 15
    ")->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        "status" => "ok",
        "productos" => $productos,
        "movimientos" => $movimientos
    ]);
}
?>