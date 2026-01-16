<?php
// create_compra.php - EN LA RAIZ
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";  
$password = "";      
$dbname = "tienda_robloxiana";

function sendResponse($success, $message, $data = []) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}

try {
    // Leer datos JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendResponse(false, 'No se recibieron datos JSON');
    }
    
    // Mapear datos - checkout.html envía {customer: {...}, items: [...], total: ...}
    $customer = $input['customer'] ?? [];
    $items = $input['items'] ?? [];
    $total = floatval($input['total'] ?? 0);
    
    // Extraer datos del cliente
    $nombre = $customer['name'] ?? '';
    $email = $customer['email'] ?? '';
    $telefono = $customer['phone'] ?? '';
    $direccion = $customer['address'] ?? '';
    
    // También soportar estructura de Proyectodinamita.php {nombre_cliente: ..., email_cliente: ...}
    if (!$nombre && !empty($input['nombre_cliente'])) {
        $nombre = $input['nombre_cliente'];
    }
    if (!$email && !empty($input['email_cliente'])) {
        $email = $input['email_cliente'];
    }
    if (!$telefono && !empty($input['telefono_cliente'])) {
        $telefono = $input['telefono_cliente'];
    }
    if (!$direccion && !empty($input['direccion_cliente'])) {
        $direccion = $input['direccion_cliente'];
    }
    
    // Validar
    if (empty($nombre) || empty($email)) {
        sendResponse(false, 'Nombre y email son requeridos');
    }
    
    // Conexión
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        sendResponse(false, 'Error BD: ' . $conn->connect_error);
    }
    
    // Obtener estado y notas (puede venir de Proyectodinamita.php)
    $estado = $input['estado'] ?? 'pendiente';
    $notas = $input['notas'] ?? '';
    
    // Convertir productos/items a JSON
    $productos = !empty($items) ? $items : ($input['productos'] ?? []);
    $productos_json = json_encode($productos);
    if ($productos_json === false) {
        $productos_json = '[]';
    }
    
    // Buscar o crear usuario
    $usuario_id = null;
    $email_escaped = $conn->real_escape_string($email);
    $user_check = $conn->query("SELECT id FROM usuarios WHERE email = '$email_escaped' LIMIT 1");
    
    if ($user_check && $user_check->num_rows > 0) {
        $user_row = $user_check->fetch_assoc();
        $usuario_id = $user_row['id'];
    } else {
        // Crear usuario con prepared statement
        $user_stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, telefono, direccion) VALUES (?, ?, ?, ?)");
        if (!$user_stmt) {
            sendResponse(false, 'Error preparando insert usuario: ' . $conn->error);
        }
        
        $user_stmt->bind_param("ssss", $nombre, $email, $telefono, $direccion);
        
        if (!$user_stmt->execute()) {
            sendResponse(false, 'Error al crear usuario: ' . $user_stmt->error);
        }
        
        $usuario_id = $conn->insert_id;
        $user_stmt->close();
    }
    
    // Insertar compra con prepared statement
    $stmt = $conn->prepare("INSERT INTO compras (usuario_id, nombre_cliente, email_cliente, telefono_cliente, direccion_cliente, productos_json, total, estado, notas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        sendResponse(false, 'Error preparando insert compra: ' . $conn->error);
    }
    
    // bind_param: i(usuario_id), s(nombre_cliente), s(email_cliente), s(telefono_cliente), s(direccion_cliente), s(productos_json), d(total), s(estado), s(notas)
    $stmt->bind_param("isssssdss", $usuario_id, $nombre, $email, $telefono, $direccion, $productos_json, $total, $estado, $notas);
    
    if ($stmt->execute()) {
        $compra_id = $conn->insert_id;
        sendResponse(true, "Compra creada #$compra_id", ['id' => $compra_id]);
    } else {
        sendResponse(false, "Error en insert: " . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    sendResponse(false, 'Excepción: ' . $e->getMessage());
}
?>
?>
