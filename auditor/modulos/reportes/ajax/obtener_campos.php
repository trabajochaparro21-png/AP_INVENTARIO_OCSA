<?php

require '../../../config/database.php';

$tabla =
$_GET['tabla'];

$sql =
"SHOW COLUMNS FROM `$tabla`";

$resultado =
$conn->query($sql);

$campos = [];

while($fila =
$resultado->fetch_assoc()){

    $campos[] =
    $fila['Field'];

}

echo json_encode($campos);