<?php
class Compras {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // CONSULTAR todas las compras
    public function consulta(): array {
        $sql = "SELECT id_compra, id_proveedor, fecha, total, estado 
                FROM compras 
                ORDER BY fecha DESC";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // INSERTAR una compra y detalle
    public function insertar($id_proveedor, $total = 0.00, $estado = "Pendiente", $productos = []){
        $id_proveedor = intval($id_proveedor);
        $total = $this->conexion->real_escape_string($total);
        $estado = $this->conexion->real_escape_string($estado);

        $this->conexion->begin_transaction();
        try {
            $sqlCompra = "INSERT INTO compras (id_proveedor, fecha, total, estado) 
                          VALUES ($id_proveedor, NOW(), '$total', '$estado')";
            if(!$this->conexion->query($sqlCompra)) throw new Exception("Error al insertar compra");

            $id_compra = $this->conexion->insert_id;

            foreach($productos as $p){
                $id_producto = intval($p['id_producto']);
                $cantidad = intval($p['cantidad']);
                $precio = $this->conexion->real_escape_string($p['precio_unitario']);
                $subtotal = $this->conexion->real_escape_string($p['subtotal']);

                $sqlDet = "INSERT INTO detalle_compra (id_compra, id_producto, cantidad, precio_unitario, subtotal)
                           VALUES ($id_compra, $id_producto, $cantidad, '$precio', '$subtotal')";
                if(!$this->conexion->query($sqlDet)) throw new Exception("Error al insertar detalle");
            }

            $this->conexion->commit();
            return true;
        } catch(Exception $e){
            $this->conexion->rollback();
            return false;
        }
    }

    // EDITAR compra
    public function editar($id_compra, $id_proveedor, $total, $estado) {
        $id_compra = intval($id_compra);
        $id_proveedor = intval($id_proveedor);
        $total = $this->conexion->real_escape_string($total);
        $estado = $this->conexion->real_escape_string($estado);

        $sql = "UPDATE compras SET id_proveedor=$id_proveedor, total='$total', estado='$estado'
                WHERE id_compra=$id_compra";
        return $this->conexion->query($sql);
    }

    // ELIMINAR compra
    public function eliminar($id_compra) {
        $id_compra = intval($id_compra);
        $sql_detalle = "DELETE FROM detalle_compra WHERE id_compra=$id_compra";
        $sql_compra = "DELETE FROM compras WHERE id_compra=$id_compra";

        $this->conexion->begin_transaction();
        try {
            $this->conexion->query($sql_detalle);
            $this->conexion->query($sql_compra);
            $this->conexion->commit();
            return true;
        } catch(Exception $e){
            $this->conexion->rollback();
            return false;
        }
    }

    // FILTRAR compras
    public function filtrar($campo = 'id_proveedor', $valor = 0) {
        $permitidos = ['id_proveedor','estado'];
        if(!in_array($campo, $permitidos)) $campo = 'id_proveedor';
        $valor = $this->conexion->real_escape_string($valor);

        $sql = "SELECT id_compra, id_proveedor, fecha, total, estado 
                FROM compras 
                WHERE $campo LIKE '%$valor%'
                ORDER BY fecha DESC";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>
