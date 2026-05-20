<?php
require_once 'Database.php';
require_once 'Producto.php';
require_once 'Venta.php';

// 1. Inicializamos la conexión a MySQL
$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "=== TEST 1: CONEXIÓN EXITOSA A MYSQL ===\n";

    // 2. INSTANCIACIÓN Y PRUEBA DEL ASPECTO 2: GESTIÓN DE PRODUCTOS (CRUD)
    $producto = new Producto($db);
    
    // Asignación de datos para la creación (C)
    $producto->nombre = "Hamburguesa Suprema Hambrienta";
    $producto->descripcion = "Doble carne, queso cheddar, tocino y salsa de la casa.";
    $producto->precio = 6500;

    if ($producto->create()) {
        echo "Éxito: Producto guardado en el menú correctamente.\n";
    }

    // 3. INSTANCIACIÓN Y PRUEBA DEL ASPECTO 3: GESTIÓN DE VENTAS (PEDIDOS)
    $venta = new Venta($db);
    
    // Simulamos que el cliente pide 3 hamburguesas desde la sucursal 1 (Carro Central)
    $venta->sucursal_id = 1; // Carro Central
    $venta->producto_id = 1; // ID de la hamburguesa recién creada
    $venta->cantidad = 3;

    if ($venta->registrarPedido()) {
        echo "Éxito: Pedido transaccionado y calculado. Total: $" . $venta->total . "\n";
    }

    // 4. LECTURA COMPLETA (R) DEL HISTORIAL DE VENTAS CON JOIN
    echo "\n=== HISTORIAL DE SOLICITUDES DE COMPRA ===\n";
    $stmt = $venta->listarVentas();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id'] . " | Sucursal: " . $row['sucursal'] . " | Producto: " . $row['producto'] . " | Cantidad: " . $row['cantidad'] . " | Total Pasarela: $" . $row['total'] . " | Fecha: " . $row['fecha_pedido'] . "\n";
    }
} else {
    echo "Error crítico: El Backend no pudo conectarse con el motor MySQL.";
}
?>