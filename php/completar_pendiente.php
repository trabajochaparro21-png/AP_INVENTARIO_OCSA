<?php
require_once "conexionbd.php";

$id = $_GET['id'];

$conexion->prepare("UPDATE pendientes SET estado='COMPLETADO' WHERE id=?")
->execute([$id]);

header("Location: ../pendientes.php");