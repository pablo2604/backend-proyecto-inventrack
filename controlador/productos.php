<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

require_once __DIR__ . '/../conexion.php';
$conexion = conectar();

if(isset($_GET['control'])){
    $control = $_GET['control'];

    switch($control){

        // CONSULTAR productos
        case "consulta":
            $res = $conexion->query("SELECT * FROM productos WHERE eliminado IS NULL OR eliminado=0");
            $productos = $res->fetch_all(MYSQLI_ASSOC);
            // Decodificar historial si existe
            foreach($productos as &$p){
                $p['historial_compras'] = !empty($p['historial_compras']) ? json_decode($p['historial_compras'], true) : [];
            }
            echo json_encode($productos);
            break;

        // INSERTAR producto
        case "insertar":
            $json = file_get_contents("php://input");
            $data = json_decode($json, true);

            $nombre = $data['nombre'] ?? '';
            $precio = $data['precio'] ?? 0;
            $stock = $data['stock'] ?? 0;
            $proveedor_id = $data['proveedor_id'] ?? 1;
            $id_categoria = $data['id_categoria'] ?? 1;

            if(!$nombre){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"Nombre requerido"]);
                exit;
            }

            $sql = "INSERT INTO productos(nombre, precio, stock, proveedor_id, id_categoria, cantidad_vendida, ultima_compra, eliminado, historial_compras) 
                    VALUES ('$nombre','$precio','$stock','$proveedor_id','$id_categoria',0,NULL,0,'[]')";
            $ok = $conexion->query($sql);
            echo json_encode($ok ? ["resultado"=>"OK","id"=>$conexion->insert_id] : ["resultado"=>"ERROR","mensaje"=>$conexion->error]);
            break;

        // EDITAR producto
        case "editar":
            $json = file_get_contents("php://input");
            $data = json_decode($json, true);

            $id = $data['id'] ?? 0;
            $nombre = $data['nombre'] ?? '';
            $precio = $data['precio'] ?? 0;
            $stock = $data['stock'] ?? 0;

            if(!$id){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"ID requerido"]);
                exit;
            }

            $sql = "UPDATE productos SET nombre='$nombre', precio='$precio', stock='$stock' WHERE id=$id";
            $ok = $conexion->query($sql);
            echo json_encode($ok ? ["resultado"=>"OK"] : ["resultado"=>"ERROR","mensaje"=>$conexion->error]);
            break;

        // ELIMINAR producto (lógica)
        case "eliminar":
            $id = $_GET['id'] ?? 0;
            if(!$id){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"ID requerido"]);
                exit;
            }
            $sql = "UPDATE productos SET eliminado=1 WHERE id=$id";
            $ok = $conexion->query($sql);
            echo json_encode($ok ? ["resultado"=>"OK"] : ["resultado"=>"ERROR","mensaje"=>$conexion->error]);
            break;

        // COMPRAR / carrito
        case "comprar":
            $json = file_get_contents("php://input");
            $data = json_decode($json, true);

            if(!isset($data['productos'], $data['fecha'])){
                echo json_encode(["resultado"=>"ERROR","mensaje"=>"Datos incompletos"]);
                exit;
            }

            $fecha = $conexion->real_escape_string($data['fecha']);
            $productos = $data['productos'];

            foreach($productos as $p){
                $id = intval($p['id']);
                $cantidad = intval($p['cantidad']);
                $precio = floatval($p['precio']);

                // Obtener historial y stock actual
                $res = $conexion->query("SELECT historial_compras, stock, cantidad_vendida FROM productos WHERE id=$id");
                $row = $res->fetch_assoc();
                $historial = !empty($row['historial_compras']) ? json_decode($row['historial_compras'], true) : [];

                $historial[] = [
                    'fecha' => $fecha,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'subtotal' => $cantidad*$precio
                ];

                $historialJson = $conexion->real_escape_string(json_encode($historial));
                $newStock = intval($row['stock']) - $cantidad;
                $newCantidadVendida = intval($row['cantidad_vendida']) + $cantidad;

                $sql = "UPDATE productos SET 
                        stock=$newStock,
                        cantidad_vendida=$newCantidadVendida,
                        ultima_compra='$fecha',
                        historial_compras='$historialJson'
                        WHERE id=$id";

                if(!$conexion->query($sql)){
                    echo json_encode(["resultado"=>"ERROR","mensaje"=>$conexion->error]);
                    exit;
                }
            }

            echo json_encode(["resultado"=>"OK"]);
            break;

        default:
            echo json_encode(["resultado"=>"ERROR","mensaje"=>"Acción no válida"]);
            break;
    }

} else {
    echo json_encode(["resultado"=>"ERROR","mensaje"=>"Parámetro 'control' no recibido"]);
}
