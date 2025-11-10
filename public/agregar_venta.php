<?php
require_once __DIR__ . '/../app/models/Producto.php';
$productos = Producto::obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h3>Registrar venta</h3>
        <form action="../app/controllers/VentaController.php" method="POST">
            <div class="mb-3">
                <label>Producto</label>
                <select name="producto_id" class="form-select" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?= $p['id'] ?>" data-precio="<?= $p['precio'] ?>">
                            <?= htmlspecialchars($p['nombre']) ?> - $<?= number_format($p['precio'], 0, ',', '.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Cantidad</label>
                <input type="number" name="cantidad" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Precio Unitario</label>
                <input type="number" step="0.01" name="precio" class="form-control" required>
            </div>
            <button class="btn btn-primary">Registrar</button>
        </form>
    </div>
</body>

</html>