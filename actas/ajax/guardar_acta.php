<?php

session_start();

header('Content-Type: application/json');

require '../../../config/database.php';

try{

    $pdo->beginTransaction();

    $codigo = $_POST['codigo'];
    $entregado_a = trim($_POST['entregado_a']);
    $tipo = trim($_POST['tipo']);
    $observaciones = trim($_POST['observaciones']);

    $equipos = json_decode(
        $_POST['equipos'],
        true
    );

    if(empty($equipos)){

        throw new Exception(
        'No se recibieron equipos'
        );
    }

    $usuario_id =
    $_SESSION['usuario_id'];

    $sql = "
    INSERT INTO actas
    (
        codigo,
        fecha,
        usuario_id,
        entregado_a,
        tipo,
        observaciones,
        estado
    )
    VALUES
    (
        ?,
        CURDATE(),
        ?,
        ?,
        ?,
        ?,
        'GENERADA'
    )
    ";

    $stmt =
    $pdo->prepare($sql);

    $stmt->execute([

        $codigo,
        $usuario_id,
        $entregado_a,
        $tipo,
        $observaciones

    ]);

    $acta_id =
    $pdo->lastInsertId();

    $detalle = "
    INSERT INTO
    acta_detalle
    (
        acta_id,
        activo_id
    )
    VALUES
    (
        ?,
        ?
    )
    ";

    $stmtDetalle =
    $pdo->prepare($detalle);

    foreach($equipos as $equipo){

        $stmtDetalle->execute([

            $acta_id,
            $equipo['id']

        ]);
    }

    $pdo->commit();

    echo json_encode([

        'success'=>true,
        'acta_id'=>$acta_id

    ]);

}
catch(Exception $e){

    $pdo->rollBack();

    echo json_encode([

        'success'=>false,
        'message'=>$e->getMessage()

    ]);
}