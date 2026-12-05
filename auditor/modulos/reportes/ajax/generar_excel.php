<?php

require '../../../vendor/autoload.php';
require '../../../config/database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$tabla =
$_POST['tabla'];

$campos =
json_decode($_POST['campos'],true);

if(empty($campos)){

    die("Debe seleccionar campos");

}

$columnas =
implode(",",$campos);

$sql =
"SELECT $columnas FROM `$tabla`";

$resultado =
$conn->query($sql);

$spreadsheet =
new Spreadsheet();

$sheet =
$spreadsheet->getActiveSheet();

$columna = 1;

foreach($campos as $campo){

    $sheet->setCellValueByColumnAndRow(
        $columna,
        1,
        $campo
    );

    $columna++;

}

$filaExcel = 2;

while($fila =
$resultado->fetch_assoc()){

    $columna = 1;

    foreach($campos as $campo){

        $sheet->setCellValueByColumnAndRow(
            $columna,
            $filaExcel,
            $fila[$campo]
        );

        $columna++;

    }

    $filaExcel++;

}

$archivo =
"Reporte_".$tabla."_".
date("YmdHis").".xlsx";

header('Content-Type:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

header('Content-Disposition:attachment;filename="'.$archivo.'"');

header('Cache-Control:max-age=0');

$writer =
new Xlsx($spreadsheet);

$writer->save('php://output');

exit;