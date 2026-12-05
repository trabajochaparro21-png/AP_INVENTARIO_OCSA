<?php
header('Content-Type: application/json');
require '../../config/database.php';

try {

    $where = ["eliminado = 0"];
    $params = [];

    // FILTROS
    if (!empty($_GET['categoria'])) {
        $where[] = "categoria = :categoria";
        $params[':categoria'] = $_GET['categoria'];
    }

    if (!empty($_GET['marca'])) {
        $where[] = "marca = :marca";
        $params[':marca'] = $_GET['marca'];
    }

    if (!empty($_GET['estado'])) {
        $where[] = "estado = :estado";
        $params[':estado'] = $_GET['estado'];
    }

    $whereSQL = implode(" AND ", $where);

    $datos = [];

    // TOTAL ACTIVOS
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM activos 
        WHERE $whereSQL
    ");
    $stmt->execute($params);
    $datos['total_activos'] = $stmt->fetchColumn();

    // ASIGNADOS
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM activos 
        WHERE estado = 'Asignado' AND $whereSQL
    ");
    $stmt->execute($params);
    $datos['asignados'] = $stmt->fetchColumn();

    // DISPONIBLES
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM activos 
        WHERE estado = 'Disponible' AND $whereSQL
    ");
    $stmt->execute($params);
    $datos['sin_asignar'] = $stmt->fetchColumn();

    // RESPONSABLES (puedes filtrarlo después si quieres)
    $datos['responsables'] = $pdo->query("SELECT COUNT(*) FROM responsables")->fetchColumn();

    // SUMINISTROS
    $datos['suministros'] = $pdo->query("SELECT COALESCE(SUM(cantidad),0) FROM suministros")->fetchColumn();

    // PENDIENTES
    $datos['pendientes'] = $pdo->query("
        SELECT COUNT(*) FROM pendientes WHERE estado <> 'COMPLETADO'
    ")->fetchColumn();


    echo json_encode([
        'success' => true,
        'data' => $datos
    ]);

} catch(Exception $e){
    echo json_encode([
        'success'=>false,
        'error'=>$e->getMessage()
    ]);
}