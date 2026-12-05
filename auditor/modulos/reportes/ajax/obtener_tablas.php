<?php

require '../../../config/database.php';

$sql = "SHOW TABLES";

$resultado =
$conn->query($sql);

$tablas = [];

while($fila = $resultado->fetch_array()){

    $tablas[] = $fila[0];

}

echo json_encode($tablas);