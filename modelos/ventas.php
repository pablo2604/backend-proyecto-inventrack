<?php
class Ventas {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // CONSULTAR TODAS LAS VENTAS
    public function consulta(): array {
        $sql = "SELECT v.id, v.producto_id, v.usuario_id, v.fecha, v.cantidad, v.total
                FROM ventas v
                ORDER BY v.fecha DESC";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // INSERTAR UNA VENTA
    public function insertar($producto_id, $usuario_id, $cantidad, $total) {
        $producto_id = intval($producto_id);
        $usuario_id = intval($usuario_id);
        $cantidad = intval($cantidad);
        $total = $this->conexion->real_escape_string($total);

        $sql = "INSERT INTO ventas (producto_id, usuario_id, fecha, cantidad, total)
                VALUES ($producto_id, $usuario_id, NOW(), $cantidad, '$total')";
        return $this->conexion->query($sql);
    }

    // ELIMINAR UNA VENTA
    public function eliminar($id) {
        $id = intval($id);
        $sql = "DELETE FROM ventas WHERE id=$id";
        return $this->conexion->query($sql);
    }

    // FILTRAR VENTAS POR USUARIO O PRODUCTO
    public function filtrar($campo = 'usuario_id', $valor = 0) {
        $permitidos = ['usuario_id', 'producto_id'];
        if (!in_array($campo, $permitidos)) $campo = 'usuario_id';
        $valor = intval($valor);

        $sql = "SELECT v.id, v.producto_id, v.usuario_id, v.fecha, v.cantidad, v.total
                FROM ventas v
                WHERE v.$campo = $valor
                ORDER BY v.fecha DESC";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>
