let quill = new Quill('#editor', {
    theme: 'snow',
    placeholder: 'Escribe tu nota...',
    modules: {
        toolbar: [
            [{ header: [1, 2, false] }],
            ['bold', 'italic', 'underline'],
            ['link'],
            [{ list: 'ordered'}, { list: 'bullet' }],
            ['clean']
        ]
    }
});

function crearNota(){
    document.getElementById("nota_id").value="";
    document.getElementById("titulo").value="";
    document.getElementById("colorNota").value="default"; // 🔥 RESET COLOR
    quill.setContents([]);
}

function cargarNota(id){
    fetch("php/notas/get.php?id="+id)
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("nota_id").value = data.id;
        document.getElementById("titulo").value = data.titulo;
        document.getElementById("colorNota").value = data.color || "default"; 
        quill.root.innerHTML = data.contenido;
    });
}

function guardarNota(){
    const id = document.getElementById("nota_id").value;
    const titulo = document.getElementById("titulo").value;
    const contenido = quill.root.innerHTML;
    const color = document.getElementById("colorNota").value;

    fetch("php/notas/save.php",{
        method:"POST",
        headers:{ "Content-Type":"application/json" },
        body: JSON.stringify({ id, titulo, contenido, color })
    })
    .then(res => res.json())
    .then(resp => {
        if(resp.ok){
            location.reload();
        }else{
            alert("Error al guardar la nota");
        }
    });
}

function eliminarNota(){
    const id = document.getElementById("nota_id").value;
    if(!id) return;

    if(confirm("¿Eliminar nota?")){
        fetch("php/notas/delete.php?id="+id)
        .then(()=> location.reload());
    }
}

/* 🎨 APLICAR COLOR EN SIDEBAR */
function aplicarColorNota(color) {
    const id = document.getElementById("nota_id").value;
    const notaActual = document.querySelector(`[data-id="${id}"]`);
    
    if(notaActual){
        // limpiar clases anteriores
        notaActual.classList.forEach(c => {
            if(c.startsWith("color-")){
                notaActual.classList.remove(c);
            }
        });

        notaActual.classList.add("color-" + color);
        notaActual.setAttribute("data-color", color);
    }
}

/* 🔥 CAMBIO EN TIEMPO REAL (UX PRO) */
document.getElementById("colorNota").addEventListener("change", function(){
    aplicarColorNota(this.value);
});

/* BUSCADOR */
document.getElementById("buscar").addEventListener("input", function(){
    const filtro = this.value.toLowerCase();
    document.querySelectorAll(".nota-item").forEach(n=>{
        n.style.display = n.textContent.toLowerCase().includes(filtro) ? "block":"none";
    });
});