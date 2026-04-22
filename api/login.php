<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $usuario = $conn->real_escape_string($data['usuario']);
    $password = $data['password'];
    
    // Buscar usuario
    $sql = "SELECT id, nombre, usuario, password, rol FROM usuarios WHERE usuario = '$usuario' AND activo = 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verificar password (bcrypt)
        if (password_verify($password, $user['password'])) {
            // Generar token simple
            $token = bin2hex(random_bytes(32));
            
            echo json_encode([
                'success' => true,
                'message' => 'Login exitoso',
                'user' => [
                    'id' => $user['id'],
                    'nombre' => $user['nombre'],
                    'usuario' => $user['usuario'],
                    'rol' => $user['rol']
                ],
                'token' => $token
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Contraseña incorrecta']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?>