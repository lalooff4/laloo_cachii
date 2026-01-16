<?php
// delete_compra.php - EN LA RAIZ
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
    
    if (!$input || !isset($input['id'])) {
        sendResponse(false, 'ID de compra no proporcionado');
    }
    
    // Conexión a BD
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        sendResponse(false, 'Error de conexión: ' . $conn->connect_error);
    }
    
    $compra_id = intval($input['id']);
    
    // Verificar si existe
    $check = $conn->query("SELECT id FROM compras WHERE id = $compra_id");
    if (!$check || $check->num_rows === 0) {
        sendResponse(false, "Compra #$compra_id no existe");
    }
    
    // Eliminar compra
    $stmt = $conn->prepare("DELETE FROM compras WHERE id = ?");
    if (!$stmt) {
        sendResponse(false, "Error preparando delete: " . $conn->error);
    }
    
    $stmt->bind_param("i", $compra_id);
    
    if ($stmt->execute()) {
        sendResponse(true, "Compra #$compra_id eliminada exitosamente", ['id' => $compra_id]);
    } else {
        sendResponse(false, "Error al eliminar: " . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    sendResponse(false, 'Excepción: ' . $e->getMessage());
}
?>
