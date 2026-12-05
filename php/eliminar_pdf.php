<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);
require_once "../config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $res = $conn->query("SELECT nombre_archivo, activo_id FROM pdf_bitlocker WHERE id = $id");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $archivo = "../uploads/bitlocker/".$row['nombre_archivo'];
        if (file_exists($archivo)) unlink($archivo);

        $conn->query("DELETE FROM pdf_bitlocker WHERE id = $id");
        header("Location: ../bitlocker.php?serial=".$_GET['serial']);
        exit();
    }
}
?>