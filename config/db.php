<?php
// C:\xampp\htdocs\pos\config/db.php

$dsn = 'mysql:host=localhost;dbname=pos_db;charset=utf8mb4';
$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, 'root', '', $opciones); // XAMPP por defecto no tiene password
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Sin conexión a BD']);
    exit;
}