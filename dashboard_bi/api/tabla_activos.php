<?php

require '../../config/database.php';

$marca = $_GET['marca'] ?? '';
$categoria = $_GET['categoria'] ?? '';
$ubicacion = $_GET['ubicacion'] ?? '';
$estado = $_GET['estado'] ?? '';

$where = [];
$params = [];

/* ================================
   FILTROS DINÁMICOS
================================ */
if ($marca != '') {
    $where[] = "a.marca = :marca";
    $params[':marca'] = $marca;
}

if ($categoria != '') {
    $where[] = "a.categoria = :categoria";
    $params[':categoria'] = $categoria;
}

if ($ubicacion != '') {
    $where[] = "a.ubicacion = :ubicacion";
    $params[':ubicacion'] = $ubicacion;
}

if ($estado != '') {
    $where[] = "a.estado = :estado";
    $params[':estado'] = $estado;
}

/* ================================
   QUERY PRINCIPAL (MEJORADO)
================================ */
$sql = "
SELECT 
    a.serial,
    a.marca,
    a.modelo,
    a.categoria,
    a.ubicacion,
    a.estado,

    COALESCE(r.nombre_completo, 'SIN ASIGNAR') AS responsable_nombre,
    COALESCE(r.cedula, 'N/A') AS responsable_cedula,
    COALESCE(r.AREA, 'N/A') AS area,
    COALESCE(r.CARGO, 'N/A') AS cargo,

    CONCAT(
        COALESCE(r.nombre_completo, 'SIN ASIGNAR'),
        ' - ',
        COALESCE(r.CARGO, 'N/A')
    ) AS responsable_info

FROM activos a
LEFT JOIN responsables r ON a.responsable_id = r.id
";

/* ================================
   APLICAR FILTROS
================================ */
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

/* ================================
   EJECUCIÓN
================================ */
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$datos = [];

while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $datos[] = $fila;
}

/* ================================
   RESPUESTA JSON (DATATABLE)
================================ */
echo json_encode([
    "data" => $datos
]);

?>