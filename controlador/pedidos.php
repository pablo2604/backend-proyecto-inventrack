<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . '/../conexion.php';
$conexion = conectar();

if(isset($_GET['control'])){
    $control = $_GET['control'];

    switch($control){

        // CONSULTAR pedidos con nombre del cliente
        case "consulta":
            $res = $conexion->query("
                SELECT p.id_pedido, p.id_cliente, p.fecha, p.total, p.estado, c.nombre AS cliente_nombre
                FROM pedidos p
                LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
                WHERE p.eliminado IS NULL OR p.eliminado=0
                ORDER BY p.fecha DESC
            ");
            $pedidos = $res->fetch_all(MYSQLI_ASSOC);
            echo json_encode($pedidos);
            break;

        // INSERTAR nuevo pedido
        case "insertar":
            $json = file_get_contents("php://input");
            $data = json_decode($json, true);

            $id_cliente = intval($data['id_cliente'] ?? 0);
            $fecha = $conexion->real_escape_string($data['fecha'] ?? date('Y-m-d H:i:s'));
            $total = floatval($data['total'] ?? 0);
            $productos = $conexion->real_escape_string(json_encode($data['productos'] ?? []));

            if($id_cliente === 0 || empty($data['productos'])){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"Datos incompletos"]);
                exit;
            }

            $sql = "INSERT INTO pedidos(id_cliente, fecha, total, productos, estado, eliminado) 
                    VALUES ($id_cliente, '$fecha', $total, '$productos', 'Pendiente', 0)";
            $ok = $conexion->query($sql);

            echo json_encode($ok ? ["resultado"=>"OK","id_pedido"=>$conexion->insert_id] : ["resultado"=>"ERROR","mensaje"=>$conexion->error]);
            break;

        // EDITAR pedido (solo estado)
        case "editar":
            $json = file_get_contents("php://input");
            $data = json_decode($json, true);

            $id = intval($data['id_pedido'] ?? 0);
            $estado = $conexion->real_escape_string($data['estado'] ?? 'Pendiente');

            if(!$id){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"ID requerido"]);
                exit;
            }

            $sql = "UPDATE pedidos SET estado='$estado' WHERE id_pedido=$id";
            $ok = $conexion->query($sql);
            echo json_encode($ok ? ["resultado"=>"OK"] : ["resultado"=>"ERROR","mensaje"=>$conexion->error]);
            break;

        // ELIMINAR pedido (lógica)
        case "eliminar":
            $id = intval($_GET['id'] ?? 0);
            if(!$id){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"ID requerido"]);
                exit;
            }
            $sql = "UPDATE pedidos SET eliminado=1 WHERE id_pedido=$id";
            $ok = $conexion->query($sql);
            echo json_encode($ok ? ["resultado"=>"OK"] : ["resultado"=>"ERROR","mensaje"=>$conexion->error]);
            break;

        default:
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Acción no válida"]);
            break;
    }
} else {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
}
?>
