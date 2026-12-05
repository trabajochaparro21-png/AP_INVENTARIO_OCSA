/*
|--------------------------------------------------------------------------
| FILTROS GLOBALES
|--------------------------------------------------------------------------
*/

let filtroMarca = "";
let filtroCategoria = "";
let filtroUbicacion = "";
let filtroEstado = "";

/*
|--------------------------------------------------------------------------
| INSTANCIAS DE GRÁFICOS
|--------------------------------------------------------------------------
*/

let chartCategoria = null;
let chartMarca = null;
let chartUbicacion = null;
let chartAsignaciones = null;
let chartSuministros = null;
let tablaActivos = null;
/*
|--------------------------------------------------------------------------
| INICIO
|--------------------------------------------------------------------------
*/

document.addEventListener(
    "DOMContentLoaded",
    () => {

        cargarKPIs();

        cargarCategorias();
        cargarMarcas();
        cargarUbicaciones();
        cargarAsignaciones();
        cargarSuministros();

        cargarFiltros();
        cargarTablaActivos();
    }
);

/*
|--------------------------------------------------------------------------
| CONSTRUIR URL FILTROS
|--------------------------------------------------------------------------
*/

function getFiltrosURL() {

    const params = new URLSearchParams();

    params.append("marca", filtroMarca);
    params.append("categoria", filtroCategoria);
    params.append("ubicacion", filtroUbicacion);
    params.append("estado", filtroEstado);

    return params.toString();

}

/*
|--------------------------------------------------------------------------
| KPI
|--------------------------------------------------------------------------
*/

async function cargarKPIs() {

    try {

        let res =
        await fetch(
            "api/kpis.php?" + getFiltrosURL()
        );

        let json =
        await res.json();

        if (!json.success) {

            console.error(json.error);

            return;

        }

        let d = json.data;

const kpis = {

    total_activos:
        d.total_activos || 0,

    asignados:
        d.asignados || 0,

    sin_asignar:
        d.sin_asignar || 0,

    responsables:
        d.responsables || 0,

    suministros:
        d.suministros || 0

};

Object.entries(kpis).forEach(
    ([id, valor]) => {

        const elemento =
            document.getElementById(id);

        if(elemento){

            elemento.innerText =
                valor;

        }else{

            console.warn(
                `No existe el KPI: ${id}`
            );

        }

    }
);

    }
    catch(error){

        console.error(error);

    }

}

/*
|--------------------------------------------------------------------------
| CATEGORIAS
|--------------------------------------------------------------------------
*/

async function cargarCategorias(){

    try{

        let res =
        await fetch(
            "api/activos_categoria.php?" + getFiltrosURL()
        );

        let data =
        await res.json();

        chartCategoria =
        new ApexCharts(

            document.querySelector("#chartCategoria"),

            {

                chart:{
                    type:'donut',
                    height:350
                },

                series:
                data.map(x => parseInt(x.total)),

                labels:
                data.map(x => x.categoria),

                legend:{
                    position:'bottom'
                }

            }

        );

        chartCategoria.render();

    }
    catch(error){

        console.error(error);

    }

}

/*
|--------------------------------------------------------------------------
| MARCAS
|--------------------------------------------------------------------------
*/

async function cargarMarcas(){

    try{

        let res =
        await fetch(
            "api/activos_marca.php?" + getFiltrosURL()
        );

        let data =
        await res.json();

        chartMarca =
        new ApexCharts(

            document.querySelector("#chartMarca"),

            {

                chart:{
                    type:'bar',
                    height:350
                },

                series:[

                    {

                        name:'Activos',

                        data:
                        data.map(
                            x => parseInt(x.total)
                        )

                    }

                ],

                xaxis:{

                    categories:
                    data.map(
                        x => x.marca
                    )

                }

            }

        );

        chartMarca.render();

    }
    catch(error){

        console.error(error);

    }

}

/*
|--------------------------------------------------------------------------
| UBICACIONES
|--------------------------------------------------------------------------
*/

async function cargarUbicaciones(){

    try{

        let res =
        await fetch(
            "api/activos_ubicacion.php?" + getFiltrosURL()
        );

        let data =
        await res.json();

        chartUbicacion =
        new ApexCharts(

            document.querySelector("#chartUbicacion"),

            {

                chart:{
                    type:'pie',
                    height:350
                },

                series:
                data.map(
                    x => parseInt(x.total)
                ),

                labels:
                data.map(
                    x => x.ubicacion
                ),

                legend:{
                    position:'bottom'
                }

            }

        );

        chartUbicacion.render();

    }
    catch(error){

        console.error(error);

    }

}

/*
|--------------------------------------------------------------------------
| ASIGNACIONES
|--------------------------------------------------------------------------
*/

async function cargarAsignaciones(){

    try{

        let res =
        await fetch(
            "api/asignaciones_mes.php?" + getFiltrosURL()
        );

        let data =
        await res.json();

        chartAsignaciones =
        new ApexCharts(

            document.querySelector("#chartAsignaciones"),

            {

                chart:{
                    type:'line',
                    height:350
                },

                stroke:{
                    curve:'smooth'
                },

                series:[

                    {

                        name:'Asignaciones',

                        data:
                        data.map(
                            x => parseInt(x.total)
                        )

                    }

                ],

                xaxis:{

                    categories:
                    data.map(
                        x => x.mes
                    )

                }

            }

        );

        chartAsignaciones.render();

    }
    catch(error){

        console.error(error);

    }

}

/*
|--------------------------------------------------------------------------
| SUMINISTROS
|--------------------------------------------------------------------------
*/

async function cargarSuministros(){

    try{

        let res =
        await fetch(
            "api/suministros_stock.php?" + getFiltrosURL()
        );

        let data =
        await res.json();

        chartSuministros =
        new ApexCharts(

            document.querySelector("#chartSuministros"),

            {

                chart:{
                    type:'bar',
                    height:450
                },

                plotOptions:{
                    bar:{
                        horizontal:true
                    }
                },

                series:[

                    {

                        name:'Cantidad',

                        data:
                        data.map(
                            x => parseInt(x.cantidad)
                        )

                    }

                ],

                xaxis:{

                    categories:
                    data.map(
                        x => x.nombre
                    )

                }

            }

        );

        chartSuministros.render();

    }
    catch(error){

        console.error(error);

    }

}

/*------------------------
Funcion mostrar datos 
------------------------*/
function mostrarTabla(){

    document.getElementById(
        'graficosContainer'
    ).style.display = 'none';

    document.getElementById(
        'tablaContainer'
    ).style.display = 'block';

    document.querySelectorAll(
        '.dashboard-btn'
    ).forEach(btn => {

        btn.classList.remove('active');

    });

    document.getElementById(
        'btnTabla'
    ).classList.add('active');

    cargarTablaActivos();

}
function mostrarGraficos(){

    document.getElementById(
        'graficosContainer'
    ).style.display = 'block';

    document.getElementById(
        'tablaContainer'
    ).style.display = 'none';

    document.querySelectorAll(
        '.dashboard-btn'
    ).forEach(btn => {

        btn.classList.remove('active');

    });

    document.getElementById(
        'btnGraficos'
    ).classList.add('active');

    actualizarDashboard();

}
/*
|--------------------------------------------------------------------------
| FILTROS
|--------------------------------------------------------------------------
*/

async function cargarFiltros(){

    try{

        let res =
        await fetch(
            "api/filtros.php"
        );

        let data =
        await res.json();

        llenarSelect(
            'fMarca',
            data.marcas
        );

        llenarSelect(
            'fCategoria',
            data.categorias
        );

        llenarSelect(
            'fUbicacion',
            data.ubicaciones
        );

        llenarSelect(
            'fEstado',
            data.estados
        );

        eventosFiltros();

    }
    catch(error){

        console.error(error);

    }

}

/*
|--------------------------------------------------------------------------
| LLENAR SELECT
|--------------------------------------------------------------------------
*/

function llenarSelect(id,data){

    let select =
    document.getElementById(id);

    if(!select) return;

    while(select.options.length > 1){

        select.remove(1);

    }

    data.forEach(item=>{

        let option =
        document.createElement("option");

        option.value = item;

        option.textContent = item;

        select.appendChild(option);

    });

}

/*
|--------------------------------------------------------------------------
| EVENTOS FILTROS
|--------------------------------------------------------------------------
*/

function eventosFiltros(){

    document.getElementById('fMarca')
    ?.addEventListener(
        'change',
        actualizarDashboard
    );

    document.getElementById('fCategoria')
    ?.addEventListener(
        'change',
        actualizarDashboard
    );

    document.getElementById('fUbicacion')
    ?.addEventListener(
        'change',
        actualizarDashboard
    );

    document.getElementById('fEstado')
    ?.addEventListener(
        'change',
        actualizarDashboard
    );

}

/*
|--------------------------------------------------------------------------
| ACTUALIZAR DASHBOARD
|--------------------------------------------------------------------------
*/

function actualizarDashboard(){

    filtroMarca =
    document.getElementById('fMarca')?.value || "";

    filtroCategoria =
    document.getElementById('fCategoria')?.value || "";

    filtroUbicacion =
    document.getElementById('fUbicacion')?.value || "";

    filtroEstado =
    document.getElementById('fEstado')?.value || "";

    destruirGraficos();

    cargarKPIs();

    cargarCategorias();
    cargarMarcas();
    cargarUbicaciones();
    cargarAsignaciones();
    cargarSuministros();
    cargarTablaActivos();

}

/*
|--------------------------------------------------------------------------
| LIMPIAR FILTROS
|--------------------------------------------------------------------------
*/

function limpiarFiltros(){

    document.getElementById('fMarca').value = "";
    document.getElementById('fCategoria').value = "";
    document.getElementById('fUbicacion').value = "";
    document.getElementById('fEstado').value = "";

    actualizarDashboard();

}

/*
|--------------------------------------------------------------------------
| DESTRUIR GRÁFICOS
|--------------------------------------------------------------------------
*/

function destruirGraficos(){

    if(chartCategoria){

        chartCategoria.destroy();
        chartCategoria = null;

    }

    if(chartMarca){

        chartMarca.destroy();
        chartMarca = null;

    }

    if(chartUbicacion){

        chartUbicacion.destroy();
        chartUbicacion = null;

    }

    if(chartAsignaciones){

        chartAsignaciones.destroy();
        chartAsignaciones = null;

    }

    if(chartSuministros){

        chartSuministros.destroy();
        chartSuministros = null;

    }

}

function cargarTablaActivos(){

    if (tablaActivos) {
        tablaActivos.destroy();
        $('#tablaActivos tbody').empty();
    }

    tablaActivos = $('#tablaActivos').DataTable({
        ajax: {
            url: 'api/tabla_activos.php',
            data: {
                marca: filtroMarca,
                categoria: filtroCategoria,
                ubicacion: filtroUbicacion,
                estado: filtroEstado
            }
        },

        columns: [

            { data: 'serial', title: 'Serial' },
            { data: 'marca', title: 'Marca' },
            { data: 'modelo', title: 'Modelo' },
            { data: 'categoria', title: 'Categoría' },
            { data: 'ubicacion', title: 'Ubicación' },

            {
                data: 'estado',
                title: 'Estado',
                render: function (data) {
                    let color = data === 'ACTIVO' ? 'success' : 'secondary';
                    return `<span class="badge bg-${color}">${data}</span>`;
                }
            },

            {
                data: 'responsable_info',
                title: 'Responsable',
                render: function (data, type, row) {
                    return `
                        <div>
                            <strong>${data}</strong><br>
                            <small class="text-muted">${row.area} - ${row.cargo}</small>
                        </div>
                    `;
                }
            },

            { data: 'responsable_cedula', title: 'Cédula' }
        ],

        pageLength: 15,
        responsive: true,
        order: [[0, 'desc']],

        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
        }
    });
    setTimeout(() => {

    const buscador =
        document.querySelector(
            '.dataTables_filter input'
        );

    if(buscador){

        buscador.id =
            'busquedaDashboard';

        buscador.name =
            'busquedaDashboard';

    }

},100);
}

