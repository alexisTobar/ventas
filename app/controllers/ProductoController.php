<?php
require_once __DIR__ . '/../models/Producto.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $carpeta = __DIR__ . '/../../public/img/';
        $nombreOriginal = basename($_FILES['imagen']['name']);
        $nombreSeguro = preg_replace("/[^A-Za-z0-9._-]/", "_", $nombreOriginal);
        $nombreArchivo = time() . "_" . $nombreSeguro;
        $rutaDestino = $carpeta . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            $imagen = $nombreArchivo;
        }
    }

    Producto::agregar($nombre, $descripcion, $precio, $stock, $imagen);
    header("Location: ../../public/producto.php?msg=producto_agregado");
    exit;
}
