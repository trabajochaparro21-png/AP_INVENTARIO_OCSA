
<?php
require '../db.php';

$serial = $_GET['serial'] ?? '';

$stmt = $pdo->prepare("
SELECT
    id,
    serial,
    fecha,
    resultado,
    DATEDIFF(NOW(),fecha) AS dias
FROM hoja_vida_diagnostico
WHERE serial = ?
ORDER BY fecha DESC
");

$stmt->execute([$serial]);

echo json_encode(
    $stmt->fetchAll(PDO::FETCH_ASSOC)
);
?>