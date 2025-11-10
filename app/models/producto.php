<?php
require_once __DIR__ . '/../../config/conexion.php';

class Producto
{
    public static function obtenerTodos()
    {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function agregar($nombre, $descripcion, $precio, $stock, $imagen)
    {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $imagen]);
    }

    public static function actualizarStock($id, $cantidadVendida)
    {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$cantidadVendida, $id]);
    }

    public static function obtenerPorId($id)
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function eliminar($id)
    {
        global $pdo;
        try {
            $sql = "DELETE FROM productos WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                // Error de clave foránea
                return "No se puede eliminar este producto porque tiene ventas registradas.";
            }
            throw $e;
        }
    }



    public static function editar($id, $nombre, $descripcion, $precio, $stock, $imagen)
    {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, imagen=? WHERE id=?");
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $imagen, $id]);
    }
}
