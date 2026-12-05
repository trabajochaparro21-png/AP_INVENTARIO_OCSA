<?php
require_once "php/auth_check.php";

$nombre = $_SESSION['nombre'];
$tecnico = $_SESSION['nombre'] ?? 'Usuario';
$usuario_id = $_SESSION['user_id'] ?? 0;
$rol = $_SESSION['rol'];
$inicial = strtoupper(substr($nombre, 0, 1));
?>

<link rel="stylesheet" href="assets/css/h_vida.css">
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
      <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/h_vida.js" defer></script>

<div class="container">

    <!-- ===================================================== -->
    <!-- ENCABEZADO -->
    <!-- ===================================================== -->

    <header class="header">

        <div class="header-content">

            <div class="header-info">

                <h1>
                    Diagnóstico de Equipos
                </h1>
            </div>

        </div>

    </header>

    <!-- ===================================================== -->
    <!-- DASHBOARD -->
    <!-- ===================================================== -->

    <div class="kpi-container">

        <div class="kpi-card total">

            <div class="kpi-label">
                Total Diagnósticos
            </div>

            <h2 id="kpiTotal">0 </h2>

        </div>

        <div class="kpi-card ok">

            <div class="kpi-label">
                Equipos OK
            </div>

            <h2 id="kpiOk">0</h2>

        </div>

        <div class="kpi-card falla">

            <div class="kpi-label">
                Equipos en FALLA
            </div>

            <h2 id="kpiFalla">0</h2>

        </div>

    </div>

    <!-- ===================================================== -->
    <!-- BUSQUEDA DE EQUIPO -->
    <!-- ===================================================== -->

    <div class="card">

        <div class="section-title">
            🔎 Buscar Equipo
        </div>

        <div class="row">

            <input
                id="serial"
                autocomplete="off"
                placeholder="Ingrese serial del equipo">

<button
    class="btn-primary"
    onclick="buscar()">

    <i class="fas fa-search"></i>
    Buscar

</button>

<button
    type="button"
    onclick="cargarHistorial()">

    <i class="fas fa-history"></i>
    Consultar Historial

</button>
        </div>

    </div>

    <!-- ===================================================== -->
    <!-- INFORMACION DEL EQUIPO -->
    <!-- ===================================================== -->
<div class="card">

    <div class="section-title">
        Información del Equipo
    </div>

    <div class="grid">

        <div>

            <label>Marca</label>

            <input
                id="marca"
                disabled>

        </div>

        <div>

            <label>Modelo</label>

            <input
                id="modelo"
                disabled>

        </div>

        <div>

            <label>Procesador</label>

            <input
                id="procesador"
                disabled>

        </div>

        <div>

            <label>Memoria RAM</label>

            <input
                id="memoria"
                disabled>

        </div>

        <div>

            <label>Almacenamiento</label>

            <input
                id="almacenamiento"
                disabled>

        </div>

    </div>

</div>

<!-- ========================================= -->
<!-- DIAGNÓSTICO AVANZADO (COLAPSABLE) -->
<!-- ========================================= -->

<div class="card shadow-sm mb-3">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h6 class="mb-0">
            <i class="fas fa-stethoscope me-2"></i>
            Diagnóstico Técnico
        </h6>

        <button
            class="btn btn-outline-primary btn-sm"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#panelDiagnostico">

            <i class="fas fa-chevron-down"></i>
            Mostrar / Ocultar

        </button>

    </div>

<div id="panelDiagnostico" class="collapse">

    <div class="card-body">

<!-- ===================================================== -->
<!-- ESTADO FISICO -->
<!-- ===================================================== -->

<div class="card">

    <div class="section-title">
        Estado Físico
    </div>

    <div class="grid">

        <div>

            <label>Pantalla</label>

            <select id="pantalla">
                <option>Bueno</option>
                <option>Aceptable</option>
                <option>Malo</option>
            </select>

        </div>

        <div>

            <label>Carcasa</label>

            <select id="carcasa">
                <option>Bueno</option>
                <option>Aceptable</option>
                <option>Malo</option>
            </select>

        </div>

        <div>

            <label>Teclado</label>

            <select id="teclado">
                <option>Bueno</option>
                <option>Aceptable</option>
                <option>Malo</option>
            </select>

        </div>

        <div>

            <label>Touchpad</label>

            <select id="touchpad">
                <option>Bueno</option>
                <option>Aceptable</option>
                <option>Malo</option>
            </select>

        </div>

    </div>

</div>

<!-- ===================================================== -->
<!-- ESTADO DE HARDWARE -->
<!-- ===================================================== -->

<div class="card">

    <div class="section-title">
        Estado de Hardware
    </div>

    <div class="grid">

        <div>

            <label>Procesador (CPU)</label>

            <select id="cpu">
                <option>Bueno</option>
                <option>Aceptable</option>
                <option>Malo</option>
            </select>

        </div>

        <div>

            <label>Memoria RAM</label>

            <select id="ram_estado">
                <option>Bueno</option>
                <option>Aceptable</option>
                <option>Malo</option>
            </select>

        </div>

        <div>

            <label>Disco Duro</label>

            <select id="disco_estado">
                <option>Bueno</option>
                <option>Aceptable</option>
                <option>Malo</option>
            </select>

        </div>

    </div>

    <hr>

    <div class="grid">

        <div>

            <label>Uso CPU (%)</label>

            <input
                id="uso_cpu"
                type="number"
                min="0"
                max="100"
                placeholder="0 - 100">

        </div>

        <div>

            <label>Uso RAM (%)</label>

            <input
                id="uso_ram"
                type="number"
                min="0"
                max="100"
                placeholder="0 - 100">

        </div>

        <div>

            <label>Uso Disco (%)</label>

            <input
                id="uso_disco"
                type="number"
                min="0"
                max="100"
                placeholder="0 - 100">

        </div>

        <div>

            <label>Temperatura CPU (°C)</label>

            <input
                id="temp_cpu"
                type="number"
                min="0"
                placeholder="Temperatura">

        </div>

    </div>

</div>

<!-- ===================================================== -->
<!-- RESULTADO -->
<!-- ===================================================== -->

<div class="card">

    <div class="section-title">
        Resultado Final
    </div>

    <div class="grid">

        <div>

            <label>Estado del Equipo</label>

            <select id="resultado">

                <option value="OK">
                    OK
                </option>

                <option value="FALLA">
                    FALLA
                </option>

            </select>

        </div>

    </div>

</div>

<!-- ===================================================== -->
<!-- OBSERVACIONES -->
<!-- ===================================================== -->

<div class="card">

    <div class="section-title">
        Observaciones del Diagnóstico
    </div>

    <textarea
        id="obs"
        rows="5"
        placeholder="Ingrese observaciones, novedades encontradas, acciones realizadas o recomendaciones técnicas">
    </textarea>

    <div style="margin-top:15px;">

        <label>
            Técnico Responsable
        </label>

        <input
            id="tecnico"
            disabled>

    </div>

</div>

<!-- ===================================================== -->
<!-- ACCIONES -->
<!-- ===================================================== -->

<div class="card">

    <div class="section-title">
        Acciones
    </div>

    <div class="acciones-container">

        <button
            class="btn-primary"
            onclick="guardar()">

            <i class="fas fa-save"></i>
            Guardar Diagnóstico

        </button>

    </div>

</div>
<!-- ===================================================== -->
<!-- EVIDENCIAS -->
<!-- ===================================================== -->

<div class="card">

    <div class="section-title">
        Evidencias Fotográficas
    </div>

    <label>
        Adjuntar Evidencias
    </label>

    <div class="row">

        <input
            type="file"
            id="file"
            accept="image/*"
            multiple>


<button
    class="btn-primary"
    onclick="subirArchivo()">

    <i class="fas fa-camera"></i>
    Subir Evidencia

</button>


    </div>

    <div class="preview-container">

        <img
            id="preview"
            class="preview"
            style="display:none">

    </div>

</div>

    </div>

</div>
<!-- ===================================================== -->
<!-- DIAGNOSTICOS REGISTRADOS -->
<!-- ===================================================== -->

<div class="card">

    <div class="section-title">
        Diagnósticos Registrados
    </div>

    <div class="tabla-wrapper">

        <table
            class="tabla-diagnosticos">

            <thead>


                <tr>

                    <th>Serial</th>

                    <th>Marca</th>

                    <th>Modelo</th>

                    <th>Estado Actual</th>

                    <th>Diagnósticos</th>

                    <th>Evidencias</th>

                    <th>Días</th>

                    <th>Acciones</th>

                </tr>


            </thead>

            <tbody id="tablaDiagnosticosBody">

            </tbody>

        </table>

    </div>

</div>

<div id="modalHistorial" class="modal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>
                Historial del Equipo
            </h2>

            <span
                class="close"
                onclick="cerrarHistorial()">

                ✖

            </span>

        </div>

        <div id="historialContenido"></div>

    </div>

</div>

<div id="modalHistorialEquipo" class="modal">

    <div
        class="modal-content"
        style="max-width:1200px;">

        <div class="modal-header">

            <h2>
                Historial de Diagnósticos
            </h2>

            <span
                class="close"
                onclick="cerrarHistorialEquipo()">

                ✖

            </span>

        </div>

        <div
            id="contenidoHistorialEquipo">

        </div>

    </div>

</div>


<div id="modalGaleria" class="modal">

    <div class="modal-content galeria-modal">

        <div class="modal-header">

            <h2>
                <i class="fa-solid fa-images"></i>
                Galería de Evidencias
            </h2>

            <span
                class="close"
                onclick="cerrarGaleria()">

                <i class="fa-solid fa-xmark"></i>

            </span>

        </div>

        <!-- VISOR PRINCIPAL -->

        <div class="viewer">

            <button
                class="nav prev"
                onclick="cambiarSlide(-1)"
                title="Anterior">

                <i class="fa-solid fa-chevron-left"></i>

            </button>

            <img
                id="imagenPrincipal"
                class="img-principal"
                alt="Evidencia">

            <button
                class="nav next"
                onclick="cambiarSlide(1)"
                title="Siguiente">

                <i class="fa-solid fa-chevron-right"></i>

            </button>

        </div>

        <!-- ACCIONES -->

        <div class="acciones-galeria">

            <button
                id="btnEliminarEvidencia"
                class="btn-eliminar-principal"
                style="display:none;">

                <i class="fa-solid fa-trash"></i>

                Eliminar Evidencia

            </button>

        </div>

        <!-- MINIATURAS -->

        <div
            id="miniaturas"
            class="miniaturas-grid">

        </div>

    </div>

</div>
<div
    class="modal fade"
    id="modalEvidencias">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5>
                    Anexar Evidencias
                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

<div class="modal-body">

    <div
        id="galeriaActual"
        class="mb-3">
    </div>

    <input
        type="hidden"
        id="diagnosticoCarga">

    <input
        type="file"
        id="fileCarga"
        multiple
        class="form-control">

</div>

            <div class="modal-footer">

                <button
                    class="btn btn-success"
                    onclick="subirEvidenciaExistente()">

                    Guardar Evidencias

                </button>

            </div>

        </div>

    </div>

</div>
<script>

const usuarioActual = {

    id: <?= $usuario_id ?>,

    nombre: "<?= $tecnico ?>"

};

document.addEventListener("DOMContentLoaded", ()=>{

    document.getElementById(
        "tecnico"
    ).value = usuarioActual.nombre;

    cargarDashboard();

    if(
        typeof cargarDiagnosticosRegistrados
        === "function"
    ){
        cargarDiagnosticosRegistrados();
    }

});

function cerrarHistorial(){

    document
        .getElementById(
            "modalHistorial"
        )
        .style.display = "none";
}

function cerrarGaleria(){

    document
        .getElementById(
            "modalGaleria"
        )
        .style.display = "none";
}

function cerrarHistorialEquipo(){

    document
        .getElementById(
            "modalHistorialEquipo"
        )
        .style.display = "none";

}
function abrirCargaEvidencias(id){

    document
        .getElementById(
            "diagnosticoCarga"
        )
        .value = id;

    new bootstrap.Modal(
        document.getElementById(
            "modalEvidencias"
        )
    ).show();
}

async function subirEvidenciaExistente(){

    let diagnostico =
        document.getElementById(
            "diagnosticoCarga"
        ).value;

    let archivos =
        document.getElementById(
            "fileCarga"
        ).files;

    if(
        archivos.length === 0
    ){

        mostrarMensaje(
            "Seleccione imágenes",
            "error"
        );

        return;
    }

    try{

        for(
            let i = 0;
            i < archivos.length;
            i++
        ){

            let form =
                new FormData();

            form.append(
                "archivo",
                archivos[i]
            );

            form.append(
                "diagnostico_id",
                diagnostico
            );

            await fetch(
                "php/h_vida/subir_imagen.php",
                {
                    method:"POST",
                    body:form
                }
            );
        }

        mostrarMensaje(
            "Evidencias anexadas correctamente",
            "success"
        );

    }catch(error){

        console.error(error);

        mostrarMensaje(
            "Error al subir evidencias",
            "error"
        );
    }
}


</script>