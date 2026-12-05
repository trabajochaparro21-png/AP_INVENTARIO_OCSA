<?php
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST['activo_id']) || empty($_FILES['pdf']['name'])) {
        die("Error: Datos incompletos.");
    }

    $activo_id = intval($_POST['activo_id']);

    if (!is_array($_FILES['pdf']['name'])) {
        $_FILES['pdf'] = [
            'name' => [$_FILES['pdf']['name']],
            'type' => [$_FILES['pdf']['type']],
            'tmp_name' => [$_FILES['pdf']['tmp_name']],
            'error' => [$_FILES['pdf']['error']],
            'size' => [$_FILES['pdf']['size']]
        ];
    }

    for ($i = 0; $i < count($_FILES['pdf']['name']); $i++) {
        $nombreOriginal = basename($_FILES['pdf']['name'][$i]);
        $tipo = $_FILES['pdf']['type'][$i];
        $size = $_FILES['pdf']['size'][$i];
        $tmp_name = $_FILES['pdf']['tmp_name'][$i];

        if ($tipo != "application/pdf") continue;
        if ($size > 5 * 1024 * 1024) continue;
       
        /* Limpiar nombre para evitar caracteres peligrosos */
         $nombreLimpio = preg_replace('/[^A-Za-z0-9_\-.]/', '_', $nombreOriginal);

        $nombreFinal = $nombreLimpio;
        
        $rutaDestino = "../uploads/bitlocker/" . $nombreFinal;

        if (move_uploaded_file($tmp_name, $rutaDestino)) {
            $stmt = $conn->prepare("INSERT INTO pdf_bitlocker (activo_id, nombre_archivo) VALUES (?, ?)");
            $stmt->bind_param("is", $activo_id, $nombreFinal);
            $stmt->execute();
        }
    }

    header("Location: ../bitlocker.php?serial=" . $_GET['serial']);
    exit();
}
?>