<?php
require '../db.php';

$id = $_GET['id'];

$sql = "SELECT d.*, a.*
FROM hoja_vida_diagnostico d
JOIN activos a ON d.activo_id = a.id
WHERE d.id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id'=>$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<html>
<head>
<style>
body{
    font-family:'Segoe UI';
    padding:30px;
}

.header{
    border-bottom:3px solid #2563eb;
    margin-bottom:20px;
}

.header h2{
    color:#2563eb;
}

.table{
    width:100%;
    border-collapse:collapse;
}

.table td{
    border:1px solid #ddd;
    padding:10px;
}

.section{
    margin-top:25px;
}

.badge-ok{
    background:#dcfce7;
    color:#166534;
    padding:5px 10px;
    border-radius:20px;
}

.badge-falla{
    background:#fee2e2;
    color:#991b1b;
    padding:5px 10px;
    border-radius:20px;
}
</style>
</head>

<body onload="window.print()">

<div class="header">

    <h2>Reporte de Diagnóstico</h2>

    <p>
        Fecha:
        <?php echo $data['fecha']; ?>
    </p>

</div>
<table class="table">

<tr><td>Serial</td><td><?php echo $data['serial']; ?></td></tr>
<tr><td>Marca</td><td><?php echo $data['marca']; ?></td></tr>
<tr><td>Modelo</td><td><?php echo $data['modelo']; ?></td></tr>

<tr><td>Procesador</td><td><?php echo $data['procesador']; ?></td></tr>
<tr><td>Memoria</td><td><?php echo $data['memoria']; ?></td></tr>
<tr><td>Disco</td><td><?php echo $data['almacenamiento']; ?></td></tr>

<tr><td>Pantalla</td><td><?php echo $data['pantalla']; ?></td></tr>
<tr><td>Carcasa</td><td><?php echo $data['carcasa']; ?></td></tr>
<tr><td>Teclado</td><td><?php echo $data['teclado']; ?></td></tr>

<tr>
<td>Resultado</td>
<td>

<span class="<?php echo $data['resultado']=='OK' ? 'badge-ok':'badge-falla'; ?>">

<?php echo $data['resultado']; ?>

</span>

</td>
</tr>

</table>

<h3>Observaciones</h3>
<p><?php echo $data['observaciones']; ?></p>

</body>
</html>