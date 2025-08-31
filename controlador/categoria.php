<?php
// Encabezados de CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');

// Conexión a la base de datos
require_once("../conexion.php");
$conexion = conectar();

// Funciones CRUD
function consulta($conexion) {
    $sql = "SELECT * FROM categoria ORDER BY id_categoria DESC";
    $result = mysqli_query($conexion, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function insertar($conexion, $nombre, $descripcion, $estado) {
    $nombre = trim($nombre);
    if ($nombre === "") return false; // evita registros vacíos

    $sql = "INSERT INTO categoria (nombre, descripcion, estado) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $nombre, $descripcion, $estado);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function editar($conexion, $id, $nombre, $descripcion, $estado) {
    $sql = "UPDATE categoria SET nombre=?, descripcion=?, estado=? WHERE id_categoria=?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $nombre, $descripcion, $estado, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function eliminar($conexion, $id) {
    $sql = "DELETE FROM categoria WHERE id_categoria=?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

// Lógica principal
$control = $_GET['control'] ?? '';

switch ($control) {
    case 'consulta':
        echo json_encode(consulta($conexion));
        break;

    case 'insertar':
        $json = file_get_contents('php://input');
        $params = json_decode($json, true);
        $ok = insertar($conexion, $params['nombre'] ?? '', $params['descripcion'] ?? '', $params['estado'] ?? 'Activo');
        echo json_encode(['estado' => $ok ? 'ok' : 'error']);
        break;

    case 'editar':
        $json = file_get_contents('php://input');
        $params = json_decode($json, true);
        $ok = editar($conexion, $params['id_categoria'], $params['nombre'], $params['descripcion'], $params['estado']);
        echo json_encode(['estado' => $ok ? 'ok' : 'error']);
        break;

    case 'eliminar':
        $id = intval($_GET['id'] ?? 0);
        $ok = eliminar($conexion, $id);
        echo json_encode(['estado' => $ok ? 'ok' : 'error']);
        break;

    default:
        echo json_encode(['estado' => 'error', 'mensaje' => 'Acción no definida']);
        break;
}
?>
