<?php
// test_db.php - Para probar la conexión a la base de datos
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
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        sendResponse(false, 'Error de conexión a la BD: ' . $conn->connect_error);
    }
    
    // Contar compras
    $result = $conn->query("SELECT COUNT(*) as total FROM compras");
    $row = $result->fetch_assoc();
    $total_compras = $row['total'];
    
    // Contar usuarios
    $result2 = $conn->query("SELECT COUNT(*) as total FROM usuarios");
    $row2 = $result2->fetch_assoc();
    $total_usuarios = $row2['total'];
    
    sendResponse(true, 'Conexión exitosa', [
        'tabla_compras' => $total_compras,
        'tabla_usuarios' => $total_usuarios,
        'servidor' => 'localhost',
        'base_datos' => $dbname,
        'php_version' => phpversion()
    ]);
    
    $conn->close();
    
} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage());
}
?>
