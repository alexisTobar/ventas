<?php
require_once __DIR__ . '/../app/models/Producto.php';

if (isset($_GET['id'])) {
    $resultado = Producto::eliminar($_GET['id']);

    if ($resultado === true) {
        header("Location: producto.php?msg=Producto eliminado correctamente");
    } elseif (is_string($resultado)) {
        // Mensaje personalizado (como el de restricción)
        header("Location: producto.php?msg=" . urlencode($resultado));
    } else {
        header("Location: producto.php?msg=Error al eliminar el producto");
    }
    exit;
}
