<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . "/../conexion.php";
require_once __DIR__ . "/../modelos/stock_historico.php";

$conexion = conectar();
$stock = new StockHistorico($conexion);

if (!isset($_GET['control'])) {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
    exit;
}

$control = $_GET['control'];
$respuesta = [];

switch($control) {
    case "consulta":
        $respuesta = $stock->consultar();
        break;

    case "insertar":
        $json = file_get_contents("php://input");
        $params = json_decode($json)[0] ?? null;
        if (!$params) {
            $respuesta = ["resultado"=>"ERROR","mensaje"=>"Datos incompletos"];
            break;
        }
        $ok = $stock->insertar(
            $params->id_producto,
            $params->cantidad_anterior,
            $params->cantidad_nueva,
            $params->tipo_movimiento,
            $params->fecha
        );
        $respuesta = $ok ? ["resultado"=>"OK","mensaje"=>"Movimiento insertado"]
                         : ["resultado"=>"ERROR","mensaje"=>"No se pudo insertar"];
        break;

    case "editar":
        $json = file_get_contents("php://input");
        $params = json_decode($json)[0] ?? null;
        if (!$params || !isset($params->id_stock)) {
            $respuesta = ["resultado"=>"ERROR","mensaje"=>"Datos incompletos"];
            break;
        }
        $ok = $stock->editar(
            $params->id_stock,
            $params->id_producto,
            $params->cantidad_anterior,
            $params->cantidad_nueva,
            $params->tipo_movimiento,
            $params->fecha
        );
        $respuesta = $ok ? ["resultado"=>"OK","mensaje"=>"Movimiento actualizado"]
                         : ["resultado"=>"ERROR","mensaje"=>"No se pudo actualizar"];
        break;

    case "eliminar":
        if (!isset($_GET['id_stock'])) {
            $respuesta = ["resultado"=>"ERROR","mensaje"=>"ID no recibido"];
            break;
        }
        $ok = $stock->eliminar($_GET['id_stock']);
        $respuesta = $ok ? ["resultado"=>"OK","mensaje"=>"Movimiento eliminado"]
                         : ["resultado"=>"ERROR","mensaje"=>"No se pudo eliminar"];
        break;

    case "filtrar":
        if (!isset($_GET['id_producto'])) {
            $respuesta = [];
            break;
        }
        $respuesta = $stock->filtrar($_GET['id_producto']);
        break;

    default:
        $respuesta = ["resultado"=>"ERROR","mensaje"=>"Acción no válida"];
        break;
}

echo json_encode($respuesta);
