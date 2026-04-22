<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Generar folio único
    $folio = 'POS-' . date('YmdHis') . '-' . rand(100, 999);
    
    $conn->begin_transaction();
    
    try {
        // Insertar venta
        $sql = "INSERT INTO ventas (folio, usuario_id, cliente_nombre, cliente_celular, subtotal, descuento, total, metodo_pago, monto_recibido, cambio) 
                VALUES ('$folio', {$data['usuario_id']}, '{$data['cliente_nombre']}', '{$data['cliente_celular']}', {$data['subtotal']}, {$data['descuento']}, {$data['total']}, '{$data['metodo_pago']}', {$data['monto_recibido']}, {$data['cambio']})";
        
        $conn->query($sql);
        $venta_id = $conn->insert_id;
        
        // Insertar detalles y actualizar stock
        foreach($data['items'] as $item) {
            // Insertar detalle
            $sql_detalle = "INSERT INTO venta_detalles (venta_id, producto_id, cantidad, precio_unitario, descuento_item, subtotal) 
                            VALUES ($venta_id, {$item['producto_id']}, {$item['cantidad']}, {$item['precio']}, {$item['descuento']}, {$item['subtotal']})";
            $conn->query($sql_detalle);
            
            // Obtener stock anterior
            $sql_stock = "SELECT stock FROM productos WHERE id = {$item['producto_id']}";
            $result = $conn->query($sql_stock);
            $stock_anterior = $result->fetch_assoc()['stock'];
            $stock_nuevo = $stock_anterior - $item['cantidad'];
            
            // Actualizar stock
            $sql_update = "UPDATE productos SET stock = $stock_nuevo WHERE id = {$item['producto_id']}";
            $conn->query($sql_update);
            
            // Registrar movimiento
            $sql_movimiento = "INSERT INTO movimientos_stock (producto_id, tipo, cantidad, stock_anterior, stock_nuevo, motivo, usuario_id) 
                              VALUES ({$item['producto_id']}, 'salida', {$item['cantidad']}, $stock_anterior, $stock_nuevo, 'Venta #$folio', {$data['usuario_id']})";
            $conn->query($sql_movimiento);
        }
        
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Venta registrada exitosamente',
            'folio' => $folio,
            'venta_id' => $venta_id
        ]);
        
    } catch(Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Obtener ventas
    $sql = "SELECT v.*, u.nombre as cajero_nombre 
            FROM ventas v 
            LEFT JOIN usuarios u ON v.usuario_id = u.id 
            ORDER BY v.fecha DESC 
            LIMIT 100";
    
    $result = $conn->query($sql);
    $ventas = [];
    
    while($row = $result->fetch_assoc()) {
        $ventas[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $ventas]);
}
?>