<?php
class Categoria {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // CONSULTAR
    public function consulta(): array {
        $sql = "SELECT * FROM categoria ORDER BY id_categoria DESC";
        $resultado = $this->conexion->query($sql);
        $data = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $data[] = $fila;
            }
        }
        return $data;
    }

    // INSERTAR
    public function insertar(string $nombre, ?string $descripcion, string $estado): bool {
        $nombre = $this->conexion->real_escape_string($nombre);
        $descripcion = $descripcion ? $this->conexion->real_escape_string($descripcion) : null;
        $estado = $this->conexion->real_escape_string($estado);

        $sql = "INSERT INTO categoria (nombre, descripcion, estado) 
                VALUES ('$nombre', " . ($descripcion ? "'$descripcion'" : "NULL") . ", '$estado')";
        return $this->conexion->query($sql);
    }

    // ELIMINAR
    public function eliminar(int $id): bool {
        $id = intval($id);
        $sql = "DELETE FROM categoria WHERE id_categoria = $id";
        return $this->conexion->query($sql);
    }

    // EDITAR
    public function editar(int $id, string $nombre, ?string $descripcion, string $estado): bool {
        $id = intval($id);
        $nombre = $this->conexion->real_escape_string($nombre);
        $descripcion = $descripcion ? $this->conexion->real_escape_string($descripcion) : null;
        $estado = $this->conexion->real_escape_string($estado);

        $sql = "UPDATE categoria SET 
                    nombre = '$nombre',
                    descripcion = " . ($descripcion ? "'$descripcion'" : "NULL") . ",
                    estado = '$estado'
                WHERE id_categoria = $id";

        return $this->conexion->query($sql);
    }
}
?>
