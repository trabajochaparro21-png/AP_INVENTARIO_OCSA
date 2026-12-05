<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);
require_once "../config.php";

if (isset($_GET['activo_id'])) {
    $activo_id = intval($_GET['activo_id']);

    $res = $conn->query("SELECT nombre_archivo FROM pdf_bitlocker WHERE activo_id = $activo_id");
    while ($row = $res->fetch_assoc()) {
        $archivo = "../uploads/bitlocker/".$row['nombre_archivo'];
        if (file_exists($archivo)) unlink($archivo);
    }

    $conn->query("DELETE FROM pdf_bitlocker WHERE activo_id = $activo_id");
    header("Location: ../bitlocker.php?serial=".$_GET['serial']);
    exit();
}
?>