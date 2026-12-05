<?php
header('Content-Type: application/json');
require '../../config/database.php';

$where = ["eliminado = 0"];
$params = [];

// FILTROS DINÁMICOS
if (!empty($_GET['categoria'])) {
    $where[] = "categoria = :categoria";
    $params[':categoria'] = $_GET['categoria'];
}

if (!empty($_GET['marca'])) {
    $where[] = "marca = :marca";
    $params[':marca'] = $_GET['marca'];
}

if (!empty($_GET['estado'])) {
    $where[] = "estado = :estado";
    $params[':estado'] = $_GET['estado'];
}

if (!empty($_GET['ubicacion'])) {
    $where[] = "ubicacion = :ubicacion";
    $params[':ubicacion'] = $_GET['ubicacion'];
}

$sql = "
SELECT ubicacion, COUNT(*) total
FROM activos
WHERE " . implode(" AND ", $where) . "
GROUP BY ubicacion
ORDER BY total DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));