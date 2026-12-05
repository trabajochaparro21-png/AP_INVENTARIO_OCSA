<?php
require_once "conexionbd.php";

$id = $_GET['id'];

$conexion->prepare("DELETE FROM pendientes WHERE id=?")
->execute([$id]);

header("Location: ../pendientes.php");