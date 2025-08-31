<?php
class DetallesCompra {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // Insertar un producto en detalle_compra
    public function insertar($id_compra, $id_producto, $cantidad, $precio_unitario, $subtotal) {
        $id_compra = intval($id_compra);
        $id_producto = intval($id_producto);
        $cantidad = intval($cantidad);
        $precio_unitario = $this->conexion->real_escape_string($precio_unitario);
        $subtotal = $this->conexion->real_escape_string($subtotal);

        $sql = "INSERT INTO detalle_compra (id_compra, id_producto, cantidad, precio_unitario, subtotal)
                VALUES ($id_compra, $id_producto, $cantidad, '$precio_unitario', '$subtotal')";
        return $this->conexion->query($sql);
    }
}
?>
