<?php
require_once "php/auth_check.php";
requireRole(['ROOT']);

$nombre   = $_SESSION['nombre'];
$rol      = $_SESSION['rol'];
$inicial  = strtoupper(substr($nombre, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desasignación de Activo | Sistema OCENSA</title>

    <!-- CSS General -->
    <link rel="stylesheet" href="css/desasignar.css">

</head>

<body>

<?php include(__DIR__ . "/assets/header_A.php"); ?>

<main class="container-desasignar">

    <section class="card-desasignar">

        <header class="card-header">
            <h2>🔄 Retiro de Activo</h2>
            <p class="descripcion">
                Busque el activo por serial para proceder con su desasignación.
            </p>
        </header>

        <!-- FORMULARIO DE BÚSQUEDA -->
        <form id="formBuscar" class="form-desasignar" autocomplete="off">

            <div class="form-group">
                <label for="serial">Serial del Activo</label>
                <input 
                    type="text" 
                    name="serial" 
                    id="serial" 
                    placeholder="Ingrese el serial del activo"
                    required
                >
            </div>

            <button type="submit" class="btn-primary">
                Buscar Activo
            </button>

        </form>

        <!-- RESULTADO DINÁMICO -->
        <section id="detalleActivo" aria-live="polite"></section>

    </section>

</main>

<?php include(__DIR__ . "/assets/footer.php"); ?>

<!-- ========================= -->
<!-- JAVASCRIPT -->
<!-- ========================= -->
<script>
document.getElementById("formBuscar").addEventListener("submit", function(e){
    e.preventDefault();

    const serialInput = document.getElementById("serial");
    const serial = serialInput.value.trim();

    if(!serial){
        alert("Ingrese el serial del activo");
        serialInput.focus();
        return;
    }

    fetch("php/procesar_busqueda_activo.php", {
        method: "POST",
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: "serial=" + encodeURIComponent(serial)
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("detalleActivo").innerHTML = data;
    })
    .catch(() => {
        document.getElementById("detalleActivo").innerHTML =
            "<div class='error'>Error al buscar el activo.</div>";
    });
});

/* Delegación para botón dinámico */
document.getElementById("detalleActivo").addEventListener("click", function(e){
    if(e.target && e.target.id === "btnDesasignar"){

        const obsInput = document.getElementById("obsRetiro");
        const obs = obsInput.value.trim();

        if(!obs){
            alert("Ingrese una observación");
            obsInput.focus();
            return;
        }

        const formData = new FormData();
        formData.append("activo_id", e.target.dataset.activo);
        formData.append("observacion", obs);

        fetch("php/procesar_desasignacion.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            document.getElementById("detalleActivo").innerHTML = data;
        })
        .catch(() => {
            document.getElementById("detalleActivo").innerHTML =
                "<div class='error'>Error al procesar la desasignación.</div>";
        });
    }
});

// ===== RECIBIR SERIAL DESDE INVENTARIO =====
window.addEventListener("DOMContentLoaded", () => {

    const params = new URLSearchParams(window.location.search);
    const serialURL = params.get("serial");

    if (serialURL) {

        const inputSerial = document.getElementById("serial");

        if (inputSerial) {

            inputSerial.value = serialURL.toUpperCase();

            // Ejecutar automáticamente la búsqueda existente
            const btnBuscar = document.querySelector(
                'button[type="submit"], button, .btn-buscar'
            );

            if (btnBuscar) {
                btnBuscar.click();
            }
        }
    }
});
</script>

</body>
</html>