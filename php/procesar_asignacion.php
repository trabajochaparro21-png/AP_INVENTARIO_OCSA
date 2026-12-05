<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);

$conn = new mysqli("localhost","root","","gestion_activos");
$conn->set_charset("utf8mb4");
$conn->begin_transaction();

try {

    // Validación básica de conexión
    if ($conn->connect_error) {
        throw new Exception("Error de conexión a la base de datos");
    }

    // Validar datos POST
    if (
        !isset($_POST['serial']) || trim($_POST['serial']) === '' ||
        !isset($_POST['cedula']) || trim($_POST['cedula']) === '' ||
        !isset($_POST['nombre_completo']) || trim($_POST['nombre_completo']) === ''
    ) {
        throw new Exception("Faltan datos obligatorios para realizar la asignación");
    }

    $serial = strtoupper(trim($_POST['serial']));
    $cedula = trim($_POST['cedula']);
    $nombre = strtoupper(trim($_POST['nombre_completo']));
    $area  = isset($_POST['Area']) ? strtoupper(trim($_POST['Area'])) : '';
    $cargo = isset($_POST['Cargo']) ? strtoupper(trim($_POST['Cargo'])) : '';
    $obs = isset($_POST['observacion']) ? strtoupper(trim($_POST['observacion'])) : "";

    // ==============================
    // OBTENER USUARIO LOGUEADO REAL
    // ==============================
    // Ajustado sin romper tu lógica.
    // Busca primero usuario_id, si no existe intenta id.
    $usuario_movimiento_id = 0;

    if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
        $usuario_movimiento_id = (int) $_SESSION['usuario_id'];
    } elseif (isset($_SESSION['id']) && !empty($_SESSION['id'])) {
        $usuario_movimiento_id = (int) $_SESSION['id'];
    }

    if ($usuario_movimiento_id <= 0) {
        throw new Exception("No se pudo identificar el usuario logueado en la sesión");
    }

    // Buscar activo
    $stmt = $conn->prepare("SELECT id,responsable_id FROM activos WHERE serial=? FOR UPDATE");
    if (!$stmt) {
        throw new Exception("Error preparando consulta del activo");
    }

    $stmt->bind_param("s", $serial);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) {
        throw new Exception("Activo no existe");
    }

    $activo = $res->fetch_assoc();

    if (!empty($activo['responsable_id'])) {
        throw new Exception("Activo ya asignado");
    }

    $activo_id = $activo['id'];
    
// ==========================================
// VALIDAR SI EL RESPONSABLE YA EXISTE
// ==========================================
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE cedula=? LIMIT 1");
if (!$stmt) {
    throw new Exception("Error preparando validación de responsable");
}
$stmt->bind_param("s", $cedula);
$stmt->execute();
$resResponsable = $stmt->get_result();

$existeResponsable = ($resResponsable->num_rows > 0);

// ==========================================
// VALIDAR CHECKLIST SOLO SI NO EXISTE RESPONSABLE
// ==========================================
if (!$existeResponsable) {

    $stmt = $conn->prepare("
        SELECT pdf_generado 
        FROM checklist_alistamiento 
        WHERE serial=? 
        ORDER BY id DESC LIMIT 1
    ");
    if (!$stmt) {
        throw new Exception("Error preparando consulta checklist");
    }

    $stmt->bind_param("s", $serial);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) {
        throw new Exception("Equipo sin checklist");
    }

    $row = $res->fetch_assoc();

    if (empty($row['pdf_generado'])) {
        throw new Exception("Checklist sin PDF");
    }
}
    // Buscar o crear responsable
    $stmt = $conn->prepare("SELECT id FROM responsables WHERE cedula=?");
    if (!$stmt) {
        throw new Exception("Error preparando consulta del responsable");
    }

    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $responsable_id = $res->fetch_assoc()['id'];
    } else {
        $stmt = $conn->prepare("
    INSERT INTO responsables
    (
        cedula,
        nombre_completo,
        AREA,
        CARGO
    )
    VALUES (?,?,?,?)
");

if (!$stmt) {
    throw new Exception("Error preparando inserción del responsable");
}

$stmt->bind_param(
    "ssss",
    $cedula,
    $nombre,
    $area,
    $cargo
);
        $stmt->execute();
        $responsable_id = $stmt->insert_id;
    }

    // Actualizar activo con responsable, estado y observacion

// ==============================
// NUEVOS CAMPOS
// ==============================
$hostname = isset($_POST['hostname']) ? strtoupper(trim($_POST['hostname'])) : "";
$ubicacion = isset($_POST['ubicacion']) ? strtoupper(trim($_POST['ubicacion'])) : "";

if (empty($hostname) || empty($ubicacion)) {
    throw new Exception("Hostname y ubicación son obligatorios");
}

// ==============================
// VALIDAR HOSTNAME ÚNICO
// ==============================
$stmt = $conn->prepare("SELECT id FROM activos WHERE hostname=? AND id<>?");
$stmt->bind_param("si", $hostname, $activo_id);
$stmt->execute();
$resHost = $stmt->get_result();

if ($resHost->num_rows > 0) {
    throw new Exception("El hostname ya está registrado en otro activo");
}

// ==============================
// VALIDAR SI LA CÉDULA EXISTE EN USUARIOS
// ==============================
$estado = "Asignado";

$stmt = $conn->prepare("SELECT id FROM usuarios WHERE cedula=? LIMIT 1");
$stmt->bind_param("s", $cedula);
$stmt->execute();
$res_usuario = $stmt->get_result();

if ($res_usuario->num_rows > 0) {
    $estado = "Disponible";
}

// ==============================
// ACTUALIZAR ACTIVO COMPLETO
// ==============================
$stmt = $conn->prepare("
    UPDATE activos 
    SET responsable_id=?, 
        estado=?, 
        observacion=?, 
        hostname=?, 
        ubicacion=? 
    WHERE id=?
");

if (!$stmt) {
    throw new Exception("Error preparando actualización del activo");
}

$stmt->bind_param(
    "issssi",
    $responsable_id,
    $estado,
    $obs,
    $hostname,
    $ubicacion,
    $activo_id
);

$stmt->execute();

    // Insertar historial con la sesión
    $stmt = $conn->prepare("INSERT INTO historial_asignaciones 
        (activo_id,responsable_id,estado_activo,observacion,usuario_movimiento_id)
        VALUES (?,?,?,?,?)");

    if (!$stmt) {
        throw new Exception("Error preparando inserción en historial");
    }

    $stmt->bind_param("iissi", $activo_id, $responsable_id, $estado, $obs, $usuario_movimiento_id);
    $stmt->execute();

    $conn->commit();

    echo "<script>
        if (confirm('✅ Asignación realizada correctamente.\\n\\n¿Desea realizar otra asignación?')) {
            window.location.href = '../asignacion.php';
        } else {
            window.location.href = '../dashboard_bi/dashboard.php';
        }
    </script>";
    exit;

} catch (Exception $e) {
    $conn->rollback();

    $mensajeError = addslashes($e->getMessage());

    echo "<script>
        alert('❌ Error en la asignación: {$mensajeError}');
        window.location.href = document.referrer ? document.referrer : '../dashboard.php';
    </script>";
    exit;
}
?>