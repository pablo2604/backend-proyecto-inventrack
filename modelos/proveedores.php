<?php
class Proveedores {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    // CONSULTAR todos los proveedores
    public function consulta(){
        $sql = "SELECT id, nombre, contactos, direccion FROM proveedores";
        $res = $this->conexion->query($sql);
        $vec = [];
        while($row = $res->fetch_assoc()){
            $vec[] = $row;
        }
        return $vec;
    }

    // INSERTAR proveedor
    public function insertar($nombre, $contactos, $direccion){
        $stmt = $this->conexion->prepare("INSERT INTO proveedores (nombre, contactos, direccion) VALUES (?,?,?)");
        $stmt->bind_param("sss", $nombre, $contactos, $direccion);
        return $stmt->execute();
    }

    // EDITAR proveedor
    public function editar($id, $nombre, $contactos, $direccion){
        $stmt = $this->conexion->prepare("UPDATE proveedores SET nombre=?, contactos=?, direccion=? WHERE id=?");
        $stmt->bind_param("sssi", $nombre, $contactos, $direccion, $id);
        return $stmt->execute();
    }

    // ELIMINAR proveedor
    public function eliminar($id){
        $stmt = $this->conexion->prepare("DELETE FROM proveedores WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // FILTRAR proveedores por nombre
    public function filtrar($nombre){
        $stmt = $this->conexion->prepare("SELECT id, nombre, contactos, direccion FROM proveedores WHERE nombre LIKE ?");
        $like = "%".$nombre."%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $res = $stmt->get_result();
        $vec = [];
        while($row = $res->fetch_assoc()){
            $vec[] = $row;
        }
        return $vec;
    }
}
?>
