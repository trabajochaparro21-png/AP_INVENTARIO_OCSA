<?php

require '../db.php';

session_start();

header('Content-Type: application/json; charset=utf-8');

try{

    $data = json_decode(
        file_get_contents('php://input'),
        true
    );

    $id = intval($data['id'] ?? 0);

    if($id <= 0){

        throw new Exception(
            'Evidencia no válida'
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

    WHERE e.id = :id

    LIMIT 1

    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    $evidencia =
        $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$evidencia){

        throw new Exception(
            'La evidencia no existe'
        );
    }

    $rol =
        $_SESSION['rol'] ?? '';

    $dias =
        intval($evidencia['dias']);

    // ROOT Y ADMIN SIEMPRE PUEDEN

    if(
        $rol !== 'ROOT' &&
        $rol !== 'ADMIN'
    ){

        if($dias > 5){

            throw new Exception(
                'No tiene permisos para eliminar esta evidencia porque supera los 5 días permitidos'
            );
        }
    }

    // ELIMINAR ARCHIVO

    $ruta =
        "../../uploads/evidencias/" .
        $evidencia['archivo'];

    if(
        file_exists($ruta)
    ){
        unlink($ruta);
    }

    // ELIMINAR REGISTRO

    $stmt =
        $pdo->prepare(
            "DELETE FROM evidencias_diagnostico WHERE id = :id"
        );

    $stmt->execute([
        'id' => $id
    ]);

    echo json_encode([

        'success' => true,

        'message' =>
            'Evidencia eliminada correctamente'

    ]);

}
catch(Exception $e){

    echo json_encode([

        'success' => false,

        'error' =>
            $e->getMessage()

    ]);

}