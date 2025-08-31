<?php
class usuarios {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // CONSULTAR TODOS
    public function consulta(): array {
        $sql = "SELECT id, nombre, correo, rol FROM usuarios ORDER BY nombre";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // INSERTAR
    public function insertar($nombre, $correo, $rol) {
        $nombre = $this->conexion->real_escape_string($nombre);
        $correo = $this->conexion->real_escape_string($correo);
        $rol = $this->conexion->real_escape_string($rol);

        $sql = "INSERT INTO usuarios (nombre, correo, rol) 
                VALUES ('$nombre', '$correo', '$rol')";
        return $this->conexion->query($sql);
    }

    // EDITAR
    public function editar($id, $nombre, $correo, $rol) {
        $id = intval($id);
        $nombre = $this->conexion->real_escape_string($nombre);
        $correo = $this->conexion->real_escape_string($correo);
        $rol = $this->conexion->real_escape_string($rol);

        $sql = "UPDATE usuarios SET nombre='$nombre', correo='$correo', rol='$rol' 
                WHERE id=$id";
        return $this->conexion->query($sql);
    }

    // ELIMINAR
    public function eliminar($id) {
        $id = intval($id);
        $sql = "DELETE FROM usuarios WHERE id=$id";
        return $this->conexion->query($sql);
    }

    // FILTRAR POR NOMBRE O ROL
    public function filtrar($campo = 'nombre', $valor = '') {
        $permitidos = ['nombre','rol'];
        if(!in_array($campo, $permitidos)) $campo = 'nombre';
        $valor = $this->conexion->real_escape_string($valor);

        $sql = "SELECT id, nombre, correo, rol FROM usuarios 
                WHERE $campo LIKE '%$valor%' 
                ORDER BY nombre";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>
