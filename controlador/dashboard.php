<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../modelos/clientes.php';

$conexion = conectar();
$clientes = new Clientes($conexion);

if (isset($_GET['control'])) {
    $control = $_GET['control'];
    $respuesta = [];

    if ($control == "consulta") {
        $respuesta = $clientes->consulta();
    } elseif ($control == "insertar") {
        $data = json_decode(file_get_contents("php://input"), true);
        $respuesta = $clientes->insertar($data);
    } elseif ($control == "editar") {
        $data = json_decode(file_get_contents("php://input"), true);
        $respuesta = $clientes->editar($data);
    } elseif ($control == "eliminar") {
        $id = $_GET['id'] ?? null;
        $respuesta = $clientes->eliminar($id);
    } elseif ($control == "contar") {
        $respuesta = $clientes->contar();
    }

    echo json_encode($respuesta);
}
