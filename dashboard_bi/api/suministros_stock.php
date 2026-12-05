<?php

header('Content-Type: application/json');

require '../../config/database.php';

$sql = "
SELECT

nombre,
cantidad

FROM suministros

ORDER BY cantidad DESC

LIMIT 15
";

$stmt = $pdo->query($sql);

echo json_encode(
$stmt->fetchAll(PDO::FETCH_ASSOC)
);