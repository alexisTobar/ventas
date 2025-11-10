<?php
require_once __DIR__ . '/../models/Ventas.php';
require_once __DIR__ . '/../models/Producto.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['producto_id'] ?? null;
    $cantidad = $_POST['cantidad'] ?? 0;
    $precio = $_POST['precio'] ?? 0;
    $tipo_pago = $_POST['tipo_pago'] ?? 'efectivo';

    // Validar datos
    if (
        !$producto_id ||
        $cantidad <= 0 ||
        $precio <= 0 ||
        !in_array($tipo_pago, ['efectivo', 'debito', 'credito'])
    ) {
        header('Location: ../../public/index.php?msg=error');
        exit;
    }

    $total = $cantidad * $precio;

    // Registrar venta con tipo de pago
    $registrado = Venta::registrar($producto_id, $cantidad, $total, $tipo_pago);

    if ($registrado) {
        // Ya se actualizó el stock dentro de Venta::registrar(), no es necesario hacerlo aquí
        header('Location: ../../public/index.php?msg=venta_registrada');
        exit;
    } else {
        header('Location: ../../public/index.php?msg=error');
        exit;
    }
}
