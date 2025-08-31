<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header("Content-Type: application/json");

require_once "../conexion.php";
require_once "../modelos/widgets.php";

$conexion = conectar();
$widgets = new Widgets($conexion);

if(isset($_GET['control'])){
    $control = $_GET['control'];
    $res = [];

    switch($control){
        case "consulta":
            $res = $widgets->consulta();
            break;

        case "insertar":
            $json = file_get_contents("php://input");
            $params = json_decode($json);
            $ok = $widgets->insertar($params->nombre, $params->tipo);
            $res = $ok ? ["mensaje"=>"Widget insertado correctamente"] : ["mensaje"=>"Error al insertar"];
            break;

        case "editar":
            $json = file_get_contents("php://input");
            $params = json_decode($json);
            $ok = $widgets->editar($params->id, $params->nombre, $params->tipo);
            $res = $ok ? ["mensaje"=>"Widget editado correctamente"] : ["mensaje"=>"Error al editar"];
            break;

        case "eliminar":
            $id = intval($_GET['id']);
            $ok = $widgets->eliminar($id);
            $res = $ok ? ["mensaje"=>"Widget eliminado correctamente"] : ["mensaje"=>"Error al eliminar"];
            break;

        default:
            $res = ["mensaje"=>"Acción no válida"];
            break;
    }

    echo json_encode($res);
} else {
    echo json_encode(["mensaje"=>"Parámetro 'control' no recibido"]);
}
