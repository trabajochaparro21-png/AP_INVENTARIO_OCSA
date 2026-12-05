document.addEventListener("DOMContentLoaded", cargarTablas);

async function cargarTablas(){

    let respuesta =
    await fetch("ajax/obtener_tablas.php");

    let tablas =
    await respuesta.json();

    let combo =
    document.getElementById("tabla");

    tablas.forEach(tabla => {

        let option =
        document.createElement("option");

        option.value = tabla;
        option.textContent = tabla;

        combo.appendChild(option);

    });

}

document.getElementById("tabla")
.addEventListener("change", cargarCampos);

async function cargarCampos(){

    let tabla =
    document.getElementById("tabla").value;

    let respuesta =
    await fetch(
    `ajax/obtener_campos.php?tabla=${tabla}`
    );

    let campos =
    await respuesta.json();

    let div =
    document.getElementById("campos");

    div.innerHTML = "";

    campos.forEach(campo=>{

        div.innerHTML += `
        <div class="campo-item">

            <input
            type="checkbox"
            value="${campo}"
            class="campo">

            ${campo}

        </div>`;

    });

}

function generarReporte(){

    let tabla =
    document.getElementById("tabla").value;

    let campos = [];

    document
    .querySelectorAll(".campo:checked")
    .forEach(c=>{

        campos.push(c.value);

    });

    if(campos.length==0){

        alert("Seleccione campos");
        return;

    }

    let form = document.createElement("form");

    form.method="POST";

    form.action=
    "ajax/generar_excel.php";

    let tablaInput =
    document.createElement("input");

    tablaInput.type="hidden";
    tablaInput.name="tabla";
    tablaInput.value=tabla;

    form.appendChild(tablaInput);

    let camposInput =
    document.createElement("input");

    camposInput.type="hidden";
    camposInput.name="campos";

    camposInput.value=
    JSON.stringify(campos);

    form.appendChild(camposInput);

    document.body.appendChild(form);

    form.submit();

}

function generarPlantilla(){

    let tabla =
    document.getElementById("tabla").value;

    let campos=[];

    document
    .querySelectorAll(".campo:checked")
    .forEach(c=>{

        campos.push(c.value);

    });

    if(campos.length==0){

        alert("Seleccione campos");
        return;

    }

    let form =
    document.createElement("form");

    form.method="POST";

    form.action=
    "ajax/generar_plantilla.php";

    form.target="_blank";

    let t =
    document.createElement("input");

    t.type="hidden";
    t.name="tabla";
    t.value=tabla;

    form.appendChild(t);

    let c =
    document.createElement("input");

    c.type="hidden";
    c.name="campos";

    c.value=
    JSON.stringify(campos);

    form.appendChild(c);

    document.body.appendChild(form);

    form.submit();

}
/*
|--------------------------------------------------------------------------
| Mantener sincronizada la tabla seleccionada
|--------------------------------------------------------------------------
*/

document
.getElementById("tabla")
.addEventListener("change", function(){

    document
    .getElementById("tablaCarga")
    .value = this.value;

});

/*
|--------------------------------------------------------------------------
| Validar antes de cargar
|--------------------------------------------------------------------------
*/

document
.getElementById("formCarga")
.addEventListener("submit", function(e){

    let tabla =
    document.getElementById("tabla").value;

    if(tabla === ""){

        e.preventDefault();

        alert("Debe seleccionar una tabla.");

        return false;
    }

    document
    .getElementById("tablaCarga")
    .value = tabla;

});

document.addEventListener("change", function(e){

    if(e.target.id === "seleccionarTodo"){

        let estado = e.target.checked;

        document
        .querySelectorAll(".campo")
        .forEach(campo=>{

            campo.checked = estado;

        });

    }

});