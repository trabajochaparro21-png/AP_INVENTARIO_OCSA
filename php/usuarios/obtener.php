<?php
require_once "../auth_check.php";
requireRole(['ROOT']);
require_once "../conexionbd.php";

header('Content-Type: application/json; charset=utf-8');

try {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id <= 0) {
        throw new Exception("ID inválido.");
    }

    $stmt = $conexion->prepare("
        SELECT id, username, cedula, nombre_completo, rol, estado
        FROM usuarios
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        throw new Exception("Usuario no encontrado.");
    }

    echo json_encode([
        'success' => true,
        'usuario' => $usuario
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}