<?php
header('Content-Type: application/json');
require '../../config/database.php';

$where = ["eliminado = 0"];
$params = [];

// FILTROS
if (!empty($_GET['categoria'])) {
    $where[] = "categoria = :categoria";
    $params[':categoria'] = $_GET['categoria'];
}

if (!empty($_GET['estado'])) {
    $where[] = "estado = :estado";
    $params[':estado'] = $_GET['estado'];
}

$sql = "
SELECT marca, COUNT(*) total
FROM activos
WHERE " . implode(" AND ", $where) . "
GROUP BY marca
ORDER BY total DESC
LIMIT 10
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>