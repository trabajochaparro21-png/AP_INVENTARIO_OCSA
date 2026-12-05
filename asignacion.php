<?php
require_once "php/auth_check.php";

$nombre = $_SESSION['nombre'];
$rol    = $_SESSION['rol'];
$inicial = strtoupper(substr($nombre, 0, 1));

requireRole(['ROOT', 'ADMIN']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Asignación de Activos</title>
<link rel="stylesheet" href="css/asignacion.css">
</head>

<body>
<?php include("assets/header_A.php"); ?>

<div class="dashboard-content">
  <div class="container">
    <h2>Asignación de Activo</h2>

    <form id="formAsignacion" method="POST" action="php/procesar_asignacion.php">

      <!-- ACTIVO -->
      <div class="form-group">
        <label>Serial del Activo</label>
        <input type="text" id="serial" name="serial" required>
        <div id="activo_msg"></div>
      </div>

      <div class="form-group"><label>Placa</label><input type="text" id="placa" readonly></div>
      <div class="form-group"><label>Categoría</label><input type="text" id="categoria" readonly></div>
      <div class="form-group"><label>Marca</label><input type="text" id="marca" readonly></div>
      <div class="form-group"><label>Modelo</label><input type="text" id="modelo" readonly></div>
      <div class="form-group"><label>Procesador</label><input type="text" id="procesador" readonly></div>
      <div class="form-group"><label>Memoria</label><input type="text" id="memoria" readonly></div>


      <hr>

      <!-- RESPONSABLE -->
      <div class="form-group">
        <label>Cédula Responsable</label>
        <input type="text" id="cedula" name="cedula" required>
        <div id="responsable_msg"></div>
      </div>

      <div class="form-group"><label>Nombre Completo</label><input type="text" id="nombre_completo" name="nombre_completo"></div>
      <div class="form-group"><label>Área</label><input type="text" id="Area" name="Area"></div>
      <div class="form-group"><label>Cargo</label><input type="text" id="Cargo" name="Cargo"></div>
      <div class="form-group"><label>Hostname</label><input type="text" name="hostname" class="form-control" required></div>
      <div class="form-group"><label>Sede / Ubicación</label><input type="text" name="ubicacion" class="form-control"></div>
      <div class="form-group"><label>Observación</label><textarea name="observacion"></textarea></div>

      <button type="submit" class="submit-btn">Asignar Activo</button>
    </form>
  </div>
</div>

<?php include("assets/footer.php"); ?>
<script>
    // Convertir a mayúsculas
document.querySelectorAll("input, textarea").forEach(el => {
    el.addEventListener("input", () => el.value = el.value.toUpperCase());
});

// ===== LIMPIEZA =====
function limpiarActivo() {
    ["placa","categoria","marca","modelo","procesador","memoria"]
    .forEach(id => document.getElementById(id).value = "");

    document.getElementById("activo_msg").innerHTML = "";
    document.getElementById("serial").classList.remove("valid","invalid");
}

function limpiarResponsable() {
    ["nombre_completo","Area","Cargo"].forEach(id => {
        const el = document.getElementById(id);
        el.value = "";
        el.readOnly = false;
    });

    document.getElementById("responsable_msg").innerHTML = "";
    document.getElementById("cedula").classList.remove("valid","invalid");
}

// ===== BUSCAR ACTIVO =====
function buscarActivo() {
    const serial = document.getElementById("serial").value.trim();
    if (!serial) return limpiarActivo();

    fetch("php/ajax_buscar_activo.php?serial=" + encodeURIComponent(serial))
    .then(res => res.json())
    .then(data => {

        if (data.success && data.activo) {
            ["placa","categoria","marca","modelo","procesador","memoria"]
            .forEach(campo => {
                document.getElementById(campo).value = data.activo[campo] ?? "";
            });

            const msg = document.getElementById("activo_msg");

            if (data.activo.responsable_id) {
                msg.innerHTML = '<span class="error">ACTIVO YA ASIGNADO</span>';
                serialEstado("invalid");
            } else {
                msg.innerHTML = '<span class="success">ACTIVO DISPONIBLE</span>';
                serialEstado("valid");
            }

        } else {
            limpiarActivo();
            document.getElementById("activo_msg").innerHTML =
                '<span class="error">Activo no encontrado</span>';
        }
    })
    .catch(() => mostrarAlerta("Error al buscar el activo", "error"));
}

// helper estado serial
function serialEstado(tipo){
    const el = document.getElementById("serial");
    el.classList.remove("valid","invalid");
    el.classList.add(tipo);
}

// ===== BUSCAR RESPONSABLE =====
function buscarResponsable() {
    const cedula = document.getElementById("cedula").value.trim();
    if (!cedula) return limpiarResponsable();

    fetch("php/ajax_buscar_responsable.php?cedula=" + encodeURIComponent(cedula))
    .then(res => res.json())
    .then(data => {

        const nombre = document.getElementById("nombre_completo");
        const area   = document.getElementById("Area");
        const cargo  = document.getElementById("Cargo");

        if (data.success && data.responsable) {

            nombre.value = data.responsable.nombre_completo ?? "";
            area.value   = data.responsable.AREA ?? "";
            cargo.value  = data.responsable.CARGO ?? "";

            [nombre, area, cargo].forEach(el => el.readOnly = true);

            document.getElementById("responsable_msg").innerHTML =
                '<span class="success">Responsable registrado</span>';

            estadoCedula("valid");

        } else {
            limpiarResponsable();

            document.getElementById("responsable_msg").innerHTML =
                '<span class="error">Nuevo responsable, ingrese datos</span>';

            estadoCedula("invalid");
        }
    })
    .catch(() => mostrarAlerta("Error al buscar el responsable", "error"));
}

// helper estado cedula
function estadoCedula(tipo){
    const el = document.getElementById("cedula");
    el.classList.remove("valid","invalid");
    el.classList.add(tipo);
}

// ===== DEBOUNCE =====
let debounceActivo, debounceResponsable;

document.getElementById("serial").addEventListener("input", () => {
    clearTimeout(debounceActivo);
    debounceActivo = setTimeout(buscarActivo, 400);
});

document.getElementById("cedula").addEventListener("input", () => {
    clearTimeout(debounceResponsable);
    debounceResponsable = setTimeout(buscarResponsable, 400);
});

// ===== ALERTAS =====
function mostrarAlerta(mensaje, tipo="info") {
    const alerta = document.createElement("div");
    alerta.className = "alerta-flotante alerta-" + tipo;
    alerta.innerText = mensaje;

    document.body.appendChild(alerta);

    setTimeout(() => alerta.classList.add("show"), 100);

    setTimeout(() => {
        alerta.classList.remove("show");
        setTimeout(() => alerta.remove(), 400);
    }, 4000);
}

// ===== RECIBIR SERIAL DESDE INVENTARIO =====
window.addEventListener("DOMContentLoaded", () => {

    const params = new URLSearchParams(window.location.search);
    const serialURL = params.get("serial");

    if (serialURL) {
        const inputSerial = document.getElementById("serial");

        // Asignar el valor al input
        inputSerial.value = serialURL.toUpperCase();

        // Disparar búsqueda automática (la misma que ya tienes)
        buscarActivo();

        // Opcional: marcar como válido visualmente
        inputSerial.classList.add("valid");
    }

});

</script>