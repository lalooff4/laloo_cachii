<?php
// get_compras.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$servername = "localhost";
$username = "root";  
$password = "";      
$dbname = "tienda_robloxiana";

error_reporting(E_ALL);
ini_set('display_errors', 1);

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
    
    $sql = "SELECT c.*, u.nombre as usuario_nombre 
            FROM compras c 
            LEFT JOIN usuarios u ON c.usuario_id = u.id 
            ORDER BY c.fecha_compra DESC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        sendResponse(false, 'Error en consulta: ' . $conn->error);
    }
    
    $compras = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // ERROR CORREGIDO: Paréntesis faltante arreglado
            $productos = json_decode($row['productos_json'], true);
            $fecha = date('d/m/Y H:i', strtotime($row['fecha_compra']));
            
            $cantidadProductos = 0;
            if (is_array($productos)) {
                foreach ($productos as $producto) {
                    $cantidadProductos += isset($producto['quantity']) ? $producto['quantity'] : 1;
                }
            }
            
            $compras[] = [
                'id' => $row['id'],
                'nombre_cliente' => $row['nombre_cliente'],
                'email_cliente' => $row['email_cliente'],
                'telefono_cliente' => $row['telefono_cliente'],
                'direccion_cliente' => $row['direccion_cliente'],
                'productos' => $productos ?: [],
                'total' => $row['total'],
                'estado' => $row['estado'],
                'notas' => $row['notas'],
                'fecha_formateada' => $fecha,
                'fecha_compra' => $row['fecha_compra'],
                'cantidad_productos' => $cantidadProductos
            ];
        }
    }
    
    sendResponse(true, 'Compras obtenidas correctamente', $compras);
    $conn->close();
    
} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage());
}
?>
