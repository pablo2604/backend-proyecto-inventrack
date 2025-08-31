<?php
class Clientes {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // CONSULTAR todos los clientes
    public function consulta(): array {
        $sql = "SELECT id_cliente, nombre, email, telefono, direccion, fecha_registro, correo
                FROM clientes 
                ORDER BY nombre";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // INSERTAR cliente
    public function insertar($nombre, $email = null, $telefono = null, $direccion = null, $correo = null) {
        $nombre = $this->conexion->real_escape_string($nombre);
        $email = $this->conexion->real_escape_string($email);
        $telefono = $this->conexion->real_escape_string($telefono);
        $direccion = $this->conexion->real_escape_string($direccion);
        $correo = $this->conexion->real_escape_string($correo);

        $sql = "INSERT INTO clientes (nombre, email, telefono, direccion, correo, fecha_registro)
                VALUES ('$nombre', '$email', '$telefono', '$direccion', '$correo', NOW())";
        return $this->conexion->query($sql);
    }

    // EDITAR cliente
    public function editar($id_cliente, $nombre, $email = null, $telefono = null, $direccion = null, $correo = null) {
        $id_cliente = intval($id_cliente);
        $nombre = $this->conexion->real_escape_string($nombre);
        $email = $this->conexion->real_escape_string($email);
        $telefono = $this->conexion->real_escape_string($telefono);
        $direccion = $this->conexion->real_escape_string($direccion);
        $correo = $this->conexion->real_escape_string($correo);

        $sql = "UPDATE clientes SET 
                nombre='$nombre', email='$email', telefono='$telefono', direccion='$direccion', correo='$correo'
                WHERE id_cliente=$id_cliente";
        return $this->conexion->query($sql);
    }

    // ELIMINAR cliente
    public function eliminar($id_cliente) {
        $id_cliente = intval($id_cliente);
        $sql = "DELETE FROM clientes WHERE id_cliente=$id_cliente";
        return $this->conexion->query($sql);
    }

    // FILTRAR clientes por nombre o correo
    public function filtrar($campo = 'nombre', $valor = '') {
        $permitidos = ['nombre','correo'];
        if(!in_array($campo, $permitidos)) $campo = 'nombre';
        $valor = $this->conexion->real_escape_string($valor);

        $sql = "SELECT id_cliente, nombre, email, telefono, direccion, fecha_registro, correo
                FROM clientes
                WHERE $campo LIKE '%$valor%'
                ORDER BY nombre";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>
