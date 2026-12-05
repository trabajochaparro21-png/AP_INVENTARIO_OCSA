<?php

require '../../../vendor/autoload.php';
require '../../../config/database.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_POST['tabla'])) {
    die("No se recibió la tabla.");
}

if (!isset($_FILES['excel'])) {
    die("No se recibió el archivo.");
}

$tabla = $_POST['tabla'];

$archivo = $_FILES['excel']['tmp_name'];

$excel = IOFactory::load($archivo);

$hoja = $excel->getActiveSheet();

$datos = $hoja->toArray();

if (count($datos) < 2) {
    die("La plantilla no contiene datos.");
}

$campos = array_map('trim', $datos[0]);

unset($datos[0]);

/*
|--------------------------------------------------------------------------
| CAMPOS QUE NO DEBEN ACTUALIZARSE
|--------------------------------------------------------------------------
|
| Agrega aquí campos que quieras proteger.
|
*/

$camposBloqueados = [
    'id',
    'fecha_creacion',
    'usuario_creacion'
];

$insertados = 0;
$actualizados = 0;
$errores = 0;

foreach ($datos as $fila) {

    if (empty(array_filter($fila))) {
        continue;
    }

    $registro = [];

    foreach ($campos as $i => $campo) {

        if (!isset($fila[$i])) {
            $registro[$campo] = null;
        } else {
            $registro[$campo] = trim($fila[$i]);
        }
    }

    $columnas = [];
    $valores = [];
    $updates = [];

    foreach ($registro as $campo => $valor) {

        if (in_array($campo, $camposBloqueados)) {
            continue;
        }

        $valor = $conn->real_escape_string($valor);

        $columnas[] = "`$campo`";

        $valores[] = "'$valor'";

        $updates[] = "`$campo` = VALUES(`$campo`)";
    }

    if (empty($columnas)) {
        continue;
    }

    $sql = "
        INSERT INTO `$tabla`
        (
            " . implode(",", $columnas) . "
        )
        VALUES
        (
            " . implode(",", $valores) . "
        )
        ON DUPLICATE KEY UPDATE
        " . implode(",", $updates);

    if ($conn->query($sql)) {

        if ($conn->affected_rows == 1) {
            $insertados++;
        } elseif ($conn->affected_rows >= 2) {
            $actualizados++;
        }

    } else {

        $errores++;

    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultado de Carga</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-success text-white">
            Resultado de la Carga
        </div>

        <div class="card-body">

            <p>
                <strong>Tabla:</strong>
                <?php echo $tabla; ?>
            </p>

            <p>
                <strong>Registros insertados:</strong>
                <?php echo $insertados; ?>
            </p>

            <p>
                <strong>Registros actualizados:</strong>
                <?php echo $actualizados; ?>
            </p>

            <p>
                <strong>Errores:</strong>
                <?php echo $errores; ?>
            </p>

            <a href="../reportes.php" class="btn btn-primary">
                Volver
            </a>

        </div>

    </div>

</div>

</body>
</html>