<?php
require_once "php/auth_check.php";

$nombre = $_SESSION['nombre'];
$rol    = $_SESSION['rol'];
$inicial = strtoupper(substr($nombre, 0, 1));
requireRole(['ROOT', 'ADMIN']);
?>
<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Consulta de Activos</title>
<link rel="stylesheet" href="css/consulta_activo.css">


</head>
<body>
<?php include("assets/header_A.php"); ?>
<div class="dashboard-content">
    <div class="container">
        <h2>Consulta de Activos / Responsables</h2>

        <div class="search-group">
            <input type="text" id="buscar" placeholder="Ingrese SERIAL o CÉDULA">
            <button onclick="buscar()">Buscar</button>
        </div>

        <div id="resultado"></div>
    </div>
</div>
<?php include("assets/footer.php"); ?>
<script>
document.getElementById("buscar").addEventListener("input", function(){
    this.value = this.value.toUpperCase();
});

function buscar(){
    let valor = document.getElementById("buscar").value;
    if(valor=="") return;

    fetch("php/ajax_consulta.php?valor="+valor)
    .then(res=>res.text())
    .then(data=>{
        document.getElementById("resultado").innerHTML = data;
    });
}
</script>

</body>
</html>
