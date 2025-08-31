<?php
// Opcional: mostrar errores de mysqli en desarrollo
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function conectar(): mysqli {
    $servidor = "localhost";
    $usuario  = "root";
    $clave    = "";
    $bd       = "inventracksql";

    // Conecta y selecciona la BD en un solo paso
    $conexion = mysqli_connect($servidor, $usuario, $clave, $bd);
    if (!$conexion) {
        // Mensaje más claro si falla
        die("Error de conexión: " . mysqli_connect_error());
    }

    // Charset recomendado para evitar problemas con tildes/ñ
    mysqli_set_charset($conexion, 'utf8mb4');

    return $conexion;
}
