<?php
class Productos {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function consulta() {
        $sql = "SELECT 
                    p.id AS id,
                    p.nombre,
                    p.precio,
                    p.stock,
                    c.nombre AS categoria,
                    pr.nombre AS proveedor
                FROM productos p
                LEFT JOIN categoria c ON p.id_categoria = c.id_categoria
                LEFT JOIN proveedores pr ON p.proveedor_id = pr.id";
        $result = $this->conexion->query($sql);

        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {  // 👈 aquí cambiamos fetchAll() por fetch_assoc()
                $data[] = $row;
            }
        }
        return $data;
    }

    public function insertar($nombre, $id_categoria, $precio, $stock, $proveedor_id) {
        $sql = "INSERT INTO productos(nombre, id_categoria, precio, stock, proveedor_id)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sisii", $nombre, $id_categoria, $precio, $stock, $proveedor_id);
        return $stmt->execute();
    }

    public function editar($id, $nombre, $id_categoria, $precio, $stock, $proveedor_id) {
        $sql = "UPDATE productos SET 
                    nombre = ?, 
                    id_categoria = ?, 
                    precio = ?, 
                    stock = ?, 
                    proveedor_id = ?
                WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sisiii", $nombre, $id_categoria, $precio, $stock, $proveedor_id, $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
