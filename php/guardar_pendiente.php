<?php
require_once "conexionbd.php";
session_start();

$stmt = $conexion->prepare("
INSERT INTO pendientes (titulo, descripcion, fecha_limite, prioridad, usuario_id)
VALUES (?, ?, ?, ?, ?)
");

$stmt->execute([
    $_POST['titulo'],
    $_POST['descripcion'],
    $_POST['fecha_limite'],
    $_POST['prioridad'],
    $_SESSION['id']
]);

header("Location: ../pendientes.php");