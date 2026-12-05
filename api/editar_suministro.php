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
    $nombre = trim($_POST['nombre'] ?? '');
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;
    $stock_minimo = isset($_POST['stock_minimo']) ? (int)$_POST['stock_minimo'] : 0;
    $ubicacion = trim($_POST['ubicacion'] ?? '');

    if ($id <= 0) {
        throw new Exception("ID inválido.");
    }

    if ($nombre === '') {
        throw new Exception("El nombre del suministro es obligatorio.");
    }

    if ($cantidad < 0) {
        throw new Exception("La cantidad no puede ser negativa.");
    }

    if ($stock_minimo < 0) {
        throw new Exception("El stock mínimo no puede ser negativo.");
    }

    $stmt = $pdo->prepare("
        UPDATE suministros
        SET nombre = ?, cantidad = ?, stock_minimo = ?, ubicacion = ?
        WHERE id = ?
    ");
    $stmt->execute([$nombre, $cantidad, $stock_minimo, $ubicacion, $id]);

    echo json_encode([
        "success" => true,
        "message" => "Suministro actualizado correctamente."
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log("Error editar_suministro.php: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}