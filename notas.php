<?php
require_once "php/auth_check.php";
requireRole(['ROOT','ADMIN','BASICO']);
require_once "php/conexionbd.php";

$usuario_id = $_SESSION['id'];

$sql = $conexion->prepare("
    SELECT id, titulo, color 
    FROM notas 
    WHERE usuario_id=? 
    ORDER BY fecha_actualizacion DESC
");
$sql->execute([$usuario_id]);
$notas = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Notas</title>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link rel="stylesheet" href="css/notas_pro.css">

</head>
<body>

<?php include("assets/header_A.php"); ?>

<main class="main-content">

<div class="mod-notas">

<div class="notas-app">

<!-- SIDEBAR -->
<aside class="notas-sidebar">

<button onclick="crearNota()" class="btn-nueva">+ Nueva Nota</button>

<input type="text" id="buscar" placeholder="Buscar nota...">

<div id="listaNotas">
<?php foreach($notas as $n): ?>
    <div class="nota-item color-<?= $n['color'] ?>"
         data-id="<?= $n['id'] ?>"
         data-color="<?= $n['color'] ?>"
         onclick="cargarNota(<?= $n['id'] ?>)">
         
        <span class="nota-color-indicator"></span>
        <?= htmlspecialchars($n['titulo']) ?>
    </div>
<?php endforeach; ?>
</div>

</aside>

<!-- EDITOR -->
<section class="editor-container">

<input type="hidden" id="nota_id">

<input type="text" id="titulo" placeholder="Título de la nota...">

<select id="colorNota">
    <option value="default">⚪ Default</option>
    <option value="rojo">🔴 Rojo</option>
    <option value="azul">🔵 Azul</option>
    <option value="verde">🟢 Verde</option>
    <option value="amarillo">🟡 Amarillo</option>
    <option value="morado">🟣 Morado</option>
</select>

<div id="editor"></div>

<div class="acciones">
<button class="btn-guardar" onclick="guardarNota()">💾 Guardar</button>
<button class="btn-eliminar" onclick="eliminarNota()">🗑️ Eliminar</button>
</div>

</section>

</div>
</div>

</main>

<?php include("assets/footer.php"); ?>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="js/notas_pro.js"></script>

</body>
</html>