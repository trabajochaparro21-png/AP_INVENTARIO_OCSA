<?php
require_once "php/auth_check.php";
requireRole(['ROOT','ADMIN','BASICO']);
require_once "php/conexionbd.php";

$usuario_id = $_SESSION['id'];
?>

<title>Gestión de Pendientes</title>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="css/pendientes.css">
</head>
<body>

<?php include("assets/header_A.php"); ?>

<div class="container">

    <h2>📌 Gestión de Pendientes</h2>

    <button class="btn btn-primary" onclick="abrirModal()">+ Nuevo Pendiente</button>

    <table id="tablaPendientes" class="display">
        <thead>
            <tr>
                <th>Título</th>
                <th>Fecha Límite</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = $conexion->prepare("
            SELECT * FROM pendientes 
            WHERE usuario_id = ?
            ORDER BY fecha_limite ASC
        ");
        $sql->execute([$usuario_id]);

        while($row = $sql->fetch(PDO::FETCH_ASSOC)):
        ?>
        <tr class="<?= ($row['fecha_limite'] < date('Y-m-d H:i:s') && $row['estado']!='COMPLETADO') ? 'vencido' : '' ?>">
            <td><?= $row['titulo'] ?></td>
            <td><?= $row['fecha_limite'] ?></td>
            <td><?= $row['prioridad'] ?></td>
            <td><?= $row['estado'] ?></td>
            <td>
                <button onclick="completar(<?= $row['id'] ?>)">✅</button>
                <button onclick="eliminar(<?= $row['id'] ?>)">🗑️</button>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<!-- MODAL -->
<div id="modal" class="modal">
    <div class="modal-content">

        <span class="close" onclick="cerrarModal()">&times;</span>

        <h3>Nuevo Pendiente</h3>

        <form method="POST" action="php/guardar_pendiente.php">

            <input type="text" name="titulo" placeholder="Título" required>

            <textarea name="descripcion" placeholder="Descripción"></textarea>

            <input type="datetime-local" name="fecha_limite" required>

            <select name="prioridad">
                <option>BAJA</option>
                <option>MEDIA</option>
                <option>ALTA</option>
            </select>

            <button type="submit" class="btn btn-success">Guardar</button>

        </form>

    </div>
</div>

<script>
$(document).ready(function(){
    $('#tablaPendientes').DataTable();
});

function abrirModal(){
    document.getElementById("modal").style.display="flex";
}
function cerrarModal(){
    document.getElementById("modal").style.display="none";
}

function completar(id){
    window.location = "php/completar_pendiente.php?id="+id;
}
function eliminar(id){
    if(confirm("¿Eliminar pendiente?")){
        window.location = "php/eliminar_pendiente.php?id="+id;
    }
}
</script>
<?php

require_once __DIR__ . '/assets/footer.php';

?>
