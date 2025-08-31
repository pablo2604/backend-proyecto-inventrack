<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . "/../conexion.php";

$conexion = conectar();

// Función para ejecutar consultas seguras
function ejecutar($sql, $params = []) {
    global $conexion;
    $stmt = $conexion->prepare($sql);
    if($params) {
        $types = str_repeat("s", count($params));
        $stmt->bind_param($types, ...$params);
    }
    return $stmt->execute() ? $stmt : false;
}

$ventas = [];

if(isset($_GET['control'])){
    $control = $_GET['control'];

    switch($control){

        // CONSULTAR
        case "consulta":
            $res = $conexion->query("SELECT * FROM ventas");
            $ventas = [];
            while($fila = $res->fetch_assoc()){
                $ventas[] = $fila;
            }
            echo json_encode($ventas);
            break;

        // INSERTAR
        case "insertar":
            $json = file_get_contents('php://input');
            $params = json_decode($json, true);

            $sql = "INSERT INTO ventas (producto_id, usuario_id, fecha, cantidad, total) VALUES (?, ?, ?, ?, ?)";
            $ok = ejecutar($sql, [
                $params['producto_id'],
                $params['usuario_id'],
                $params['fecha'],
                $params['cantidad'],
                $params['total']
            ]);

            echo json_encode([
                "resultado" => $ok ? "OK" : "ERROR",
                "mensaje" => $ok ? "Venta insertada correctamente" : "No se pudo insertar"
            ]);
            break;

        // EDITAR
        case "editar":
            $json = file_get_contents('php://input');
            $params = json_decode($json, true);

            $sql = "UPDATE ventas SET producto_id=?, usuario_id=?, fecha=?, cantidad=?, total=? WHERE id=?";
            $ok = ejecutar($sql, [
                $params['producto_id'],
                $params['usuario_id'],
                $params['fecha'],
                $params['cantidad'],
                $params['total'],
                $params['id']
            ]);

            echo json_encode([
                "resultado" => $ok ? "OK" : "ERROR",
                "mensaje" => $ok ? "Venta actualizada correctamente" : "No se pudo actualizar"
            ]);
            break;

        // ELIMINAR
        case "eliminar":
            if(isset($_GET['id'])){
                $sql = "DELETE FROM ventas WHERE id=?";
                $ok = ejecutar($sql, [$_GET['id']]);
                echo json_encode([
                    "resultado" => $ok ? "OK" : "ERROR",
                    "mensaje" => $ok ? "Venta eliminada" : "No se pudo eliminar"
                ]);
            }
            break;

        default:
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Acción no válida"]);
            break;
    }

} else {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
}
?>
