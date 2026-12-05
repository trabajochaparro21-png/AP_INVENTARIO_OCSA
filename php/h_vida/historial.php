<?php

require '../db.php';

header('Content-Type: application/json; charset=utf-8');

try{

    $serial = trim($_GET['serial'] ?? '');

    if(empty($serial)){

        echo json_encode([]);
        exit;
    }

    $sql = "

    SELECT

        id,
        serial,
        fecha,
        resultado,

        cpu_estado,
        ram_estado,
        disco_estado,

        pantalla,
        carcasa,
        teclado,
        touchpad,

        uso_cpu,
        uso_ram,
        uso_disco,
        temp_cpu,

        observaciones,
        tecnico,

        DATEDIFF(NOW(), fecha) AS dias

    FROM hoja_vida_diagnostico

    WHERE serial = :serial

    ORDER BY fecha DESC

    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'serial' => $serial
    ]);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data"    => $data
    ]);

}
catch(PDOException $e){

    echo json_encode([

        "success" => false,

        "error" => $e->getMessage()

    ]);

}