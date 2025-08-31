<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../modelos/proveedores.php';

$conexion = conectar();
$proveedores = new Proveedores($conexion);

if(isset($_GET['control'])){
    $control = $_GET['control'];
    $vec = [];

    switch($control){
        // CONSULTAR todos los proveedores
        case "consulta":
            $vec = $proveedores->consulta();
            break;

        // INSERTAR proveedor
        case "insertar":
            $json = file_get_contents("php://input");
            $params = json_decode($json)[0] ?? null;

            if(!$params || empty($params->nombre) || empty($params->contactos) || empty($params->direccion)){
                $vec = ["resultado"=>"ERROR","mensaje"=>"Datos incompletos"];
                break;
            }

            $ok = $proveedores->insertar(
                $params->nombre,
                $params->contactos,
                $params->direccion
            );

            $vec = $ok ? ["resultado"=>"OK","mensaje"=>"Proveedor registrado correctamente"]
                       : ["resultado"=>"ERROR","mensaje"=>"No se pudo registrar el proveedor"];
            break;

        // EDITAR proveedor
        case "editar":
            $json = file_get_contents("php://input");
            $params = json_decode($json)[0] ?? null;

            if(!$params || !isset($params->id) || empty($params->nombre) || empty($params->contactos) || empty($params->direccion)){
                $vec = ["resultado"=>"ERROR","mensaje"=>"Datos incompletos para editar"];
                break;
            }

            $ok = $proveedores->editar(
                intval($params->id),
                $params->nombre,
                $params->contactos,
                $params->direccion
            );

            $vec = $ok ? ["resultado"=>"OK","mensaje"=>"Proveedor editado correctamente"]
                       : ["resultado"=>"ERROR","mensaje"=>"No se pudo editar el proveedor"];
            break;

        // ELIMINAR proveedor
        case "eliminar":
            if(isset($_GET['id'])){
                $id = intval($_GET['id']);
                $ok = $proveedores->eliminar($id);
                $vec = $ok ? ["resultado"=>"OK","mensaje"=>"Proveedor eliminado correctamente"]
                           : ["resultado"=>"ERROR","mensaje"=>"No se pudo eliminar el proveedor"];
            } else {
                $vec = ["resultado"=>"ERROR","mensaje"=>"No se recibió el id del proveedor"];
            }
            break;

        // FILTRAR proveedores
        case "filtrar":
            $nombre = $_GET['nombre'] ?? '';
            $vec = $proveedores->filtrar($nombre);
            break;

        default:
            $vec = ["resultado"=>"ERROR","mensaje"=>"Acción no válida"];
            break;
    }

    echo json_encode($vec);

} else {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
}
