<?php
class Venta {
    private $conn;
    private $table_name = "ventas";

    public $id;
    public $sucursal_id;
    public $producto_id;
    public $cantidad;
    public $total;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. CREATE: Registrar una nueva venta (Pedido)
    public function registrarPedido() {
        // Lógica de Negocio: Buscamos primero el precio del producto de forma interna para calcular el total seguro
        $queryPrecio = "SELECT precio FROM productos WHERE id = :producto_id LIMIT 1";
        $queryInsert = "INSERT INTO " . $this->table_name . " (sucursal_id, producto_id, cantidad, total) VALUES (:sucursal_id, :producto_id, :cantidad, :total)";
        
        try {
            $stmtPrecio = $this->conn->prepare($queryPrecio);
            $stmtPrecio->bindParam(":producto_id", $this->producto_id);
            $stmtPrecio->execute();
            $row = $stmtPrecio->fetch(PDO::FETCH_ASSOC);
            
            if (!$row) return false; // El producto no existe

            // Cálculo automatizado del total en el servidor (Incorruptible desde el cliente)
            $this->total = $row['precio'] * (int)$this->cantidad;

            // Inserción transaccional de la venta
            $stmtInsert = $this->conn->prepare($queryInsert);
            $stmtInsert->bindParam(":sucursal_id", $this->sucursal_id);
            $stmtInsert->bindParam(":producto_id", $this->producto_id);
            $stmtInsert->bindParam(":cantidad", $this->cantidad);
            $stmtInsert->bindParam(":total", $this->total);

            return $stmtInsert->execute();
        } catch (PDOException $e) {
            error_log("Error al registrar venta: " . $e->getMessage());
            return false;
        } finally {
            $stmtPrecio = null;
            $stmtInsert = null;
        }
    }

    // 2. READ: Obtener historial de solicitudes/ventas con cruce de datos (JOIN)
    public function listarVentas() {
        $query = "SELECT v.id, s.nombre AS sucursal, p.nombre AS producto, v.cantidad, v.total, v.fecha_pedido 
                  FROM " . $this->table_name . " v
                  INNER JOIN sucursales s ON v.sucursal_id = s.id
                  INNER JOIN productos p ON v.producto_id = p.id
                  ORDER BY v.fecha_pedido DESC";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Error al listar ventas: " . $e->getMessage());
            return null;
        }
    }
}
?>