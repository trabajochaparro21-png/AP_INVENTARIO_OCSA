<?php
include("conexionbd.php");

$sql = "INSERT INTO activos (serial, placa, marca, modelo, estado, ubicacion)
        VALUES (:serial, :placa, :marca, :modelo, :estado, :ubicacion)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':serial' => $_POST['serial'],
    ':placa' => $_POST['placa'],
    ':marca' => $_POST['marca'],
    ':modelo' => $_POST['modelo'],
    ':estado' => $_POST['estado'],
    ':ubicacion' => $_POST['ubicacion']
]);

header("Location: ../index.php");
?>
