<?php
require '../db.php';

$sql = "SELECT 
COUNT(*) total,
SUM(resultado='OK') ok,
SUM(resultado='FALLA') falla
FROM hoja_vida_diagnostico";

$stmt = $pdo->query($sql);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($data);