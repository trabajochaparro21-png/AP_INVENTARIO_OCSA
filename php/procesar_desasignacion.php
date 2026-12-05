<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);
$conn = new mysqli("localhost","root","","gestion_activos");
if($conn->connect_error) die("<span class='error'>❌ Error de conexión</span>");

$activo_id = isset($_POST['activo_id']) ? intval($_POST['activo_id']) : 0;
$observacion = isset($_POST['observacion']) ? strtoupper(trim($_POST['observacion'])) : '';
$usuario_movimiento_id = 1; // En producción, usar $_SESSION['usuario_id']

if(!$activo_id){
    echo "<span class='error'>❌ Activo no válido</span>";
    exit;
}

try{
    $conn->begin_transaction();

    // Bloquear activo
    $stmt = $conn->prepare("SELECT id,responsable_id,estado FROM activos WHERE id=? FOR UPDATE");
    $stmt->bind_param("i",$activo_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows==0) throw new Exception("Activo no existe");

    $activo = $res->fetch_assoc();
    if(!$activo['responsable_id']) throw new Exception("El activo ya está disponible");

    $responsable_id = $activo['responsable_id'];

    // 🔹 Actualizar historial existente en vez de insertar uno nuevo
    $stmt = $conn->prepare("
        UPDATE historial_asignaciones 
        SET fecha_desasignacion = NOW(), 
            estado_activo = ?, 
            observacion = ?, 
            usuario_movimiento_id = ? 
        WHERE activo_id=? AND fecha_desasignacion IS NULL
    ");
    $nuevo_estado = "DISPONIBLE";
    $stmt->bind_param("ssii", $nuevo_estado, $observacion, $usuario_movimiento_id, $activo_id);
    $stmt->execute();

    // Actualizar activo
    $stmt = $conn->prepare("UPDATE activos SET responsable_id=NULL, estado=?, observacion=? WHERE id=?");
    $stmt->bind_param("ssi",$nuevo_estado,$observacion,$activo_id);
    $stmt->execute();
    $res = $conn->query("
SELECT pdf_generado 
FROM checklist_alistamiento
WHERE activo_id=$activo_id
ORDER BY id DESC LIMIT 1
");

if($res->num_rows > 0){
    $pdf = $res->fetch_assoc()['pdf_generado'];
    if(file_exists($pdf)){
        unlink($pdf);
    }
}

$conn->query("DELETE FROM checklist_alistamiento WHERE activo_id=$activo_id");
    $conn->commit();

    echo "<span class='success'>✔ Activo desasignado correctamente</span>";

}catch(Exception $e){
    $conn->rollback();
    echo "<span class='error'>❌ ".$e->getMessage()."</span>";
}

$conn->close();
?>