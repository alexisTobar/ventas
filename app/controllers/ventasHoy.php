<?php
require_once __DIR__ . '/../models/Ventas.php';

header('Content-Type: application/json');

$ventasHoy = Venta::obtenerPorFecha(date('Y-m-d'));

$totalVentasHoy = 0;
foreach ($ventasHoy as $v) {
    $totalVentasHoy += $v['total'] ?? 0;
}

$numVentasHoy = count($ventasHoy);

echo json_encode([
    'numVentasHoy' => $numVentasHoy,
    'totalVentasHoy' => $totalVentasHoy
]);
