<?php
header('Content-Type: application/json');
require '../../config/database.php';

$where = ["1=1"];
$params = [];

// FILTROS DESDE ACTIVOS (JOIN)
if (!empty($_GET['categoria'])) {
    $where[] = "a.categoria = :categoria";
    $params[':categoria'] = $_GET['categoria'];
}

if (!empty($_GET['marca'])) {
    $where[] = "a.marca = :marca";
    $params[':marca'] = $_GET['marca'];
}

if (!empty($_GET['estado'])) {
    $where[] = "a.estado = :estado";
    $params[':estado'] = $_GET['estado'];
}

if (!empty($_GET['ubicacion'])) {
    $where[] = "a.ubicacion = :ubicacion";
    $params[':ubicacion'] = $_GET['ubicacion'];
}

// FILTRO POR FECHA (CLAVE 🔥)
if (!empty($_GET['desde'])) {
    $where[] = "h.fecha_asignacion >= :desde";
    $params[':desde'] = $_GET['desde'];
}

if (!empty($_GET['hasta'])) {
    $where[] = "h.fecha_asignacion <= :hasta";
    $params[':hasta'] = $_GET['hasta'];
}

$sql = "
SELECT 
    DATE_FORMAT(h.fecha_asignacion, '%Y-%m') mes,
    COUNT(*) total
FROM historial_asignaciones h
JOIN activos a ON a.id = h.activo_id
WHERE " . implode(" AND ", $where) . "
GROUP BY mes
ORDER BY mes
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));