<?php
require_once __DIR__ . '/../app/models/Producto.php';
$productos = Producto::obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Inventario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-4">
    <h2>📦 Inventario de Productos</h2>
    <a href="agregar_producto.php" class="btn btn-success mb-3">➕ Agregar Producto</a>
    <a href="index.php" class="btn btn-secondary mb-3">🏠 Volver</a>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Imagen</th>
          <th>Nombre</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($productos as $p): ?>
          <tr>
            <td>
              <?php if ($p['imagen']): ?>
                <img src="img/<?= htmlspecialchars($p['imagen']) ?>" width="60">
              <?php else: ?>
                <span class="text-muted">Sin imagen</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td>$<?= number_format($p['precio'], 0, ',', '.') ?></td>
            <td><?= $p['stock'] ?></td>
            <td>
              <a href="editar_producto.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
              <a href="eliminar_producto.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este producto?');">🗑️ Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>

</html>