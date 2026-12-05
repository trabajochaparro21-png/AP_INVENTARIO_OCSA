<?php

require '../db.php';

try{

    $sql = "

    SELECT

        h.serial,

        h.marca,

        h.modelo,

        MAX(h.fecha) AS ultima_fecha,

        COUNT(h.id) AS total_diagnosticos,

        (
            SELECT resultado
            FROM hoja_vida_diagnostico h2
            WHERE h2.serial = h.serial
            ORDER BY h2.fecha DESC
            LIMIT 1
        ) AS ultimo_resultado,

        (
            SELECT COUNT(ed.id)
            FROM hoja_vida_diagnostico hd
            LEFT JOIN evidencias_diagnostico ed
                ON ed.diagnostico_id = hd.id
            WHERE hd.serial = h.serial
        ) AS total_evidencias,

        DATEDIFF(
            NOW(),
            MAX(h.fecha)
        ) AS dias_desde_ultimo

    FROM hoja_vida_diagnostico h

    GROUP BY

        h.serial,
        h.marca,
        h.modelo

    ORDER BY ultima_fecha DESC

    ";

    $stmt = $pdo->query($sql);

    echo json_encode([
        "success" => true,
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);

}
catch(PDOException $e){

    echo json_encode([

        "success" => false,
        "error" => $e->getMessage()

    ]);

}