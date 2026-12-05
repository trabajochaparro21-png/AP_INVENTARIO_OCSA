<?php
session_start();
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$archivo = $_FILES['archivo']['tmp_name'];
$spreadsheet = IOFactory::load($archivo);
$filas = $spreadsheet->getActiveSheet()->toArray();

$_SESSION['excel_data'] = $filas;
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
<div class="card-body">

<h4>👁️ Vista previa</h4>

<div class="table-responsive" style="max-height:400px;">
<table class="table table-bordered table-hover">

<?php foreach ($filas as $i => $fila): ?>
<tr class="<?= $i == 0 ? 'table-dark' : '' ?>">
<?php foreach ($fila as $celda): ?>
<td><?= htmlspecialchars($celda) ?></td>
<?php endforeach; ?>
</tr>
<?php endforeach; ?>

</table>
</div>

<form action="procesar.php" method="POST">
<button class="btn btn-success mt-3">✅ Confirmar actualización</button>
<a href="actualizacion.php" class="btn btn-secondary mt-3">Cancelar</a>
</form>

</div>
</div>

</div>

</body>
</html>