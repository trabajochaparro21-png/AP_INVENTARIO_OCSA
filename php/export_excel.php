<?php
require_once "php/conexionbd.php";

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=activos_export.csv');

$where = "WHERE eliminado=0";

$query = "
SELECT serial, categoria, marca, modelo, estado, ubicacion
FROM activos $where
";

$result = $conn->query($query);

$output = fopen("php://output", "w");

fputcsv($output, ['Serial','Categoría','Marca','Modelo','Estado','Ubicación']);

while($row = $result->fetch_assoc()){
    fputcsv($output, $row);
}
fclose($output);