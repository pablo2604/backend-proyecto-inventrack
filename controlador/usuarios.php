<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../modelos/usuarios.php';

$conexion = conectar();
$usuarios = new Usuarios($conexion);

if(isset($_GET['control'])){
    $control = $_GET['control'];
    $vec = [];

    switch($control){
        // CONSULTAR
        case "consulta":
            $vec = $usuarios->consulta();
            break;

        // INSERTAR
        case "insertar":
            $json = file_get_contents("php://input");
            $params = json_decode($json)[0] ?? null;

            if(!$params || empty($params->nombre) || empty($params->correo) || empty($params->rol)){
                $vec = ["resultado"=>"ERROR","mensaje"=>"Todos los campos son obligatorios"];
                break;
            }

            $ok = $usuarios->insertar(trim($params->nombre), trim($params->correo), trim($params->rol));
            $vec = $ok ? ["resultado"=>"OK","mensaje"=>"Usuario insertado correctamente"]
                       : ["resultado"=>"ERROR","mensaje"=>"No se pudo insertar el usuario"];
            break;

        // EDITAR
        case "editar":
            $json = file_get_contents("php://input");
            $params = json_decode($json)[0] ?? null;

            if(!$params || !isset($params->id) || empty($params->nombre) || empty($params->correo) || empty($params->rol)){
                $vec = ["resultado"=>"ERROR","mensaje"=>"Datos incompletos para editar"];
                break;
            }

            $ok = $usuarios->editar(intval($params->id), trim($params->nombre), trim($params->correo), trim($params->rol));
            $vec = $ok ? ["resultado"=>"OK","mensaje"=>"Usuario editado correctamente"]
                       : ["resultado"=>"ERROR","mensaje"=>"No se pudo editar el usuario"];
            break;

        // ELIMINAR
        case "eliminar":
            if(isset($_GET['id'])){
                $id = intval($_GET['id']);
                $ok = $usuarios->eliminar($id);
                $vec = $ok ? ["resultado"=>"OK","mensaje"=>"Usuario eliminado correctamente"]
                           : ["resultado"=>"ERROR","mensaje"=>"No se pudo eliminar el usuario"];
            } else {
                $vec = ["resultado"=>"ERROR","mensaje"=>"No se recibió el id del usuario"];
            }
            break;

        // FILTRAR
        case "filtrar":
            $campo = $_GET['campo'] ?? 'nombre';
            $valor = $_GET['valor'] ?? '';
            $vec = $usuarios->filtrar($campo, $valor);
            break;

        default:
            $vec = ["resultado"=>"ERROR","mensaje"=>"Acción no válida"];
            break;
    }

    echo json_encode($vec);
} else {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
}
?>
