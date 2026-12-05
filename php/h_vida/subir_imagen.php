<?php
require '../db.php';

$id = $_POST['diagnostico_id'];


// ========================================
// VALIDAR TIEMPO MAXIMO PARA CARGAR IMAGENES
// ========================================

$stmtDiag = $pdo->prepare("
    SELECT fecha
    FROM hoja_vida_diagnostico
    WHERE id = ?
");

$stmtDiag->execute([$id]);

$diagnostico = $stmtDiag->fetch(PDO::FETCH_ASSOC);

if(!$diagnostico){

    echo json_encode([
        "ok" => false,
        "mensaje" => "Diagnóstico no encontrado"
    ]);

    exit;
}

$fechaDiagnostico = strtotime($diagnostico['fecha']);
$fechaActual      = time();

$diasTranscurridos = floor(
    ($fechaActual - $fechaDiagnostico) / 86400
);

if($diasTranscurridos > 5){

    echo json_encode([
        "ok" => false,
        "mensaje" => "El plazo máximo de 5 días para anexar evidencias ha expirado."
    ]);

    exit;
}



if(isset($_FILES['archivo'])){

    $archivos = $_FILES['archivo'];

    // Múltiples archivos
    if(is_array($archivos['name'])){

        for($i = 0; $i < count($archivos['name']); $i++){

            $nombre = time() . "_" . $archivos['name'][$i];
            $ruta = "../../uploads/evidencias/" . $nombre;

            if(move_uploaded_file($archivos['tmp_name'][$i], $ruta)){

                $sql = "
                    INSERT INTO evidencias_diagnostico
                    (diagnostico_id, archivo)
                    VALUES
                    (:id, :archivo)
                ";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'id' => $id,
                    'archivo' => $nombre
                ]);
            }
        }

    } else {

        // Archivo único

        $nombre = time() . "_" . $archivos['name'];
        $ruta = "../../uploads/evidencias/" . $nombre;

        if(move_uploaded_file($archivos['tmp_name'], $ruta)){

            $sql = "
                INSERT INTO evidencias_diagnostico
                (diagnostico_id, archivo)
                VALUES
                (:id, :archivo)
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'id' => $id,
                'archivo' => $nombre
            ]);
        }
    }

    echo json_encode([
        "ok" => true
    ]);
}