<?php

header("Access-Control-Allow-Origin: *"); // Permite cualquier dominio
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); 
header("Access-Control-Allow-Headers: Content-Type, Authorization");

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../modelos/Compras.php';
require_once __DIR__ . '/../modelos/DetalleCompra.php';

$conexion = conectar();
$compras = new Compras($conexion);
$detalleCompra = new DetallesCompra($conexion);

if(isset($_GET['control'])){
    $control = $_GET['control'];
    $vec = [];

    switch($control){
        case "insertar":
            $json = file_get_contents("php://input");
            $params = json_decode($json);

            // Acepta array con objeto o objeto directo
            if(isset($params[0])) $params = $params[0];

            if(!$params || !isset($params->id_proveedor) || !isset($params->productos) || count($params->productos) === 0){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"Datos incompletos"]);
                exit;
            }

            $id_proveedor = intval($params->id_proveedor);
            $estado = $params->estado ?? "Pendiente";
            $productos = $params->productos;

            // Calcular total
            $total = 0;
            foreach($productos as $p){
                if(!isset($p->id_producto, $p->cantidad, $p->precio_unitario)){
                    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Datos incompletos en productos"]);
                    exit;
                }
                $total += $p->cantidad * $p->precio_unitario;
            }

            // Insertar compra
            $okCompra = $compras->insertar($id_proveedor, $total, $estado);
            if(!$okCompra){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"No se pudo registrar la compra"]);
                exit;
            }

            $id_compra = $conexion->insert_id;

            // Insertar detalle de compra
            foreach($productos as $p){
                $detallesCompra->insertar(
                    $id_compra,
                    intval($p->id_producto),
                    intval($p->cantidad),
                    floatval($p->precio_unitario)
                    // subtotal se calcula automáticamente en DB
                );
            }

            echo json_encode(["resultado"=>"OK","mensaje"=>"Compra registrada correctamente","id_compra"=>$id_compra]);
            break;

        // CONSULTAR todas las compras
        case "consulta":
            $vec = $compras->consulta();
            echo json_encode($vec);
            break;

        // EDITAR compra
        case "editar":
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Edición aún no implementada"]);
            break;

        // ELIMINAR compra
        case "eliminar":
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Eliminación aún no implementada"]);
            break;

        default:
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Acción no válida"]);
            break;
    }

} else {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
}
?>
