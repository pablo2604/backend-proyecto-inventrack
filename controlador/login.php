<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

// Conexión a la base de datos
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../modelos/login.php';

$conexion = conectar(); // función que retorna mysqli
$login = new Login($conexion);

// Leer datos del POST
$datos = json_decode(file_get_contents("php://input"), true);
$correo = $datos['correo'] ?? '';
$password = $datos['password'] ?? '';

if ($correo && $password) {
    $respuesta = $login->autenticar($correo, $password);
    echo json_encode($respuesta);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Faltan datos"
    ]);
}
