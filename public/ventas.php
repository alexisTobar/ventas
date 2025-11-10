<?php
date_default_timezone_set('America/Santiago');
require_once __DIR__ . '/../app/models/Ventas.php';
require_once __DIR__ . '/../app/models/Producto.php';

$fecha = $_GET['fecha'] ?? date('Y-m-d');
$ventas = Venta::obtenerPorFecha($fecha);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ventas del Día</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-4">
        <h2>💰 Ventas del Día (<?= htmlspecialchars($fecha) ?>)</h2>
        <form method="GET" class="row g-2 mb-3">
            <div class="col-auto">
                <input type="date" name="fecha" value="<?= $fecha ?>" class="form-control">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">🔍 Buscar</button>
            </div>
            <div class="col-auto">
                <a href="index.php" class="btn btn-secondary">🏠 Volver</a>
            </div>
            <div class="col-auto">
                <a href="exportar_ventas.php?fecha=<?= htmlspecialchars($fecha) ?>" class="btn btn-info">📥 Exportar a Excel</a>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th>Tipo de Pago</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($ventas): ?>
                    <?php foreach ($ventas as $i => $v): ?>
                        <tr>
                            <!-- Contador: empieza en 1 para la última venta -->
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($v['nombre']) ?></td>
                            <td><?= $v['cantidad'] ?></td>
                            <td>$<?= number_format($v['total'], 0, ',', '.') ?></td>
                            <td><?= ucfirst($v['tipo_pago'] ?? 'efectivo') ?></td>
                            <td><?= $v['fecha'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Sin ventas registradas</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>