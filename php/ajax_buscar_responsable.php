<?php
error_reporting(E_ERROR | E_PARSE);
header('Content-Type: application/json');

include("conexionbd.php");

$cedula = $_GET['cedula'] ?? '';

try {

    $stmt = $conexion->prepare("
        SELECT nombre_completo, AREA, CARGO 
        FROM responsables 
        WHERE cedula = :cedula
    ");

    $stmt->bindValue(':cedula', $cedula, PDO::PARAM_STR);
    $stmt->execute();

    $responsable = $stmt->fetch(PDO::FETCH_ASSOC);

    if($responsable){
        echo json_encode([
            "success" => true,
            "responsable" => $responsable
        ]);
    } else {
        echo json_encode(["success" => false]);
    }

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}