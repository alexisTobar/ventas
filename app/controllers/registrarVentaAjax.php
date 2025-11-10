<?php
// app/controllers/registrarVentaAjax.php
require_once __DIR__ . '/../models/Ventas.php';
require_once __DIR__ . '/../models/Producto.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['producto_id'] ?? null;
    $cantidad = (int)($_POST['cantidad'] ?? 0);
    $precio = (float)($_POST['precio'] ?? 0);

    if (!$producto_id || $cantidad <= 0 || $precio <= 0) {
        echo json_encode(['error' => 'Datos inválidos']);
        exit;
    }

    // Registrar venta
    $venta = Venta::crear([
        'producto_id' => $producto_id,
        'cantidad' => $cantidad,
        'precio' => $precio,
        'fecha' => date('Y-m-d H:i:s')
    ]);

    if (!$venta) {
        echo json_encode(['error' => 'No se pudo registrar la venta']);
        exit;
    }

    // Actualizar stock
    $producto = Producto::obtenerPorId($producto_id);
    $nuevoStock = max(0, $producto['stock'] - $cantidad);
    Producto::actualizarStock($producto_id, $nuevoStock);

    // Calcular estadísticas de ventas hoy
    $ventasHoy = Venta::obtenerPorFecha(date('Y-m-d'));
    $numVentasHoy = count($ventasHoy);
    $totalVentasHoy = 0;
    foreach ($ventasHoy as $v) {
        $totalVentasHoy += ($v['precio'] ?? 0) * ($v['cantidad'] ?? 0);
    }

    echo json_encode([
        'success' => true,
        'numVentasHoy' => $numVentasHoy,
        'totalVentasHoy' => $totalVentasHoy
    ]);
}
