<?php
class Widgets {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function consulta(): array {
        $res = $this->conexion->query("SELECT * FROM widgets");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function insertar($nombre, $tipo): bool {
        $stmt = $this->conexion->prepare("INSERT INTO widgets (nombre, tipo) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombre, $tipo);
        return $stmt->execute();
    }

    public function editar($id, $nombre, $tipo): bool {
        $stmt = $this->conexion->prepare("UPDATE widgets SET nombre=?, tipo=? WHERE id_widget=?");
        $stmt->bind_param("ssi", $nombre, $tipo, $id);
        return $stmt->execute();
    }

    public function eliminar($id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM widgets WHERE id_widget=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
