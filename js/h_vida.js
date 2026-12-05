let diagnostico_id = null;
let activo = null;
let diagnosticosCache = {};
let evidenciaActual = null;
let diagnosticoGaleriaActual = null;

/* ==========================
   BUSCAR EQUIPO
========================== */

async function buscar(){

    const serial = document
        .getElementById("serial")
        .value
        .trim();

    if(serial === ""){

        mostrarMensaje(
            "Ingrese un serial",
            "error"
        );

        return;
    }

    try{

        const res = await fetch(
            `php/h_vida/buscar_activo.php?serial=${encodeURIComponent(serial)}`
        );

        if(!res.ok){
            throw new Error("Error de conexión");
        }

        const data = await res.json();

        if(!data || !data.id){

            mostrarMensaje(
                "No se encontró el equipo",
                "error"
            );

            return;
        }

        activo = data;

        document.getElementById("marca").value =
            data.marca || "";

        document.getElementById("modelo").value =
            data.modelo || "";

        document.getElementById("procesador").value =
            data.procesador || "";

        document.getElementById("memoria").value =
            data.memoria || "";

        document.getElementById("almacenamiento").value =
            data.almacenamiento || "";

        mostrarMensaje(
            "Equipo encontrado correctamente",
            "success"
        );

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            "Error al buscar equipo",
            "error"
        );

    }

}

/* ==========================
   CALCULAR RESULTADO
========================== */

function calcularResultado(){

    const estados = [

        document.getElementById("pantalla").value,
        document.getElementById("carcasa").value,
        document.getElementById("teclado").value,
        document.getElementById("cpu").value,
        document.getElementById("ram_estado").value,
        document.getElementById("disco_estado").value

    ];

    document.getElementById("resultado").value =
        estados.includes("Malo")
        ? "FALLA"
        : "OK";

}

/* ==========================
   HISTORIAL DEL EQUIPO
========================== */

async function cargarHistorial(){

    const serial =
        document.getElementById("serial").value.trim();

    if(!serial){

        mostrarMensaje(
            "Ingrese un serial",
            "error"
        );

        return;
    }

    try{

        const res =
            await fetch(
                `php/h_vida/historial.php?serial=${encodeURIComponent(serial)}`
            );

        if(!res.ok){

            throw new Error(
                "Error cargando historial"
            );
        }

        const response =
            await res.json();

        if(!response.success){

            throw new Error(
                response.error ||
                "Error obteniendo historial"
            );
        }

        const data =
            response.data;

        let html = `

        <table class="table table-hover table-bordered">

            <thead>

                <tr>

                    <th>Fecha</th>
                    <th>Resultado</th>
                    <th>CPU</th>
                    <th>RAM</th>
                    <th>Disco</th>
                    <th>Técnico</th>
                    <th>Días</th>
                    <th>Evidencias</th>

                </tr>

            </thead>

            <tbody>

        `;

        if(data.length === 0){

            html += `

            <tr>

                <td colspan="8">

                    No hay registros

                </td>

            </tr>

            `;
        }

        data.forEach(d=>{

            html += `

            <tr>

                <td>
                    ${d.fecha}
                </td>

                <td>

                    <span class="${
                        d.resultado === "OK"
                        ? "estado-ok"
                        : "estado-falla"
                    }">

                        ${d.resultado}

                    </span>

                </td>

                <td>
                    ${d.cpu_estado || ""}
                </td>

                <td>
                    ${d.ram_estado || ""}
                </td>

                <td>
                    ${d.disco_estado || ""}
                </td>

                <td>
                    ${d.tecnico || ""}
                </td>

                <td>
                    ${d.dias}
                </td>

                <td>

                    <button
                        class="btn-evidencias"
                        onclick="verEvidencias(${d.id})">

                        <i class="fas fa-images"></i>
                        Evidencias

                    </button>

                </td>

            </tr>

            `;

        });

        html += `
            </tbody>
        </table>
        `;

        document
            .getElementById(
                "historialContenido"
            )
            .innerHTML = html;

        document
            .getElementById(
                "modalHistorial"
            )
            .style.display = "block";

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            error.message ||
            "Error cargando historial",
            "error"
        );

    }

}

/* ==========================
   GALERIA DE EVIDENCIAS
========================== */

let imagenesGaleria = [];
let indexActual = 0;

function renderGaleria(){

    const principal =
        document.getElementById(
            "imagenPrincipal"
        );

    const miniaturas =
        document.getElementById(
            "miniaturas"
        );

    if(!imagenesGaleria.length){
        return;
    }

    evidenciaActual =
        imagenesGaleria[indexActual];

    principal.src =
        `uploads/evidencias/${evidenciaActual.archivo}`;

    // limpiar miniaturas
    miniaturas.innerHTML = "";

    imagenesGaleria.forEach((img, i)=>{

        const thumb =
            document.createElement("div");

        thumb.className =
            `thumb ${
                i === indexActual
                ? "active"
                : ""
            }`;

        thumb.onclick = () =>
            seleccionarImagen(i);

        const imagen =
            document.createElement("img");

        imagen.src =
            `uploads/evidencias/${img.archivo}`;

        imagen.alt =
            "Evidencia";

        thumb.appendChild(
            imagen
        );

        miniaturas.appendChild(
            thumb
        );

    });

    const btnEliminar =
        document.getElementById(
            "btnEliminarEvidencia"
        );

    if(!btnEliminar){
        return;
    }

    const rol =
        usuarioActual?.rol ?? "";

    const puedeEliminar =

        rol === "ROOT" ||

        rol === "ADMIN" ||

        Number(
            evidenciaActual.dias || 0
        ) <= 5;

    if(puedeEliminar){

        btnEliminar.style.display =
            "inline-flex";

        btnEliminar.onclick =
            () => eliminarEvidencia(
                evidenciaActual.id
            );

    }
    else{

        btnEliminar.style.display =
            "none";

    }

}
/* ==========================
   SELECCIONAR IMAGEN
========================== */

function seleccionarImagen(i){

    indexActual = i;

    renderGaleria();

}

/* ==========================
   CAMBIAR IMAGEN
========================== */

function cambiarSlide(dir){

    indexActual += dir;

    if(indexActual < 0){

        indexActual =
            imagenesGaleria.length - 1;
    }

    if(indexActual >= imagenesGaleria.length){

        indexActual = 0;
    }

    renderGaleria();

}

/* ==========================
   NAVEGACION TECLADO
========================== */

document.addEventListener(
    "keydown",
    function(e){

        const modalGaleria =
            document.getElementById(
                "modalGaleria"
            );

        if(
            modalGaleria &&
            modalGaleria.style.display === "block"
        ){

            if(e.key === "ArrowRight"){

                cambiarSlide(1);

            }

            if(e.key === "ArrowLeft"){

                cambiarSlide(-1);

            }

            if(e.key === "Escape"){

                cerrarGaleria();

            }

        }

    }
);

/* ==========================
   VER EVIDENCIAS
========================== */
async function verEvidencias(id){

    try{

        diagnosticoGaleriaActual = id;

        let res =
            await fetch(
                `php/h_vida/evidencias.php?id=${id}`
            );

        if(!res.ok){

            throw new Error(
                "Error cargando evidencias"
            );
        }

        let response =
            await res.json();

        if(!response.success){

            throw new Error(
                response.error ||
                "Error obteniendo evidencias"
            );
        }

        let data =
            response.data;

        if(data.length === 0){

            document.getElementById(
                "miniaturas"
            ).innerHTML = "";

            document.getElementById(
                "imagenPrincipal"
            ).src = "";

            document.getElementById(
                "btnEliminarEvidencia"
            ).style.display = "none";

            mostrarMensaje(
                "Sin evidencias registradas",
                "warning"
            );

            return;
        }

        imagenesGaleria = data;

        indexActual = 0;

        evidenciaActual =
            imagenesGaleria[0];

        renderGaleria();

        document
            .getElementById(
                "modalGaleria"
            )
            .style.display = "block";

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            error.message ||
            "Error al cargar evidencias",
            "error"
        );

    }

}
/* ==========================
   ELIMINAR EVIDENCIAS
========================== */
async function eliminarEvidencia(id){

    if(
        !confirm(
            "¿Desea eliminar esta evidencia?"
        )
    ){
        return;
    }

    try{

        const res =
            await fetch(
                "php/h_vida/eliminar_evidencia.php",
                {
                    method:"POST",
                    headers:{
                        "Content-Type":"application/json"
                    },
                    body:JSON.stringify({
                        id:id
                    })
                }
            );

        const data =
            await res.json();

        if(!data.success){

            throw new Error(
                data.error
            );
        }

        mostrarMensaje(
            "Evidencia eliminada correctamente",
            "success"
        );

        verEvidencias(
            diagnosticoGaleriaActual
        );

    }
    catch(error){

        mostrarMensaje(
            error.message,
            "error"
        );

    }

}


/* ==========================
   DASHBOARD KPI
========================== */

async function cargarDashboard(){

    try{

        let res = await fetch(
            "php/h_vida/dashboard.php"
        );

        if(!res.ok){

            throw new Error(
                "Error de conexión"
            );
        }

        let data =
            await res.json();

        document
            .getElementById(
                "kpiTotal"
            )
            .innerText =
            data.total || 0;

        document
            .getElementById(
                "kpiOk"
            )
            .innerText =
            data.ok || 0;

        document
            .getElementById(
                "kpiFalla"
            )
            .innerText =
            data.falla || 0;

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            "Error al cargar dashboard",
            "error"
        );

    }

}

/* ==========================
   DIAGNOSTICOS REGISTRADOS
========================== */

async function cargarDiagnosticosRegistrados(){

    try{

        let res =
            await fetch(
                "php/h_vida/listar_diagnosticos.php"
            );

        if(!res.ok){

            throw new Error(
                "Error al consultar diagnósticos"
            );
        }

        let response =
            await res.json();

        if(!response.success){

            throw new Error(
                response.error ||
                "Error obteniendo diagnósticos"
            );
        }

        let data = response.data;

        let html = "";

        if(data.length === 0){

            html = `

            <tr>

                <td colspan="8">

                    No existen diagnósticos registrados

                </td>

            </tr>

            `;
        }

        data.forEach(row=>{

            html += `

            <tr>

                <td>
                    ${row.serial}
                </td>

                <td>
                    ${row.marca}
                </td>

                <td>
                    ${row.modelo}
                </td>

                <td>

                    <span class="${
                        row.ultimo_resultado === "OK"
                        ? "estado-ok"
                        : "estado-falla"
                    }">

                        ${row.ultimo_resultado}

                    </span>

                </td>

                <td>
                    ${row.total_diagnosticos}
                </td>

                <td>
                    ${row.total_evidencias}
                </td>

                <td>
                    ${row.dias_desde_ultimo}
                </td>

                <td>

                    <button
                        class="btn-primary"
                        onclick="verHistorialEquipo('${row.serial}')">

                        <i class="fas fa-history"></i>
                        Agregar evidencia

                    </button>
                    <button
    class="btn btn-info btn-sm"
    onclick="consultarHistorialSerial('${row.serial}')">

    <i class="fas fa-search"></i>
    Consultar

</button>

                </td>

            </tr>

            `;

        });

        const tabla =
            document.getElementById(
                "tablaDiagnosticosBody"
            );

        if(tabla){

            tabla.innerHTML = html;
        }

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            "Error cargando diagnósticos",
            "error"
        );

    }

}


function consultarHistorialSerial(serial){

    document.getElementById(
        "serial"
    ).value = serial;

    cargarHistorial();

}

/* ==========================
   VALIDACIONES
========================== */

function validarFormulario(){

    const serial =
        document.getElementById("serial").value.trim();

    const tecnico =
        document.getElementById("tecnico").value.trim();

    if(serial === ""){

        mostrarMensaje(
            "Ingrese serial",
            "error"
        );

        return false;
    }

    if(tecnico === ""){

        mostrarMensaje(
            "Ingrese técnico",
            "error"
        );

        return false;
    }

    if(!activo){

        mostrarMensaje(
            "Primero debe buscar un equipo",
            "error"
        );

        return false;
    }

    return true;
}

/* ==========================
   GUARDAR DIAGNOSTICO
========================== */

async function guardar(){

    if(!validarFormulario()){
        return;
    }

    calcularResultado();

    const payload = {

        activo_id: activo.id,
        serial: activo.serial,

        marca: activo.marca,
        modelo: activo.modelo,
        procesador: activo.procesador,
        memoria: activo.memoria,
        almacenamiento: activo.almacenamiento,

        pantalla:
            document.getElementById("pantalla").value,

        carcasa:
            document.getElementById("carcasa").value,

        teclado:
            document.getElementById("teclado").value,

        touchpad:
            document.getElementById("touchpad").value,

        cpu:
            document.getElementById("cpu").value,

        ram:
            document.getElementById("ram_estado").value,

        disco:
            document.getElementById("disco_estado").value,

        uso_cpu:
            document.getElementById("uso_cpu").value,

        uso_ram:
            document.getElementById("uso_ram").value,

        uso_disco:
            document.getElementById("uso_disco").value,

        temp_cpu:
            document.getElementById("temp_cpu").value,

        resultado:
            document.getElementById("resultado").value,

        obs:
            document.getElementById("obs").value,

        tecnico:
            document.getElementById("tecnico").value

    };

    const btnGuardar =
        document.querySelector(
            '.btn-primary[onclick="guardar()"]'
        );

    try{

        if(btnGuardar){

            btnGuardar.disabled = true;

            btnGuardar.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                Guardando...
            `;
        }

        const res =
            await fetch(
                "php/h_vida/guardar.php",
                {
                    method: "POST",
                    headers:{
                        "Content-Type":"application/json"
                    },
                    body: JSON.stringify(payload)
                }
            );

        if(!res.ok){

            throw new Error(
                "Error de comunicación con el servidor"
            );
        }

        const data =
            await res.json();

        if(!data.success){

            throw new Error(
                data.error ||
                "Error guardando diagnóstico"
            );
        }

        diagnostico_id = data.id;

        mostrarMensaje(
            data.message ||
            "Diagnóstico guardado correctamente",
            "success"
        );

        cargarDashboard();

        if(
            typeof cargarDiagnosticosRegistrados === "function"
        ){

            cargarDiagnosticosRegistrados();
        }

        const fileInput =
            document.getElementById("file");

        if(fileInput){

            fileInput.focus();
        }

        console.log(
            "Diagnóstico guardado:",
            diagnostico_id
        );

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            error.message ||
            "Error al guardar diagnóstico",
            "error"
        );

    }
    finally{

        if(btnGuardar){

            btnGuardar.disabled = false;

            btnGuardar.innerHTML = `
                <i class="fas fa-save"></i>
                Guardar Diagnóstico
            `;
        }

    }

}

/* ==========================
   SUBIR EVIDENCIA
========================== */

async function subirArchivo(){

    if(!diagnostico_id){

        mostrarMensaje(
            "Primero debe guardar el diagnóstico",
            "error"
        );

        return;
    }

    const input =
        document.getElementById("file");

    const files =
        input.files;

    if(
        !files ||
        files.length === 0
    ){

        mostrarMensaje(
            "Seleccione al menos una imagen",
            "error"
        );

        return;
    }

    try{

        for(
            let i = 0;
            i < files.length;
            i++
        ){

            let form =
                new FormData();

            form.append(
                "archivo",
                files[i]
            );

            form.append(
                "diagnostico_id",
                diagnostico_id
            );

            const res =
                await fetch(
                    "php/h_vida/subir_imagen.php",
                    {
                        method:"POST",
                        body:form
                    }
                );

            if(!res.ok){

                throw new Error(
                    "Error subiendo archivo"
                );
            }
        }

        mostrarMensaje(
            "Todas las evidencias fueron cargadas correctamente",
            "success"
        );

        input.value = "";

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            "Error al subir evidencia",
            "error"
        );

    }

}

/* ==========================
   TOAST MENSAJES
========================== */

function mostrarMensaje(texto, tipo = "info") {

    // Eliminar mensaje anterior
    const anterior = document.querySelector(".hv-toast");

    if (anterior) {
        anterior.remove();
    }

let icono = "fa-circle-info";

switch (tipo) {

    case "success":
        icono = "fa-circle-check";
        break;

    case "error":
        icono = "fa-circle-xmark";
        break;

    case "warning":
        icono = "fa-triangle-exclamation";
        break;
}

    const msg = document.createElement("div");

    msg.className = `hv-toast ${tipo}`;

msg.innerHTML = `
    <div class="hv-toast-icon">
        <i class="fa-solid ${icono}"></i>
    </div>

    <div class="hv-toast-content">
        ${texto}
    </div>
`;

    document.body.appendChild(msg);

    setTimeout(() => {
        msg.classList.add("hv-toast-show");
    }, 50);

    setTimeout(() => {

        msg.classList.remove("hv-toast-show");

        setTimeout(() => {
            msg.remove();
        }, 300);

    }, 4000);
}
/* ==========================
   PREVIEW DE IMAGEN
========================== */

document.addEventListener(
    "DOMContentLoaded",
    ()=>{

        const file =
            document.getElementById(
                "file"
            );

        if(!file){
            return;
        }

        file.addEventListener(
            "change",
            function(e){

                const imagen =
                    e.target.files[0];

                if(!imagen){
                    return;
                }

                const reader =
                    new FileReader();

                reader.onload =
                function(ev){

                    let preview =
                        document.getElementById(
                            "preview"
                        );

                    if(preview){

                        preview.src =
                            ev.target.result;

                        preview.style.display =
                            "block";
                    }

                };

                reader.readAsDataURL(
                    imagen
                );

            }
        );

    }
);

/* ==========================
   CALCULO AUTOMATICO
========================== */

document.addEventListener(
    "DOMContentLoaded",
    ()=>{

        [

            "pantalla",
            "carcasa",
            "teclado",
            "touchpad",
            "cpu",
            "ram_estado",
            "disco_estado"

        ].forEach(id=>{

            const elemento =
                document.getElementById(
                    id
                );

            if(elemento){

                elemento.addEventListener(
                    "change",
                    calcularResultado
                );
            }

        });

    }
);
/* ==========================
   HISTORIAL GENERAL
========================== */

async function verHistorialEquipo(serial){

    try{

        const res =
            await fetch(
                `php/h_vida/historial.php?serial=${encodeURIComponent(serial)}`
            );

        if(!res.ok){

            throw new Error(
                "Error cargando historial"
            );
        }

        const response =
            await res.json();

        if(!response.success){

            throw new Error(
                response.error ||
                "Error obteniendo historial"
            );
        }

        const data =
            response.data;

        let html = `

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>Fecha</th>
                    <th>Resultado</th>
                    <th>Técnico</th>
                    <th>Días</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

        `;

        if(data.length === 0){

            html += `

            <tr>

                <td colspan="5" class="text-center">

                    No existen diagnósticos para este equipo

                </td>

            </tr>

            `;
        }

        data.forEach(d=>{

            // Guardar en cache para validar días
            diagnosticosCache[d.id] = d;

            html += `

            <tr>

                <td>
                    ${d.fecha}
                </td>

                <td>

                    <span class="${
                        d.resultado === "OK"
                        ? "estado-ok"
                        : "estado-falla"
                    }">

                        ${d.resultado}

                    </span>

                </td>

                <td>
                    ${d.tecnico || ""}
                </td>

                <td>
                    ${d.dias}
                </td>

                <td>

                    ${
                        Number(d.dias) <= 5

                        ?

                        `

                        <button
                            class="btn btn-success btn-sm"
                            onclick="gestionarEvidencias(${d.id})">

                            <i class="fa-solid fa-camera"></i>

                            Anexar Evidencias

                        </button>

                        `

                        :

                        `

                        <button
                            class="btn btn-secondary btn-sm"
                            disabled
                            title="Superó el tiempo permitido para anexar evidencias">

                            <i class="fa-solid fa-lock"></i>

                            Bloqueado

                        </button>

                        `
                    }

                </td>

            </tr>

            `;

        });

        html += `

            </tbody>

        </table>

        `;

        document.getElementById(
            "contenidoHistorialEquipo"
        ).innerHTML = html;

        document.getElementById(
            "modalHistorialEquipo"
        ).style.display = "block";

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            error.message ||
            "Error cargando historial",
            "error"
        );

    }

}

/* ==========================
   GESTIONAR EVIDENCIAS
========================== */

async function gestionarEvidencias(id){

    try{

        const fila = diagnosticosCache?.[id];

        if(
            fila &&
            Number(fila.dias) > 5
        ){

            mostrarMensaje(
                "Este diagnóstico ya superó los 5 días permitidos para anexar evidencias",
                "warning"
            );

            return;
        }

        document.getElementById(
            "diagnosticoCarga"
        ).value = id;

        const galeria =
            document.getElementById(
                "galeriaActual"
            );

        if(galeria){

            galeria.innerHTML = `

                <div class="alert alert-info">

                    <i class="fa-solid fa-camera"></i>

                    Seleccione las imágenes que desea anexar al diagnóstico.

                    Las imágenes seleccionadas se mostrarán en vista previa antes de guardar.

                </div>

            `;
        }

        abrirCargaEvidencias(id);

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            error.message ||
            "Error al preparar la carga de evidencias",
            "error"
        );

    }

}

/* ==========================
   GUARDAR NUEVAS EVIDENCIAS
========================== */

async function guardarNuevasEvidencias(){

    try{

        const id =
            document.getElementById(
                "diagnosticoCarga"
            ).value;

        const archivos =
            document.getElementById(
                "fileCarga"
            ).files;

        if(archivos.length === 0){

            mostrarMensaje(
                "Seleccione imágenes",
                "error"
            );

            return;
        }

        for(
            let i = 0;
            i < archivos.length;
            i++
        ){

            let form =
                new FormData();

            form.append(
                "diagnostico_id",
                id
            );

            form.append(
                "archivo",
                archivos[i]
            );

            const res =
                await fetch(
                    "php/h_vida/subir_imagen.php",
                    {
                        method:"POST",
                        body:form
                    }
                );

            if(!res.ok){

                throw new Error(
                    "Error subiendo evidencia"
                );
            }
        }

        mostrarMensaje(
            "Evidencias guardadas correctamente",
            "success"
        );

        document.getElementById(
            "fileCarga"
        ).value = "";

    }
    catch(error){

        console.error(error);

        mostrarMensaje(
            "Error guardando evidencias",
            "error"
        );

    }

}

/* ==========================
   INICIO DEL MODULO
========================== */

document.addEventListener(
    "DOMContentLoaded",
    ()=>{

        if(
            document.getElementById(
                "tablaDiagnosticosBody"
            )
        ){

            cargarDiagnosticosRegistrados();

        }

    }
);

document.addEventListener(
    "DOMContentLoaded",
    () => {

        const input =
            document.getElementById("fileCarga");

        if(!input){
            return;
        }

        input.addEventListener(
            "change",
            function(){

                const galeria =
                    document.getElementById("galeriaActual");

                if(!galeria){
                    return;
                }

                galeria.innerHTML = "";

                Array.from(this.files).forEach(file => {

                    const reader =
                        new FileReader();

                    reader.onload = function(e){

    const tarjeta =
        document.createElement("div");

    tarjeta.className =
        "preview-card";

    const img =
        document.createElement("img");

    img.src =
        e.target.result;

    img.className =
        "preview-evidencia";

    img.alt =
        file.name;

    const nombre =
        document.createElement("div");

    nombre.className =
        "preview-nombre";

    nombre.textContent =
        file.name;

    tarjeta.appendChild(img);
    tarjeta.appendChild(nombre);

    galeria.appendChild(tarjeta);

};

                    reader.readAsDataURL(file);

                });

            }
        );

    }
);
