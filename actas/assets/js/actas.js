let equipos = [];

document
.getElementById('btnBuscar')
.addEventListener('click', buscarActivo);

function buscarActivo(){

    let serial =
    document
    .getElementById('buscarSerial')
    .value.trim();

    if(serial == ''){
        return;
    }

    fetch(
    'ajax/buscar_activo.php?q=' +
    encodeURIComponent(serial)
    )

    .then(res => res.json())

    .then(data => {

        let html = '';

        data.forEach(activo => {

            html += `
            <tr>

                <td>${activo.serial}</td>
                <td>${activo.placa ?? ''}</td>
                <td>${activo.categoria ?? ''}</td>
                <td>${activo.marca ?? ''}</td>
                <td>${activo.modelo ?? ''}</td>
                <td>${activo.estado ?? ''}</td>

                <td>

                    <button
                    class="btn btn-success btn-sm"
                    onclick='agregarActivo(${JSON.stringify(activo)})'>

                    Agregar

                    </button>

                </td>

            </tr>
            `;
        });

        document.getElementById(
        'resultadoBusqueda'
        ).innerHTML = html;
    });
}

function agregarActivo(activo){

    if(
        equipos.some(
        e => e.id == activo.id
        )
    ){
        return;
    }

    equipos.push(activo);

    renderTabla();
}

function renderTabla(){

    let html = '';

    equipos.forEach((e,index)=>{

        html += `
        <tr>

        <td>${e.serial}</td>
        <td>${e.placa ?? ''}</td>
        <td>${e.categoria ?? ''}</td>
        <td>${e.marca ?? ''}</td>
        <td>${e.modelo ?? ''}</td>
        <td>${e.estado ?? ''}</td>

        <td>

            <button
            class="btn btn-danger btn-sm"
            onclick="eliminarEquipo(${index})">

            <i class="fas fa-trash"></i>

            </button>

        </td>

        </tr>
        `;
    });

    document.getElementById(
    'equiposSeleccionados'
    ).innerHTML = html;
}

function eliminarEquipo(index){

    equipos.splice(index,1);

    renderTabla();
}
document
.getElementById('formActa')
.addEventListener('submit', guardarActa);

function guardarActa(e){

    e.preventDefault();

    if(equipos.length === 0){

        alert(
        'Debe agregar al menos un equipo'
        );

        return;
    }

    document
    .getElementById('equiposJson')
    .value =
    JSON.stringify(equipos);

    let formulario =
    new FormData(
        document.getElementById('formActa')
    );

    fetch(
    'ajax/guardar_acta.php',
    {
        method:'POST',
        body: formulario
    })

    .then(res => res.json())

    .then(resp => {

        if(resp.success){

            alert(
            'Acta generada correctamente'
            );

            window.location =
            'detalle.php?id=' +
            resp.acta_id;
        }
        else{

            alert(resp.message);
        }

    })

    .catch(error => {

        console.error(error);

        alert(
        'Ocurrió un error inesperado'
        );
    });

}