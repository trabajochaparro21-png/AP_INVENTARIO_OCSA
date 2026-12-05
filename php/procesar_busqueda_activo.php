<?php
$conn = new mysqli("localhost","root","","gestion_activos");
if($conn->connect_error) die("<span class='error'>❌ Error de conexión</span>");

$serial = isset($_POST['serial']) ? strtoupper(trim($_POST['serial'])) : '';

if(!$serial){
    echo "<span class='error'>❌ Debes ingresar el serial</span>";
    exit;
}

// Buscar activo con responsable
$stmt = $conn->prepare("SELECT a.id AS activo_id, a.serial, a.estado, a.observacion, r.id AS resp_id, r.cedula, r.nombre_completo
                        FROM activos a
                        LEFT JOIN responsables r ON a.responsable_id = r.id
                        WHERE a.serial=?");
$stmt->bind_param("s",$serial);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows==0){
    echo "<span class='error'>❌ Activo no existe</span>";
    exit;
}

$activo = $res->fetch_assoc();

// Si no tiene responsable
if(!$activo['resp_id']){
    echo "<span class='error'>❌ El activo ya está disponible, no tiene responsable asignado</span>";
    exit;
}

// Mostrar datos y botón de desasignación
?>
<div style="border:1px solid #ccc; padding:15px; border-radius:6px; background:#f9f9f9;">
    <p><strong>Serial:</strong> <?php echo $activo['serial']; ?></p>
    <p><strong>Estado:</strong> <?php echo $activo['estado']; ?></p>
    <p><strong>Responsable:</strong> <?php echo $activo['nombre_completo']." (".$activo['cedula'].")"; ?></p>
    <p><strong>Observación actual:</strong> <?php echo $activo['observacion']; ?></p>

    <label>Observación de retiro</label>
    <textarea id="obsRetiro" style="width:100%; margin-top:5px;"></textarea>

    <button id="btnDesasignar" data-activo="<?php echo $activo['activo_id']; ?>">Desasignar</button>
    <div id="mensajeDesasignacion" style="margin-top:10px;"></div>
</div>

<script>
document.getElementById("btnDesasignar").addEventListener("click", function(){
    let obs = document.getElementById("obsRetiro").value.trim();
    if(!obs){
        alert("Ingrese una observación");
        return;
    }

    let formData = new FormData();
    formData.append("activo_id", this.dataset.activo);
    formData.append("observacion", obs);

    fetch("procesar_desasignacion.php", {
        method:"POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("detalleActivo").innerHTML = data;
    });
});
</script>