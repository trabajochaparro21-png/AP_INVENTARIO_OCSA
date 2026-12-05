<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../db.php';

try {
    $suministro_id = isset($_GET['suministro_id']) ? intval($_GET['suministro_id']) : 0;

    if ($suministro_id <= 0) {
        echo json_encode([]);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT 
            m.id,
            m.suministro_id,
            m.tipo_movimiento,
            m.cantidad,
            m.cantidad_anterior,
            m.cantidad_nueva,
            m.observacion,
            m.fecha_movimiento,
            COALESCE(u.nombre_completo, u.username, 'Sistema') AS usuario
        FROM movimientos_suministros m
        LEFT JOIN usuarios u ON m.usuario_id = u.id
        WHERE m.suministro_id = ?
        ORDER BY m.fecha_movimiento DESC, m.id DESC
    ");

    $stmt->execute([$suministro_id]);
    $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($movimientos, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([]);
}
?>