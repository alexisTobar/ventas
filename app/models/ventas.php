<?php
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/Producto.php';

class Venta
{
    public static function registrar($producto_id, $cantidad, $total, $tipo_pago = 'efectivo')
    {
        global $pdo;

        try {
            // Validar tipo de pago
            if (!in_array($tipo_pago, ['efectivo', 'debito', 'credito'])) {
                $tipo_pago = 'efectivo';
            }

            // Iniciar transacción
            $pdo->beginTransaction();

            // Registrar venta con tipo de pago
            $stmt = $pdo->prepare(
                "INSERT INTO ventas (producto_id, cantidad, total, tipo_pago, fecha) VALUES (?, ?, ?, ?, NOW())"
            );
            $stmt->execute([$producto_id, $cantidad, $total, $tipo_pago]);

            // Actualizar stock del producto
            $stmt2 = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmt2->execute([$cantidad, $producto_id]);

            // Confirmar transacción
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack(); // revertir si falla algo
            error_log("Error al registrar venta: " . $e->getMessage());
            return false;
        }
    }

    public static function obtenerTodas()
    {
        global $pdo;
        $stmt = $pdo->query(
            "SELECT v.*, p.nombre FROM ventas v 
             JOIN productos p ON v.producto_id = p.id 
             ORDER BY v.fecha DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerPorFecha($fecha)
    {
        global $pdo;
        $stmt = $pdo->prepare(
            "SELECT v.*, p.nombre 
         FROM ventas v 
         JOIN productos p ON v.producto_id = p.id 
         WHERE v.fecha BETWEEN ? AND ? 
         ORDER BY v.fecha DESC, v.id DESC"
        );

        $inicio = $fecha . ' 00:00:00';
        $fin    = $fecha . ' 23:59:59';

        $stmt->execute([$inicio, $fin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
