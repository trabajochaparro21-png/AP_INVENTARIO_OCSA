<?php
require_once '../php/auth_check.php';
include '../php/conexion.php';

// ✅ DATOS DE SESION
$nombre = $_SESSION['nombre'] ?? 'SOPORTE';
$rol = $_SESSION['rol'] ?? 'SIN_ROL';

// ✅ SERIAL
if(!isset($_GET['serial'])){
    die("Serial no definido");
}

$serial = $_GET['serial'];

// ✅ OBTENER ACTIVO
$stmt = $pdo->prepare("SELECT * FROM activos WHERE serial=?");
$stmt->execute([$serial]);
$activo = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$activo){
    die("Activo no encontrado");
}

// ✅ FECHA AUTOMATICA
$fecha = date('Y-m-d');

// ✅ PASOS DINAMICOS
$pasos = $pdo->query("
SELECT * FROM checklist_parametros
WHERE estado=1
ORDER BY orden ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body {
    background:#f4f6f9;
}
.card {
    border-radius:12px;
}
.table thead {
    background:#343a40;
    color:white;
}
.table td {
    font-size:13px;
}
.header-box {
    background:#0d6efd;
    color:white;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}
.btn-generar {
    background: #007bff;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.btn-generar:hover {
    background: #0056b3;
}

.btn-cancelar {
    background: #dc3545;
    color: #fff;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
}

.btn-cancelar:hover {
    background: #a71d2a;
}
</style>

</head>



<div class="container mt-4">

<div class="card shadow p-4">

<div class="header-box">
<h5>🧾 Checklist de Alistamiento</h5>
<small>Usuario: <?= $nombre ?> | Rol: <?= $rol ?></small>
</div>

<h6><b>Equipo:</b> <?= $serial ?></h6>

<!-- ✅ FORMULARIO CORREGIDO -->
<form method="POST" action="guardar_checklist.php">

<input type="hidden" name="activo_id" value="<?= $activo['id'] ?>">
<input type="hidden" name="nombre" value="<?= $nombre ?>">
<input type="hidden" name="fecha" value="<?= $fecha ?>">

<div class="row mb-3">

<div class="col-md-4">
<label><b>Técnico</b></label>
<input class="form-control" value="<?= $nombre ?>" readonly>
</div>

<div class="col-md-4">
<label><b>Fecha</b></label>
<input class="form-control" value="<?= $fecha ?>" readonly>
</div>

<div class="col-md-4">
<label><b>Serial</b></label>
<input class="form-control" value="<?= $serial ?>" readonly>
</div>

</div>

<!-- ✅ TABLA CHECKLIST -->
<table class="table table-bordered table-hover">

<thead>
<tr>
<th width="10%">Paso</th>
<th>Descripción</th>
<th width="15%">✔</th>
</tr>
</thead>

<tbody>

<?php if(count($pasos) > 0): ?>
    <?php foreach($pasos as $p): ?>
    <tr>
        <td class="text-center"><?= $p['orden'] ?></td>
        <td><?= $p['descripcion'] ?></td>
        <td class="text-center">
            <input type="checkbox" name="paso[<?= $p['id'] ?>]">
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="3" class="text-center text-danger">
⚠ No hay pasos configurados en el sistema
</td>
</tr>
<?php endif; ?>

</tbody>

</table>

<div style="margin-top: 20px; display: flex; gap: 10px;">

    <!-- ✅ BOTÓN GENERAR -->
    <button type="submit" class="btn-generar">
        📄 Generar Checklist PDF
    </button>

    <!--BOTÓN CANCELAR -->
    <a href="../inventario.php" class="btn-cancelar">
        ❌ Cancelar
    </a>

</div>

</form>

</div>
</div>
