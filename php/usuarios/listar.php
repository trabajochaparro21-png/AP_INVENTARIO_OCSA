<?php
require_once "../auth_check.php";
requireRole(['ROOT']);
require_once "../conexionbd.php";

header('Content-Type: application/json; charset=utf-8');

try {
    $busqueda = trim($_GET['busqueda'] ?? '');
    $rol      = trim($_GET['rol'] ?? '');
    $estado   = isset($_GET['estado']) ? trim($_GET['estado']) : '';

    $where = [];
    $params = [];

    if ($busqueda !== '') {
        $where[] = "(username LIKE ? OR nombre_completo LIKE ? OR cedula LIKE ?)";
        $like = "%{$busqueda}%";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($rol !== '' && in_array($rol, ['ROOT', 'ADMIN', 'BASICO'])) {
        $where[] = "rol = ?";
        $params[] = $rol;
    }

    if ($estado !== '' && in_array($estado, ['0', '1'], true)) {
        $where[] = "estado = ?";
        $params[] = (int)$estado;
    }

    $sql = "SELECT id, username, cedula, nombre_completo, rol, estado, fecha_creacion
            FROM usuarios";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }

    $sql .= " ORDER BY id DESC";

    $stmt = $conexion->prepare($sql);
    $stmt->execute($params);
    $usuarios = $stmt->fetchAll();

    // Stats globales
    $stmtStats = $conexion->query("
        SELECT 
            COUNT(*) AS total,
            SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) AS activos,
            SUM(CASE WHEN estado = 0 THEN 1 ELSE 0 END) AS inactivos
        FROM usuarios
    ");
    $stats = $stmtStats->fetch();

    echo json_encode([
        'success' => true,
        'usuarios' => $usuarios,
        'stats' => [
            'total' => (int)($stats['total'] ?? 0),
            'activos' => (int)($stats['activos'] ?? 0),
            'inactivos' => (int)($stats['inactivos'] ?? 0)
        ]
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al listar usuarios: ' . $e->getMessage()
    ]);
}