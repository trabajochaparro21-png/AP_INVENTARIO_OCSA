<?php

require '../../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$tabla=$_POST['tabla'];

$campos=
json_decode($_POST['campos'],true);

$spreadsheet =
new Spreadsheet();

$sheet =
$spreadsheet->getActiveSheet();

$columna=1;

foreach($campos as $campo){

    $sheet->setCellValueByColumnAndRow(
        $columna,
        1,
        $campo
    );

    $columna++;

}

$archivo =
"Plantilla_".$tabla.".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$archivo.'"');

$writer =
new Xlsx($spreadsheet);

$writer->save('php://output');
exit;