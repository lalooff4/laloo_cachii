<?php
// test_update.php - Para probar el UPDATE directamente
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";  
$password = "";      
$dbname = "tienda_robloxiana";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['error' => 'Conexión fallida: ' . $conn->connect_error]);
    exit;
}

// Obtener la primera compra
$result = $conn->query("SELECT * FROM compras LIMIT 1");
if ($result->num_rows == 0) {
    echo json_encode(['error' => 'No hay compras para probar']);
    exit;
}

$compra = $result->fetch_assoc();
$compra_id = $compra['id'];

echo json_encode([
    'mensaje' => 'Compra encontrada',
    'id' => $compra_id,
    'nombre_actual' => $compra['nombre_cliente'],
    'estado_actual' => $compra['estado']
]);

// Intentar actualizar
$sql = "UPDATE compras SET nombre_cliente = 'TEST UPDATE' WHERE id = $compra_id";
if ($conn->query($sql)) {
    echo json_encode(['exito' => 'UPDATE ejecutado', 'affected_rows' => $conn->affected_rows]);
} else {
    echo json_encode(['error' => 'Error en UPDATE: ' . $conn->error]);
}

$conn->close();
?>
