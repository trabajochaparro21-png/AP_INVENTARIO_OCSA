<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);
include("conexionbd.php");

$id = $_POST['id'];

// Manejo de archivo PDF
$pdfNombre = null;

if (!empty($_FILES['pdf_bitlocker']['name'])) {

    $carpeta = "uploads/";
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $pdfNombre = time() . "_" . basename($_FILES["pdf_bitlocker"]["name"]);
    $ruta = $carpeta . $pdfNombre;

    move_uploaded_file($_FILES["pdf_bitlocker"]["tmp_name"], $ruta);
}

$sql = "UPDATE activos SET
        serial = :serial,
        placa = :placa,
        categoria = :categoria,
        marca = :marca,
        numero_parte = :numero_parte,
        modelo = :modelo,
        procesador = :procesador,
        memoria = :memoria,
        almacenamiento = :almacenamiento,
        sistema_operativo = :sistema_operativo,
        estado_so = :estado_so,
        hostname = :hostname,
        estado = :estado,
        ubicacion = :ubicacion,
        observacion = :observacion,
        responsable_id = :responsable_id";

if ($pdfNombre) {
    $sql .= ", pdf_bitlocker = :pdf_bitlocker";
}

$sql .= " WHERE id = :id";

$stmt = $conexion->prepare($sql);

$params = [
    ':serial' => $_POST['serial'],
    ':placa' => $_POST['placa'],
    ':categoria' => $_POST['categoria'],
    ':marca' => $_POST['marca'],
    ':numero_parte' => $_POST['numero_parte'],
    ':modelo' => $_POST['modelo'],
    ':procesador' => $_POST['procesador'],
    ':memoria' => $_POST['memoria'],
    ':almacenamiento' => $_POST['almacenamiento'],
    ':sistema_operativo' => $_POST['sistema_operativo'],
    ':estado_so' => $_POST['estado_so'],
    ':hostname' => $_POST['hostname'],
    ':estado' => $_POST['estado'],
    ':ubicacion' => $_POST['ubicacion'],
    ':observacion' => $_POST['observacion'],
    ':responsable_id' => $_POST['responsable_id'] ?: null,
    ':id' => $id
];

if ($pdfNombre) {
    $params[':pdf_bitlocker'] = $pdfNombre;
}

$stmt->execute($params);

header("Location: ../inventario.php");
exit;
?>