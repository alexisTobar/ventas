<?php
require_once __DIR__ . '/../app/models/Producto.php';
$id = $_GET['id'] ?? null;
if (!$id) die("Producto no encontrado.");

$producto = Producto::obtenerPorId($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $imagen = $producto['imagen'];
    if (!empty($_FILES['imagen']['name'])) {
        $carpeta = __DIR__ . '/img/';
        $nombreSeguro = preg_replace("/[^A-Za-z0-9._-]/", "_", basename($_FILES['imagen']['name']));
        $nombreArchivo = time() . "_" . $nombreSeguro;
        $rutaDestino = $carpeta . $nombreArchivo;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            $imagen = $nombreArchivo;
        }
    }

    Producto::editar($id, $nombre, $descripcion, $precio, $stock, $imagen);
    header("Location: producto.php?msg=editado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h3>Editar producto</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Precio</label>
                <input type="number" step="0.01" name="precio" class="form-control" value="<?= $producto['precio'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= $producto['stock'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Imagen actual</label><br>
                <?php if ($producto['imagen']): ?>
                    <img src="img/<?= htmlspecialchars($producto['imagen']) ?>" width="80" class="mb-2"><br>
                <?php endif; ?>
                <input type="file" name="imagen" class="form-control">
            </div>
            <button class="btn btn-primary">Guardar cambios</button>
            <a href="producto.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>

</html>