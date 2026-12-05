<?php
require_once "../auth_check.php";
requireRole(['ROOT']);
require_once "../conexionbd.php";

header('Content-Type: application/json; charset=utf-8');

try {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id <= 0) {
        throw new Exception("ID inválido.");
    }

    $usuarioSesionId = $_SESSION['usuario_id'] ?? 0;

    if ($usuarioSesionId == $id) {
        throw new Exception("No puedes eliminar tu propio usuario.");
    }

    // Evitar eliminar el último ROOT
    $stmt = $conexion->prepare("SELECT rol FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        throw new Exception("Usuario no encontrado.");
    }

    if ($usuario['rol'] === 'ROOT') {
        $stmt = $conexion->query("SELECT COUNT(*) AS total_roots FROM usuarios WHERE rol = 'ROOT'");
        $data = $stmt->fetch();

        if ((int)$data['total_roots'] <= 1) {
            throw new Exception("No puedes eliminar el último usuario ROOT del sistema.");
        }
    }

    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode([
        'success' => true,
        'message' => 'Usuario eliminado correctamente.'
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}