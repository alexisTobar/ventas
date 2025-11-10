<?php
// public/index.php
require_once __DIR__ . '/../app/models/Producto.php';
require_once __DIR__ . '/../app/models/Ventas.php';

$productos = Producto::obtenerTodos();
$ventasHoy = Venta::obtenerPorFecha(date('Y-m-d'));

// Estadísticas rápidas
$totalProductos = count($productos);
$totalStock = array_sum(array_column($productos, 'stock'));

// Calcular total vendido hoy
$totalVentasHoy = 0;
foreach ($ventasHoy as $v) {
    $totalVentasHoy += $v['total'] ?? 0;
}

$numVentasHoy = count($ventasHoy);

// Últimas ventas (5)
$ultimasVentas = Venta::obtenerTodas();
$ultimasVentas = array_slice($ultimasVentas, 0, 5);

// Mensaje de alerta
$alerta = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'venta_registrada':
            $alerta = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> Venta registrada exitosamente</div>';
            break;
        case 'producto_eliminado':
            $alerta = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> Producto eliminado correctamente</div>';
            break;
        case 'error':
            $alerta = '<div class="alert alert-danger"><i class="bi bi-x-circle"></i> Ocurrió un error</div>';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Ventas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/estilos.css">
    <style>
        body {
            background: #f8f9fa;
        }

        .card-stats {
            min-height: 110px;
        }

        .small-muted {
            font-size: .85rem;
            color: #6c757d;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .producto-item .card {
            transition: transform 0.15s;
        }

        .producto-item .card:hover {
            transform: scale(1.05);
        }

        .producto-item .card.seleccionado {
            border: 2px solid #0d6efd;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">📊 Panel de Control - Ventas</h1>
            <div>
                <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#modalAgregarProducto">➕ Agregar Producto</button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRegistrarVenta">💰 Registrar Venta</button>
            </div>
        </div>

        <?= $alerta ?>

        <!-- Estadísticas -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card card-stats shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title small-muted">Productos</h6>
                        <h3 class="mb-0"><?= $totalProductos ?></h3>
                        <div class="small-muted">Total de SKUs</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stats shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title small-muted">Stock total</h6>
                        <h3 class="mb-0"><?= $totalStock ?></h3>
                        <div class="small-muted">Unidades en inventario</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stats shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title small-muted">Ventas (hoy)</h6>
                        <h3 class="mb-0" id="numVentasHoy"><?= $numVentasHoy ?></h3>
                        <div class="small-muted">Operaciones</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stats shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title small-muted">Total vendido (hoy)</h6>
                        <h3 class="mb-0" id="totalVentasHoy">$<?= number_format($totalVentasHoy, 0, ',', '.') ?></h3>
                        <div class="small-muted">Ventas en moneda</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- INVENTARIO -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>📦 Inventario</strong>
                        <a href="producto.php" class="btn btn-sm btn-outline-secondary">Ver todo</a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Imagen</th>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($productos): ?>
                                    <?php foreach (array_slice($productos, 0, 8) as $p): ?>
                                        <tr>
                                            <td style="width:60px;">
                                                <?php if (!empty($p['imagen'])): ?>
                                                    <img src="img/<?= htmlspecialchars($p['imagen']) ?>" alt="" width="50">
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                                            <td>$<?= number_format($p['precio'], 0, ',', '.') ?></td>
                                            <td><?= (int)$p['stock'] ?></td>
                                            <td>
                                                <a href="editar_producto.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                                <a href="eliminar_producto.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar producto?');">Eliminar</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No hay productos aún</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ÚLTIMAS VENTAS -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>🧾 Últimas ventas</strong>
                        <a href="ventas.php" class="btn btn-sm btn-outline-secondary">Ver historial</a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Total</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($ultimasVentas): ?>
                                    <?php foreach ($ultimasVentas as $i => $v): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= htmlspecialchars($v['nombre'] ?? '—') ?></td>
                                            <td><?= $v['cantidad'] ?? 0 ?></td>
                                            <td>$<?= number_format($v['total'] ?? (($v['precio'] ?? 0) * ($v['cantidad'] ?? 0)), 0, ',', '.') ?></td>
                                            <td><?= $v['fecha'] ?? $v['created_at'] ?? '' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No hay ventas registradas</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <footer class="mt-4 text-center small-muted">
            Sistema de control de ventas - Juegos Vikingos
        </footer>
    </div>

    <!-- MODAL AGREGAR PRODUCTO -->
    <div class="modal fade" id="modalAgregarProducto" tabindex="-1" aria-labelledby="modalAgregarProductoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="../app/controllers/ProductoController.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Agregar Producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" class="form-control" required></div>
                        <div class="mb-3"><label>Descripción</label><textarea name="descripcion" class="form-control"></textarea></div>
                        <div class="mb-3"><label>Precio</label><input type="number" step="0.01" name="precio" class="form-control" required></div>
                        <div class="mb-3"><label>Stock</label><input type="number" name="stock" class="form-control" required></div>
                        <div class="mb-3"><label>Imagen</label><input type="file" name="imagen" accept="image/*" class="form-control"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL REGISTRAR VENTA -->
    <div class="modal fade" id="modalRegistrarVenta" tabindex="-1" aria-labelledby="modalRegistrarVentaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable"><!-- modal-xl para más ancho -->
            <div class="modal-content">
                <form action="../app/controllers/VentaController.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Registrar Venta</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body" style="max-height:75vh; overflow-y:auto;"> <!-- scroll vertical -->
                        <div class="mb-3">
                            <input type="text" id="buscarProducto" class="form-control" placeholder="Buscar producto...">
                        </div>
                        <div class="row g-2 mb-3" id="listaProductos">
                            <?php foreach ($productos as $p): ?>
                                <div class="col-3 producto-item" data-nombre="<?= strtolower($p['nombre']) ?>" data-stock="<?= $p['stock'] ?>" data-id="<?= $p['id'] ?>" data-precio="<?= $p['precio'] ?>">
                                    <div class="card h-100 text-center cursor-pointer" onclick="seleccionarProducto(this)">
                                        <?php if (!empty($p['imagen'])): ?>
                                            <img src="img/<?= htmlspecialchars($p['imagen']) ?>" class="card-img-top" style="height:100px; object-fit:contain;">
                                        <?php else: ?>
                                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height:100px; background:#f0f0f0;">—</div>
                                        <?php endif; ?>
                                        <div class="card-body p-2">
                                            <small><?= htmlspecialchars($p['nombre']) ?></small>
                                            <div>$<?= number_format($p['precio'], 0, ',', '.') ?></div>
                                            <div class="small text-muted">Stock: <?= $p['stock'] ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <input type="hidden" name="producto_id" id="producto_id" required>
                        <div class="mb-3">
                            <label>Cantidad</label>
                            <input type="number" name="cantidad" id="cantidad" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Precio Unitario</label>
                            <input type="number" step="0.01" name="precio" id="precio_unitario" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Tipo de Pago</label>
                            <select name="tipo_pago" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="debito">Débito</option>
                                <option value="credito">Crédito</option>
                            </select>
                        </div>

                        <div id="alertStock" class="alert alert-warning d-none">
                            ⚠️ ¡Atención! Stock bajo (10 o menos unidades disponibles).
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Registrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let stockActual = 0;

        function seleccionarProducto(elemento) {
            const card = elemento;
            const productoDiv = card.closest('.producto-item');
            const id = productoDiv.dataset.id;
            const precio = productoDiv.dataset.precio;
            stockActual = parseInt(productoDiv.dataset.stock);

            document.getElementById('producto_id').value = id;
            document.getElementById('precio_unitario').value = precio;

            document.querySelectorAll('.producto-item .card').forEach(c => c.classList.remove('seleccionado'));
            card.classList.add('seleccionado');

            const alertDiv = document.getElementById('alertStock');
            if (stockActual <= 10) alertDiv.classList.remove('d-none');
            else alertDiv.classList.add('d-none');
        }

        document.getElementById('buscarProducto').addEventListener('input', function() {
            const valor = this.value.toLowerCase();
            document.querySelectorAll('.producto-item').forEach(function(item) {
                item.style.display = item.dataset.nombre.includes(valor) ? 'block' : 'none';
            });
        });
    </script>
</body>

</html>