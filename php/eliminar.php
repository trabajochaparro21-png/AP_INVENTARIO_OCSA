<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);
include("conexionbd.php");

$id = $_GET['id'];

$stmt = $conexion->prepare("UPDATE activos SET eliminado = 1 WHERE id = ?");
$stmt->execute([$id]);

header("Location: ../inventario.php");
?>
