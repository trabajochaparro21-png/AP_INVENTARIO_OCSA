<?php

require '../../../config/database.php';

$q = $_GET['q'] ?? '';

$sql = "
SELECT
    id,
    serial,
    placa,
    categoria,
    marca,
    modelo,
    estado
FROM activos
WHERE
(
    serial LIKE ?
    OR placa LIKE ?
    OR hostname LIKE ?
)
AND eliminado = 0
LIMIT 20
";

$stmt = $pdo->prepare($sql);

$busqueda = "%{$q}%";

$stmt->execute([
    $busqueda,
    $busqueda,
    $busqueda
]);

echo json_encode(
    $stmt->fetchAll(PDO::FETCH_ASSOC)
);