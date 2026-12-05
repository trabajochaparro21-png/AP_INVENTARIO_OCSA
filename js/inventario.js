
// ================= MODAL =================

function abrirModal(){

document.getElementById("modalRegistro").style.display = "flex";
document.getElementById("overlay").style.display = "block";

}

function cerrarModal(){

document.getElementById("modalRegistro").style.display = "none";
document.getElementById("overlay").style.display = "none";

}



// ================= DATATABLE PROFESIONAL =================

$(document).ready(function(){

var table = $('#tablaActivos').DataTable({

lengthMenu:[20,50,100],

order:[[0,"desc"]],


// 🔎 BUSCADOR ESTILO GOOGLE

dom:

"ft" +

"<'barra-inferior'lpi>",



language:{

search:"",

searchPlaceholder:"Buscar activos...",

lengthMenu:"Mostrar _MENU_ registros",

info:"Mostrando _START_ a _END_ de _TOTAL_ registros",

paginate:{

previous:"Anterior",

next:"Siguiente"

}

},


// ================= CUANDO TERMINA =================

initComplete:function(){


// ================= MOVER BUSCADOR =================

var buscador = $('.dataTables_filter');

$('#buscadorGlobal').append(buscador);


// ================= FILTROS POR COLUMNA =================

$('.filtro-input').on('keyup', function(){

var col=$(this).data('col');

table.column(col).search(this.value).draw();

});


}

});



// ================= MOSTRAR FILTROS CLICK =================

$('#tablaActivos thead th').on('click', function(){

var input=$(this).find(".filtro-input");

if(input.length){

$(".filtro-input").not(input).hide();

input.toggle().focus();

}

});



// ================= EVITAR ORDEN CLICK INPUT =================

$('.filtro-input').on('click', function(e){

e.stopPropagation();

});



});

function toggleImportar() {
    const box = document.getElementById("contenedorImportar");

    if (box.style.display === "none" || box.style.display === "") {
        box.style.display = "block";
    } else {
        box.style.display = "none";
    }
}

// TOOLTIP CORPORATIVO
$(function () {
  $('[title]').tooltip();
});

function verActivo(id){

    const modal =
        new bootstrap.Modal(
            document.getElementById(
                'modalDetalleActivo'
            )
        );

    document.getElementById(
        'contenidoDetalleActivo'
    ).innerHTML = `

        <div class="text-center p-5">

            <i class="fas fa-spinner fa-spin"></i>

            Cargando información...

        </div>

    `;

    $('#contenidoDetalleActivo').load(
        'php/detalle_activo.php?id=' + id
    );

    modal.show();

}
