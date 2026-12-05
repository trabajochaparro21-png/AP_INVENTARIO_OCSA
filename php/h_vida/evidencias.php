<?php

require '../db.php';

header('Content-Type: application/json; charset=utf-8');

try{

    $id = intval($_GET['id'] ?? 0);

    if($id <= 0){

        throw new Exception(
            "Diagnóstico no válido"
        );
    }

$sql = "

SELECT

    e.id,
    e.archivo,

    TIMESTAMPDIFF(
        DAY,
        d.fecha,
        NOW()
    ) AS dias

FROM evidencias_diagnostico e

INNER JOIN hoja_vida_diagnostico d
    ON d.id = e.diagnostico_id

WHERE e.diagnostico_id = :id

ORDER BY e.id DESC

";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    $evidencias =
        $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([

        "success" => true,

        "total" => count($evidencias),

        "data" => $evidencias

    ]);

}
catch(Exception $e){

    echo json_encode([

        "success" => false,

        "error" => $e->getMessage()

    ]);

}
catch(PDOException $e){

    echo json_encode([

        "success" => false,

        "error" => $e->getMessage()

    ]);

}