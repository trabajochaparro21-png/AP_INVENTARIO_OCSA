<?php
require_once "../conexionbd.php";

$id = $_GET['id'];
$sql = $conexion->prepare("SELECT * FROM notas WHERE id=?");
$sql->execute([$id]);

echo json_encode($sql->fetch(PDO::FETCH_ASSOC));