<?php
require '../db.php';

$serial = $_GET['serial'];

$sql = "SELECT * FROM activos WHERE serial = :serial AND eliminado = 0";
$stmt = $pdo->prepare($sql);
$stmt->execute(['serial'=>$serial]);

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));