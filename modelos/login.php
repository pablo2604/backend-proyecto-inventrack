<?php
class Login {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function autenticar($correo, $password): array {
        // Cambiado 'usuario' por 'correo'
        $sql = "SELECT id, nombre, correo, rol 
                FROM usuarios 
                WHERE correo = ? AND password = ? 
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ss", $correo, $password);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $token = bin2hex(random_bytes(16)); // token simple
            return [
                "success" => true,
                "usuario" => $fila,
                "token" => $token
            ];
        } else {
            return [
                "success" => false,
                "mensaje" => "Usuario no encontrado"
            ];
        }
    }
}
