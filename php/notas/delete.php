<?php
require_once "../conexionbd.php";
session_start();

$id = $_GET['id'];
$usuario_id = $_SESSION['id'];

$sql = $conexion->prepare("DELETE FROM notas WHERE id=? AND usuario_id=?");
$sql->execute([$id,$usuario_id]);