<?php
require_once "../auth_check.php";
requireRole(['ROOT']);
require_once "../conexionbd.php";

header('Content-Type: application/json; charset=utf-8');

try {
    $id     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $estado = isset($_POST['estado']) ? (int)$_POST['estado'] : -1;

    if ($id <= 0) {
        throw new Exception("ID inválido.");
    }

    if (!in_array($estado, [0, 1], true)) {
        throw new Exception("Estado inválido.");
    }

    $usuarioSesionId = $_SESSION['usuario_id'] ?? 0;

    if ($usuarioSesionId == $id && $estado === 0) {
        throw new Exception("No puedes inactivar tu propio usuario.");
    }

    $stmt = $conexion->prepare("UPDATE usuarios SET estado = ? WHERE id = ?");
    $stmt->execute([$estado, $id]);

    echo json_encode([
        'success' => true,
        'message' => $estado === 1 ? 'Usuario activado correctamente.' : 'Usuario inactivado correctamente.'
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}