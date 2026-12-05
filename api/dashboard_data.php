<?php
require_once "../config.php";
header('Content-Type: application/json');

$where = "WHERE eliminado = 0";
$params = [];
$types = "";

function agregarFiltro(&$where, &$params, &$types, $campo, $valor, $tipo = "s") {
    if (!empty($valor)) {
        $where .= " AND $campo = ?";
        $params[] = $valor;
        $types .= $tipo;
    }
}

agregarFiltro($where, $params, $types, "estado", $_GET['estado'] ?? '');
agregarFiltro($where, $params, $types, "categoria", $_GET['categoria'] ?? '');
agregarFiltro($where, $params, $types, "responsable_id", $_GET['responsable'] ?? '', "i");

if (!empty($_GET['fechaInicio']) && !empty($_GET['fechaFin'])) {
    $where .= " AND DATE(fecha_registro) BETWEEN ? AND ?";
    $params[] = $_GET['fechaInicio'];
    $params[] = $_GET['fechaFin'];
    $types .= "ss";
}

/* ================= KPIs ================= */

$sqlTotal = "SELECT COUNT(*) total FROM activos $where";
$stmt = $conn->prepare($sqlTotal);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

/* ================= ESTADOS ================= */

$sqlEstados = "SELECT estado, COUNT(*) cantidad FROM activos $where GROUP BY estado";
$stmt2 = $conn->prepare($sqlEstados);
if ($params) $stmt2->bind_param($types, ...$params);
$stmt2->execute();
$resEstados = $stmt2->get_result();

$estados = [];
while ($row = $resEstados->fetch_assoc()) {
    $estados[] = $row;
}

/* ================= CATEGORIAS ================= */

$sqlCategorias = "SELECT categoria, COUNT(*) cantidad FROM activos $where GROUP BY categoria";
$stmt3 = $conn->prepare($sqlCategorias);
if ($params) $stmt3->bind_param($types, ...$params);
$stmt3->execute();
$resCat = $stmt3->get_result();

$categorias = [];
while ($row = $resCat->fetch_assoc()) {
    $categorias[] = $row;
}

/* ================= RANKING RESPONSABLES ================= */

$sqlRanking = "
SELECT r.nombre_completo, COUNT(a.id) total
FROM activos a
JOIN responsables r ON a.responsable_id = r.id
$where
GROUP BY r.id
ORDER BY total DESC
LIMIT 5
";

$stmt4 = $conn->prepare($sqlRanking);
if ($params) $stmt4->bind_param($types, ...$params);
$stmt4->execute();
$resRank = $stmt4->get_result();

$ranking = [];
while ($row = $resRank->fetch_assoc()) {
    $ranking[] = $row;
}

echo json_encode([
    "kpis" => ["total" => $total],
    "estados" => $estados,
    "categorias" => $categorias,
    "ranking" => $ranking
]);