<?php
include '../php/conexion.php';

/* =========================
   INSERTAR PASO
========================= */
if(isset($_POST['nombre'])){
    $stmt = $pdo->prepare("
    INSERT INTO checklist_parametros (nombre, descripcion, orden)
    VALUES (?,?,?)");
    $stmt->execute([
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['orden']
    ]);
}

/* =========================
   ELIMINAR PASO
========================= */
if(isset($_GET['del'])){
    $id = intval($_GET['del']);
    $stmt = $pdo->prepare("DELETE FROM checklist_parametros WHERE id=?");
    $stmt->execute([$id]);
}

/* =========================
   ELIMINAR PDF CHECKLIST
========================= */
if(isset($_GET['delpdf'])){
    $id = intval($_GET['delpdf']);

    // Buscar ruta PDF
    $stmt = $pdo->prepare("SELECT pdf_generado FROM checklist_alistamiento WHERE id=?");
    $stmt->execute([$id]);
    $pdf = $stmt->fetchColumn();

    // eliminar archivo
    if($pdf && file_exists($pdf)){
        unlink($pdf);
    }

    // limpiar registro
    $stmt = $pdo->prepare("
    UPDATE checklist_alistamiento 
    SET pdf_generado = NULL, estado='PENDIENTE'
    WHERE id=?
    ");
    $stmt->execute([$id]);
}

/* =========================
   BUSCAR SERIAL
========================= */
$activo = null;
$checklist = null;

if(isset($_GET['serial_busqueda'])){

    $serial_busqueda = trim($_GET['serial_busqueda']);

    // Buscar activo
    $stmt = $pdo->prepare("SELECT * FROM activos WHERE serial=?");
    $stmt->execute([$serial_busqueda]);
    $activo = $stmt->fetch(PDO::FETCH_ASSOC);

    // Buscar checklist
    if($activo){
        $stmt = $pdo->prepare("
        SELECT * FROM checklist_alistamiento
        WHERE serial=? ORDER BY id DESC LIMIT 1
        ");
        $stmt->execute([$activo['serial']]);
        $checklist = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

/* =========================
   LISTADO PASOS
========================= */
$datos = $pdo->query("
SELECT * FROM checklist_parametros ORDER BY orden ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<title>Admin Checklist</title>


<style>
body{ background:#eef2f7; }

.card{
    border-radius:12px;
}
/* CONTENEDOR */
.container{
    width:95%;
    max-width:1200px;
    margin:auto;
}

.mt-4{margin-top:1.5rem;}
.mt-3{margin-top:1rem;}

.mb-4{margin-bottom:1.5rem;}

.p-4{
    padding:1.5rem;
}

/* CARD */
.card{
    background:#fff;
    border:1px solid #dee2e6;
    border-radius:10px;
}

.shadow{
    box-shadow:0 .5rem 1rem rgba(0,0,0,.15);
}

/* GRID */
.row{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.g-2{
    gap:.5rem;
}

.col-md-2{flex:0 0 16.66%;}
.col-md-3{flex:0 0 25%;}
.col-md-5{flex:0 0 41.66%;}
.col-md-6{flex:0 0 50%;}

@media (max-width:768px){
    .col-md-2,
    .col-md-3,
    .col-md-5,
    .col-md-6{
        flex:0 0 100%;
    }
}

/* INPUTS */
.form-control{
    width:100%;
    padding:.65rem .85rem;
    border:1px solid #ced4da;
    border-radius:6px;
    font-size:14px;
    box-sizing:border-box;
}

.form-control:focus{
    outline:none;
    border-color:#198754;
    box-shadow:0 0 0 3px rgba(25,135,84,.15);
}

/* BOTONES */
.btn{
    display:inline-block;
    padding:.55rem 1rem;
    border:none;
    border-radius:6px;
    text-decoration:none;
    cursor:pointer;
    font-size:14px;
    font-weight:500;
    transition:.2s;
}

.btn-sm{
    padding:.35rem .7rem;
    font-size:13px;
}

.btn-primary{
    background:#198754;
    color:#fff;
}

.btn-primary:hover{
    background:#157347;
}

.btn-success{
    background:#198754;
    color:#fff;
}

.btn-success:hover{
    background:#157347;
}

.btn-danger{
    background:#dc3545;
    color:#fff;
}

.btn-danger:hover{
    background:#bb2d3b;
}

.w-100{
    width:100%;
}

/* ALERTAS */
.alert{
    padding:1rem;
    border-radius:6px;
    margin-bottom:1rem;
}

.alert-success{
    background:#d1e7dd;
    color:#0f5132;
    border:1px solid #badbcc;
}

.alert-danger{
    background:#f8d7da;
    color:#842029;
    border:1px solid #f5c2c7;
}

/* BADGE */
.badge{
    display:inline-block;
    padding:.4rem .7rem;
    border-radius:6px;
    font-size:.85rem;
    font-weight:600;
}

.bg-warning{
    background:#ffc107;
}

.text-dark{
    color:#212529;
}

/* TABLAS */
.table{
    width:100%;
    border-collapse:collapse;
}

.table th,
.table td{
    padding:.75rem;
    border:1px solid #dee2e6;
}

.table-bordered{
    border:1px solid #dee2e6;
}

.table-hover tbody tr:hover{
    background:#f8f9fa;
}
.header{
    background:#198754;
    color:white;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
}

.table th{
    background:#198754;
    color:white;
}

.acciones a{
    margin-right:5px;
}
</style>

</head>
<?php include("../assets/header_A.php"); ?>

<div class="container mt-4">

<div class="card shadow p-4">

<div class="header">
<h4>⚙ Administración Checklist</h4>
</div>

<!-- ================= BUSCADOR ================= -->
<form method="GET" class="row mb-4">

<div class="col-md-6">
<input type="text"
name="serial_busqueda"
class="form-control"
placeholder="🔍 Buscar equipo por serial..."
required>
</div>

<div class="col-md-3">
<button class="btn btn-primary w-100">Buscar</button>
</div>

</form>

<!-- ================= RESULTADO BUSQUEDA ================= -->
<?php if($activo): ?>

<div class="alert alert-success">

<b>Equipo encontrado:</b> <?= $activo['serial'] ?>

<div class="mt-3 acciones">

<!-- ✅ IR A CHECKLIST -->
<a href="../checklist/checklist.php?serial=<?= $activo['serial'] ?>"
class="btn btn-success btn-sm">
✅ Ir a Checklist
</a>

<?php if(!empty($checklist['pdf_generado'])): ?>

<!-- ✅ VER PDF -->
<a href="../checklist/pdf_checklist/<?= basename($checklist['pdf_generado']) ?>"
target="_blank"
class="btn btn-primary btn-sm">
👁 Ver PDF
</a>

<!-- ✅ ELIMINAR PDF -->
<a href="admin_checklist.php?delpdf=<?= $checklist['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('¿Eliminar PDF del checklist?')">
🗑 Eliminar PDF
</a>

<?php else: ?>

<span class="badge bg-warning text-dark">
⚠ No tiene checklist generado
</span>

<?php endif; ?>

</div>

</div>

<?php elseif(isset($_GET['serial_busqueda'])): ?>

<div class="alert alert-danger">
❌ No se encontró el equipo
</div>

<?php endif; ?>

<hr>

<!-- ================= FORM PASOS ================= -->
<form method="POST" class="row g-2 mb-4">

<div class="col-md-3">
<input name="nombre" class="form-control" placeholder="Nombre paso" required>
</div>

<div class="col-md-5">
<input name="descripcion" class="form-control" placeholder="Descripción completa" required>
</div>

<div class="col-md-2">
<input name="orden" type="number" class="form-control" placeholder="Orden" required>
</div>

<div class="col-md-2">
<button class="btn btn-success w-100">Agregar</button>
</div>

</form>

<!-- ================= TABLA PASOS ================= -->
<table class="table table-bordered table-hover">

<thead>
<tr>
<th>#</th>
<th>Descripción</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

<?php foreach($datos as $d): ?>
<tr>
<td><?= $d['orden'] ?></td>
<td><?= $d['descripcion'] ?></td>
<td>

<a href="admin_checklist.php?del=<?= $d['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('¿Eliminar este paso?')">
🗑 Eliminar
</a>

</td>
</tr>
<?php endforeach; ?>

</tbody>

</table>

</div>
</div>
    <!-- ================= FOOTER ================= -->
    <?php include("../assets/footer.php"); ?>
