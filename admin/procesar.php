<?php
session_start();
require '../php/conexion.php';

$filas = $_SESSION['excel_data'];

$encabezados = array_map('strtolower', $filas[0]);

$columnasPermitidas = [
    'placa','categoria','marca','numero_parte','modelo',
    'procesador','memoria','almacenamiento','sistema_operativo',
    'estado_so','estado','ubicacion','observacion'
];

$actualizados = 0;
$errores = [];

try {

    $conexion->beginTransaction();

    for ($i = 1; $i < count($filas); $i++) {

        $data = array_combine($encabezados, $filas[$i]);

        if (empty($data['serial'])) continue;

        $serial = $data['serial'];

        $campos = [];
        $valores = [];

        foreach ($data as $col => $val) {
            if ($col == 'serial') continue;

            if (in_array($col, $columnasPermitidas) && $val !== '') {
                $campos[] = "$col = ?";
                $valores[] = $val;
            }
        }

        if ($campos) {
            $sql = "UPDATE activos SET " . implode(",", $campos) . " WHERE serial=?";
            $valores[] = $serial;

            $stmt = $conexion->prepare($sql);
            $stmt->execute($valores);

            $actualizados++;
        }
    }

    $conexion->commit();

} catch (Exception $e) {
    $conexion->rollBack();
    $errores[] = $e->getMessage();
}

session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
<div class="card-body text-center">

<h3>📊 Resultado del proceso</h3>

<div class="alert alert-success">
    ✅ Registros actualizados: <?= $actualizados ?>
</div>

<?php if ($errores): ?>
<div class="alert alert-danger">
    ❌ Errores:
    <ul>
    <?php foreach ($errores as $e): ?>
        <li><?= $e ?></li>
    <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<a href="index.php" class="btn btn-primary">Volver</a>

</div>
</div>

</div>

</body>
</html>