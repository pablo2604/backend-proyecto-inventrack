<?php
class StockHistorico {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function consultar(): array {
        $sql = "SELECT * FROM stock_historico ORDER BY id_stock DESC";
        $res = $this->conexion->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertar($id_producto, $cant_ant, $cant_nueva, $tipo, $fecha): bool {
        $stmt = $this->conexion->prepare(
            "INSERT INTO stock_historico (id_producto, cantidad_anterior, cantidad_nueva, tipo_movimiento, fecha)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iiiss", $id_producto, $cant_ant, $cant_nueva, $tipo, $fecha);
        return $stmt->execute();
    }

    public function editar($id_stock, $id_producto, $cant_ant, $cant_nueva, $tipo, $fecha): bool {
        $stmt = $this->conexion->prepare(
            "UPDATE stock_historico SET id_producto=?, cantidad_anterior=?, cantidad_nueva=?, tipo_movimiento=?, fecha=?
             WHERE id_stock=?"
        );
        $stmt->bind_param("iiissi", $id_producto, $cant_ant, $cant_nueva, $tipo, $fecha, $id_stock);
        return $stmt->execute();
    }

    public function eliminar($id_stock): bool {
        $stmt = $this->conexion->prepare("DELETE FROM stock_historico WHERE id_stock=?");
        $stmt->bind_param("i", $id_stock);
        return $stmt->execute();
    }

    public function filtrar($id_producto): array {
        $stmt = $this->conexion->prepare("SELECT * FROM stock_historico WHERE id_producto LIKE ?");
        $like = "%$id_producto%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
}
