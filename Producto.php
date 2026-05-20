<?php
class Producto {
    private $conn;
    private $table_name = "productos";

    public $id;
    public $nombre;
    public $descripcion;
    public $precio;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. CREATE: Insertar nuevo producto al catálogo
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (nombre, descripcion, precio) VALUES (:nombre, :descripcion, :precio)";
        try {
            $stmt = $this->conn->prepare($query);
            
            // Sanitización estricta de variables de entrada
            $this->nombre = htmlspecialchars(strip_tags($this->nombre));
            $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
            $this->precio = (int)$this->precio;

            $stmt->bindParam(":nombre", $this->nombre);
            $stmt->bindParam(":descripcion", $this->descripcion);
            $stmt->bindParam(":precio", $this->precio);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en CREATE Producto: " . $e->getMessage());
            return false;
        } finally {
            $stmt = null; // Liberación de recursos de red obligatoria
        }
    }

    // 2. READ: Leer todos los productos vigentes
    public function read() {
        $query = "SELECT id, nombre, descripcion, precio FROM " . $this->table_name . " ORDER BY id DESC";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Error en READ Productos: " . $e->getMessage());
            return null;
        }
    }

    // 3. UPDATE: Actualizar datos de un producto (ej. cambio de precio)
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nombre = :nombre, descripcion = :descripcion, precio = :precio WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($query);

            $this->id = (int)$this->id;
            $this->nombre = htmlspecialchars(strip_tags($this->nombre));
            $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
            $this->precio = (int)$this->precio;

            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":nombre", $this->nombre);
            $stmt->bindParam(":descripcion", $this->descripcion);
            $stmt->bindParam(":precio", $this->precio);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UPDATE Producto: " . $e->getMessage());
            return false;
        } finally {
            $stmt = null;
        }
    }

    // 4. DELETE: Eliminar un producto del menú
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($query);
            $this->id = (int)$this->id;
            $stmt->bindParam(":id", $this->id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en DELETE Producto: " . $e->getMessage());
            return false;
        } finally {
            $stmt = null;
        }
    }
}
?>