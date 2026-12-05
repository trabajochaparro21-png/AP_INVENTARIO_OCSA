<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);
include("conexionbd.php");

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID no válido");
}

$stmt = $conexion->prepare("SELECT * FROM activos WHERE id = ?");
$stmt->execute([$id]);
$activo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$activo) {
    die("Activo no encontrado");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Activo</title>
<link rel="stylesheet" href="../css/editar.css">
</head>
<body>

<div class="container">
<div style="display:flex; justify-content:space-between; align-items:center;">
    <h2>Editar Activo</h2>

    <!-- BOTÓN X -->
    <a href="../inventario.php" class="btn-cerrar">✖</a>
</div>

<form action="actualizar.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= htmlspecialchars($activo['id']) ?>">

<table class="form-table">

<tr>
    <th>Serial *</th>
    <td><input type="text" name="serial" required
        value="<?= htmlspecialchars($activo['serial']) ?>"></td>

    <th>Placa</th>
    <td><input type="text" name="placa"
        value="<?= htmlspecialchars($activo['placa']) ?>"></td>
</tr>

<tr>
    <th>Categoría</th>
    <td><input type="text" name="categoria"
        value="<?= htmlspecialchars($activo['categoria']) ?>"></td>

    <th>Marca</th>
    <td><input type="text" name="marca"
        value="<?= htmlspecialchars($activo['marca']) ?>"></td>
</tr>

<tr>
    <th>Número Parte</th>
    <td><input type="text" name="numero_parte"
        value="<?= htmlspecialchars($activo['numero_parte']) ?>"></td>

    <th>Modelo</th>
    <td><input type="text" name="modelo"
        value="<?= htmlspecialchars($activo['modelo']) ?>"></td>
</tr>

<tr>
    <th>Procesador</th>
    <td><input type="text" name="procesador"
        value="<?= htmlspecialchars($activo['procesador']) ?>"></td>

    <th>Memoria</th>
    <td><input type="text" name="memoria"
        value="<?= htmlspecialchars($activo['memoria']) ?>"></td>
</tr>

<tr>
    <th>Almacenamiento</th>
    <td><input type="text" name="almacenamiento"
        value="<?= htmlspecialchars($activo['almacenamiento']) ?>"></td>

    <th>Sistema Operativo</th>
    <td><input type="text" name="sistema_operativo"
        value="<?= htmlspecialchars($activo['sistema_operativo']) ?>"></td>
</tr>

<tr>
    <th>Estado SO</th>
    <td><input type="text" name="estado_so"
        value="<?= htmlspecialchars($activo['estado_so']) ?>"></td>

    <th>Hostname</th>
    <td><input type="text" name="estado_so"
        value="<?= htmlspecialchars($activo['hostname']) ?>"></td>

</tr>
<tr>
    <th>Ubicación</th>
    <td><input type="text" name="ubicacion"
        value="<?= htmlspecialchars($activo['ubicacion']) ?>"></td>
    <th>Estado</th>
    <td>
        <select name="estado">
            <option value="Disponible" <?= $activo['estado']=='Disponible'?'selected':'' ?>>DISPONIBLE</option>
            <option value="Garantia" <?= $activo['estado']=='Garantia'?'selected':'' ?>>GARANTIA</option>
            <option value="Dado de baja" <?= $activo['estado']=='Dado de baja'?'selected':'' ?>>DADO DE BAJA</option>
            <option value="Asignado" <?= $activo['estado']=='Asignado'?'selected':'' ?>>ASIGNADO</option>
            <option value="Extraviado" <?= $activo['estado']=='Extraviado'?'selected':'' ?>>EXTRAVIADO</option>
            <option value="Backup" <?= $activo['estado']=='Backup'?'selected':'' ?>>BACKUP</option>
            <option value="Hurtado" <?= $activo['estado']=='Hurtado'?'selected':'' ?>>HURTADO</option>
            <option value="Custodia" <?= $activo['estado']=='Custodia'?'selected':'' ?>>CUSTODIA</option>
        </select>
    </td>

</tr>
<tr>

    <th>Responsable ID</th>
    <td><input type="number" name="responsable_id"
        value="<?= htmlspecialchars($activo['responsable_id']) ?>"></td>
</tr>

<tr>
    <th>Observación</th>
    <td colspan="3">
        <textarea name="observacion"><?= htmlspecialchars($activo['observacion']) ?></textarea>
    </td>
</tr>

<tr>
    <td colspan="4" class="center">
        <button type="submit">Actualizar Activo</button>
    </td>
</tr>

</table>

</form>
</div>

</body>
</html>