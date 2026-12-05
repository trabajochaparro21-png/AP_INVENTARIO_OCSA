<?php
// Solo errores fatales
error_reporting(E_ERROR | E_PARSE);
header('Content-Type: application/json');

include("conexionbd.php"); // tu conexión PDO

$serial = strtoupper($_GET['serial'] ?? '');

try {
    $stmt = $conexion->prepare("SELECT serial, placa, categoria, marca, modelo, procesador, memoria, responsable_id FROM activos WHERE serial = :serial");
    $stmt->bindValue(':serial', $serial, PDO::PARAM_STR);
    $stmt->execute();
    $activo = $stmt->fetch(PDO::FETCH_ASSOC);

    if($activo){
        echo json_encode(["success" => true, "activo" => $activo]);
    } else {
        echo json_encode(["success" => false]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}