<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . '/../conexion.php';

$conexion = conectar();

if (!isset($_GET['control'])) {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
    exit;
}

$control = $_GET['control'];

switch($control){
    case "consulta":
        $sql = "SELECT * FROM clientes ORDER BY id_cliente ASC";
        $res = $conexion->query($sql);
        $data = [];
        while($row = $res->fetch_assoc()) { $data[] = $row; }
        echo json_encode($data);
        break;

    case "insertar":
        $json = file_get_contents('php://input');
        $params = json_decode($json)[0] ?? null;
        if(!$params || empty($params->nombre)){
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Nombre obligatorio"]);
            break;
        }
        $stmt = $conexion->prepare("INSERT INTO clientes(nombre,email,telefono,direccion) VALUES(?,?,?,?)");
        $stmt->bind_param("ssss",$params->nombre,$params->email,$params->telefono,$params->direccion);
        $ok = $stmt->execute();
        echo json_encode($ok ? ["resultado"=>"OK","mensaje"=>"Cliente insertado"] : ["resultado"=>"ERROR","mensaje"=>"No se pudo insertar"]);
        break;

    case "editar":
        $json = file_get_contents('php://input');
        $params = json_decode($json)[0] ?? null;
        if(!$params || !isset($params->id_cliente)){
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Datos incompletos"]);
            break;
        }
        $stmt = $conexion->prepare("UPDATE clientes SET nombre=?, email=?, telefono=?, direccion=? WHERE id_cliente=?");
        $stmt->bind_param("ssssi",$params->nombre,$params->email,$params->telefono,$params->direccion,$params->id_cliente);
        $ok = $stmt->execute();
        echo json_encode($ok ? ["resultado"=>"OK","mensaje"=>"Cliente actualizado"] : ["resultado"=>"ERROR","mensaje"=>"No se pudo actualizar"]);
        break;

    case "eliminar":
        if(!isset($_GET['id'])){
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"ID no recibido"]);
            break;
        }
        $id = intval($_GET['id']);
        $stmt = $conexion->prepare("DELETE FROM clientes WHERE id_cliente=?");
        $stmt->bind_param("i",$id);
        $ok = $stmt->execute();
        echo json_encode($ok ? ["resultado"=>"OK","mensaje"=>"Cliente eliminado"] : ["resultado"=>"ERROR","mensaje"=>"No se pudo eliminar"]);
        break;

    default:
        echo json_encode(["resultado"=>"ERROR","mensaje"=>"Acción no válida"]);
        break;
}
?>
