<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);
require_once "conexionbd.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../eliminados.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conexion->prepare("
    UPDATE activos 
    SET eliminado = 0, fecha_actualizacion = NOW() 
    WHERE id = ?
");
$stmt->execute([$id]);

header("Location: ../eliminados.php");
exit;