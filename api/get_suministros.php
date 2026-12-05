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

    $stmt = $pdo->query("
        SELECT id, nombre, cantidad, stock_minimo, ubicacion
        FROM suministros
        ORDER BY nombre ASC
    ");

    $suministros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($suministros, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log("Error get_suministros.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error al obtener suministros."
    ], JSON_UNESCAPED_UNICODE);
}