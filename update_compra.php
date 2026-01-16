<?php
// update_compra.php - VERSIÓN SIMPLIFICADA Y PROBADA
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";  
$password = "";      
$dbname = "tienda_robloxiana";

// Variables de BD
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Leer JSON
$input = json_decode(file_get_contents('php://input'), true);

// Validar ID
if (!isset($input['id']) || $input['id'] == '' || $input['id'] == 'null') {
    echo json_encode(['success' => false, 'message' => 'No ID provided']);
    exit;
}

$id = intval($input['id']);
$nombre = isset($input['nombre_cliente']) ? $input['nombre_cliente'] : '';
$email = isset($input['email_cliente']) ? $input['email_cliente'] : '';
$telefono = isset($input['telefono_cliente']) ? $input['telefono_cliente'] : '';
$direccion = isset($input['direccion_cliente']) ? $input['direccion_cliente'] : '';
$total = isset($input['total']) ? floatval($input['total']) : 0;
$estado = isset($input['estado']) ? $input['estado'] : 'pendiente';
$notas = isset($input['notas']) ? $input['notas'] : '';
$productos = isset($input['productos']) ? json_encode($input['productos']) : '[]';

// Escapar todo
$nombre = $conn->real_escape_string($nombre);
$email = $conn->real_escape_string($email);
$telefono = $conn->real_escape_string($telefono);
$direccion = $conn->real_escape_string($direccion);
$estado = $conn->real_escape_string($estado);
$notas = $conn->real_escape_string($notas);
$productos = $conn->real_escape_string($productos);

// Buscar usuario_id
$usuario_id = NULL;
$res = $conn->query("SELECT id FROM usuarios WHERE email = '$email'");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $usuario_id = $row['id'];
}

// SQL update
$sql = "UPDATE compras SET 
    usuario_id = " . ($usuario_id ? $usuario_id : "NULL") . ",
    nombre_cliente = '$nombre',
    email_cliente = '$email',
    telefono_cliente = '$telefono',
    direccion_cliente = '$direccion',
    productos_json = '$productos',
    total = $total,
    estado = '$estado',
    notas = '$notas'
    WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => "Compra #$id actualizada"]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error . ' | SQL: ' . $sql]);
}

$conn->close();
?>
