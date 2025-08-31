<?php
class Clientes {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function consulta() {
        $sql = "SELECT * FROM clientes";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function insertar($data) {
        $sql = "INSERT INTO clientes (nombre, email, telefono) 
                VALUES ('{$data['nombre']}', '{$data['email']}', '{$data['telefono']}')";
        return $this->conexion->query($sql);
    }

    public function editar($data) {
        $sql = "UPDATE clientes SET 
                nombre='{$data['nombre']}', 
                email='{$data['email']}', 
                telefono='{$data['telefono']}'
                WHERE id={$data['id']}";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM clientes WHERE id=$id";
        return $this->conexion->query($sql);
    }

    // 🔥 NUEVO MÉTODO
    public function contar() {
        $sql = "SELECT COUNT(*) as total FROM clientes";
        $res = $this->conexion->query($sql);
        return $res->fetch_assoc();
    }
}
