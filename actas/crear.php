<?php
session_start();

$codigoActa = 'ACT-' . date('YmdHis');
$fechaActual = date('Y-m-d');

$usuarioActual = $_SESSION['nombre_completo'] ?? 'Usuario';
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Generar Acta</title>

.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

actas.css">

</head>

<body>

<div class="container-fluid py-4">

<div class="card shadow-lg border-0">

<div class="card-header titulo-actas">

<h3 class="mb-0">
<i class="fas fa-file-signature"></i>
Generación de Acta
</h3>

</div>

<div class="card-body">

<form id="formActa">

<div class="row">

<div class="col-md-3 mb-3">

<label class="form-label fw-bold">
Código Acta
</label>

<input
type="text"
class="form-control"
name="codigo"
value="<?= $codigoActa ?>"
readonly>

</div>

<div class="col-md-3 mb-3">

<label class="form-label fw-bold">
Fecha
</label>

<input
type="date"
class="form-control"
value="<?= $fechaActual ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-bold">
Generada Por
</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($usuarioActual) ?>"
readonly>

</div>

</div>

<div class="row">

<div class="col-md-8">

<label class="form-label fw-bold">
Entregado a
</label>

<input
type="text"
name="entregado_a"
class="form-control"
placeholder="Nombre Persona o Proveedor"
required>

</div>

<div class="col-md-4">

<label class="form-label fw-bold">
Tipo Acta
</label>

<select
name="tipo"
class="form-select">

<option value="BAJA">
BAJA
</option>

<option value="GARANTIA">
GARANTÍA
</option>

<option value="OTRA">
OTRA
</option>

</select>

</div>

</div>

<hr>

<h5>

<i class="fas fa-search"></i>

Buscar Activos

</h5>

<div class="row">

<div class="col-md-10">

<input
type="text"
id="buscarSerial"
class="form-control"
placeholder="Digite Serial, Placa o Hostname">

</div>

<div class="col-md-2">

<button
type="button"
id="btnBuscar"
class="btn btn-success w-100">

<i class="fas fa-search"></i>

Buscar

</button>

</div>

</div>

<div class="mt-4">

<table class="table table-hover">

<thead>

<tr>

<th>Serial</th>
<th>Placa</th>
<th>Categoría</th>
<th>Marca</th>
<th>Modelo</th>
<th>Estado</th>
<th></th>

</tr>

</thead>

<tbody id="resultadoBusqueda">

</tbody>

</table>

</div>

<hr>

<h5>

<i class="fas fa-laptop"></i>

Equipos Agregados

</h5>

<table class="table table-bordered">

<thead class="table-success">

<tr>

<th>Serial</th>
<th>Placa</th>
<th>Categoría</th>
<th>Marca</th>
<th>Modelo</th>
<th>Estado</th>
<th></th>

</tr>

</thead>

<tbody id="equiposSeleccionados">

</tbody>

</table>

<div class="mt-4">

<label class="form-label fw-bold">
Observaciones
</label>

<textarea
name="observaciones"
rows="6"
class="form-control"
placeholder="Detalle de la baja, garantía u observaciones adicionales"></textarea>

</div>

<div class="text-end mt-4">

<button
type="submit"
class="btn btn-success btn-lg">

<i class="fas fa-file-pdf"></i>

Generar Acta

</button>

</div>

</form>

</div>

</div>

</div>

assets/js/actas.js

</body>
</html>