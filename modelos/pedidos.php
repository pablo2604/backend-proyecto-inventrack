<?php
class Pedidos {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function consultar(): array {
        $sql = "SELECT c.id_compra, p.nombre AS proveedor, c.fecha, c.total, c.estado
                FROM compras c
                JOIN proveedores p ON c.id_proveedor = p.id
                ORDER BY c.fecha DESC";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function detalles($id_compra) {
        $id_compra = intval($id_compra);
        $sql = "SELECT d.id_detalle, pr.nombre AS producto, d.cantidad, d.precio_unitario, d.subtotal
                FROM detalle_compra d
                JOIN productos pr ON d.id_producto = pr.id
                WHERE d.id_compra = $id_compra";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function editar($id_compra, $estado) {
        $id_compra = intval($id_compra);
        $estado = $this->conexion->real_escape_string($estado);
        $sql = "UPDATE compras SET estado='$estado' WHERE id_compra=$id_compra";
        return $this->conexion->query($sql);
    }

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
}
?>
