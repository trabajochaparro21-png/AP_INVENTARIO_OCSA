<?php

require '../db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

try{


    // ==========================================
    // VALIDAR SESION
    // ==========================================


    if(
        empty($_SESSION['usuario']) ||
        empty($_SESSION['rol'])
    ){

        throw new Exception(
            "Sesión no válida o expirada"
        );
    }

    // ==========================================
    // LEER JSON
    // ==========================================

    $json = file_get_contents("php://input");

    $data = json_decode($json, true);

    if(!$data){

        throw new Exception(
            "No se recibieron datos"
        );
    }

    // ==========================================
    // VALIDACIONES BASICAS
    // ==========================================

    if(empty($data['activo_id'])){

        throw new Exception(
            "Activo no válido"
        );
    }

    if(empty($data['serial'])){

        throw new Exception(
            "Serial obligatorio"
        );
    }

    // ==========================================
    // DATOS SESION
    // ==========================================

    $usuario_id =
        $_SESSION['user_id'];

    $tecnico =
        $_SESSION['nombre']
        ?? 'Usuario';

    // ==========================================
    // PARAMETROS
    // ==========================================

    $params = [

        'activo_id'      => $data['activo_id'] ?? null,
        'serial'         => $data['serial'] ?? '',

        'marca'          => $data['marca'] ?? '',
        'modelo'         => $data['modelo'] ?? '',
        'procesador'     => $data['procesador'] ?? '',
        'memoria'        => $data['memoria'] ?? '',
        'almacenamiento' => $data['almacenamiento'] ?? '',

        'pantalla'       => $data['pantalla'] ?? '',
        'carcasa'        => $data['carcasa'] ?? '',
        'teclado'        => $data['teclado'] ?? '',
        'touchpad'       => $data['touchpad'] ?? '',

        'cpu'            => $data['cpu'] ?? '',
        'ram'            => $data['ram'] ?? '',
        'disco'          => $data['disco'] ?? '',

        'uso_cpu'        => $data['uso_cpu'] ?? 0,
        'uso_ram'        => $data['uso_ram'] ?? 0,
        'uso_disco'      => $data['uso_disco'] ?? 0,
        'temp_cpu'       => $data['temp_cpu'] ?? 0,

        'resultado'      => $data['resultado'] ?? '',
        'obs'            => $data['obs'] ?? '',

        'tecnico'        => $tecnico,
        'usuario_id'     => $usuario_id

    ];

    // ==========================================
    // SQL
    // ==========================================

    $sql = "

    INSERT INTO hoja_vida_diagnostico (

        activo_id,
        serial,

        marca,
        modelo,
        procesador,
        memoria,
        almacenamiento,

        pantalla,
        carcasa,
        teclado,
        touchpad,

        cpu_estado,
        ram_estado,
        disco_estado,

        uso_cpu,
        uso_ram,
        uso_disco,
        temp_cpu,

        resultado,
        observaciones,

        tecnico,
        usuario_id

    )

    VALUES (

        :activo_id,
        :serial,

        :marca,
        :modelo,
        :procesador,
        :memoria,
        :almacenamiento,

        :pantalla,
        :carcasa,
        :teclado,
        :touchpad,

        :cpu,
        :ram,
        :disco,

        :uso_cpu,
        :uso_ram,
        :uso_disco,
        :temp_cpu,

        :resultado,
        :obs,

        :tecnico,
        :usuario_id

    )

    ";

    // ==========================================
    // TRANSACCION
    // ==========================================

    $pdo->beginTransaction();

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $idDiagnostico =
        $pdo->lastInsertId();

    $pdo->commit();

    echo json_encode([

        "success" => true,

        "message" =>
            "Diagnóstico guardado correctamente",

        "id" => $idDiagnostico

    ]);

}
catch(Exception $e){

    if(
        $pdo &&
        $pdo->inTransaction()
    ){
        $pdo->rollBack();
    }

    echo json_encode([

        "success" => false,

        "error" => $e->getMessage()

    ]);
}
catch(PDOException $e){

    if(
        isset($pdo) &&
        $pdo->inTransaction()
    ){
        $pdo->rollBack();
    }

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
catch(Exception $e){

    if(
        isset($pdo) &&
        $pdo->inTransaction()
    ){
        $pdo->rollBack();
    }

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}