<?php
// C:\xampp\htdocs\pos\api\productos.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // necesario para React Native

require_once '../config/db.php';

try {
    $stmt = $pdo->query("
        SELECT id, codigo, nombre, precio_venta, stock, categoria_id
        FROM productos
        WHERE activo = 1 AND stock > 0
        ORDER BY nombre ASC
    ");
    
    $productos = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $productos
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener productos'
    ]);
}
?>