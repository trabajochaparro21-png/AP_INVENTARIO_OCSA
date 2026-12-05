<?php

header('Content-Type: application/json');

require '../../config/database.php';

$response = [];

/*
|--------------------------------------------------------------------------
| MARCAS
|--------------------------------------------------------------------------
*/

$response['marcas'] =
$pdo->query("
SELECT DISTINCT marca
FROM activos
WHERE marca IS NOT NULL
AND marca <> ''
ORDER BY marca
")->fetchAll(PDO::FETCH_COLUMN);

/*
|--------------------------------------------------------------------------
| CATEGORIAS
|--------------------------------------------------------------------------
*/

$response['categorias'] =
$pdo->query("
SELECT DISTINCT categoria
FROM activos
WHERE categoria IS NOT NULL
AND categoria <> ''
ORDER BY categoria
")->fetchAll(PDO::FETCH_COLUMN);

/*
|--------------------------------------------------------------------------
| UBICACIONES
|--------------------------------------------------------------------------
*/

$response['ubicaciones'] =
$pdo->query("
SELECT DISTINCT ubicacion
FROM activos
WHERE ubicacion IS NOT NULL
AND ubicacion <> ''
ORDER BY ubicacion
")->fetchAll(PDO::FETCH_COLUMN);

/*
|--------------------------------------------------------------------------
| ESTADOS
|--------------------------------------------------------------------------
*/

$response['estados'] =
$pdo->query("
SELECT DISTINCT estado
FROM activos
WHERE estado IS NOT NULL
AND estado <> ''
ORDER BY estado
")->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($response);