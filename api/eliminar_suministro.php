<?php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

require_once '../db.php';

try {
    if (!isset($pdo)) {
        throw new Exception("No hay conexión a la base de datos.");
    }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id <= 0) {
        throw new Exception("ID inválido.");
    }

    $pdo->beginTransaction();

    // Eliminar historial primero (si no tienes ON DELETE CASCADE)
    $stmt = $pdo->prepare("DELETE FROM movimientos_suministros WHERE suministro_id = ?");
    $stmt->execute([$id]);

    // Eliminar suministro
    $stmt = $pdo->prepare("DELETE FROM suministros WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        throw new Exception("No se encontró el suministro a eliminar.");
    }

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Suministro eliminado correctamente."
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Error eliminar_suministro.php: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}