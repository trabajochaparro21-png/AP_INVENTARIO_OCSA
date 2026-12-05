<?php

require '../vendor/autoload.php';
require 'conexionbd.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

/* ===== LOGO ===== */

$logo = new Drawing();
$logo->setName('Logo');
$logo->setDescription('Logo Empresa');
$logo->setPath('../assets/logo.png'); // ruta del logo
$logo->setHeight(60);
$logo->setCoordinates('A1');
$logo->setWorksheet($sheet);

/* ===== TITULO ===== */

$sheet->mergeCells('A2:R2');
$sheet->setCellValue('A2', 'REPORTE DE ACTIVOS TECNOLÓGICOS');

$sheet->getStyle('A2')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

/* ===== FECHA ===== */

$sheet->mergeCells('A3:R3');
$sheet->setCellValue('A3', 'Fecha de generación: '.date('d/m/Y H:i'));

$sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

/* ===== ENCABEZADOS ===== */

$columnas = [
"ID",
"Serial",
"HostName",
"Categoría",
"Marca",
"No Parte",
"Modelo",
"Procesador",
"Memoria",
"Almacenamiento",
"SO",
"Estado",
"Ubicación",
"Observación",
"Responsable",
"Área",
"Cargo",
"Última Asignación"
];

$col = 'A';
$filaEncabezado = 5;

foreach ($columnas as $titulo){

    $sheet->setCellValue($col.$filaEncabezado,$titulo);

    $sheet->getStyle($col.$filaEncabezado)->getFont()->setBold(true);

    $sheet->getStyle($col.$filaEncabezado)->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setARGB('2E7D32');

    $sheet->getStyle($col.$filaEncabezado)->getFont()->getColor()->setARGB('FFFFFF');

    $sheet->getStyle($col.$filaEncabezado)->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $sheet->freezePane('A6');

    $sheet->setAutoFilter('A5:R5');
    
    $sheet->getColumnDimension($col)->setAutoSize(true);

    $col++;
}

/* ===== CONSULTA ===== */

$sql = $conexion->query("
SELECT
    a.*,
    CONCAT(r.cedula,' - ',r.nombre_completo) AS responsable_nombre,
    r.AREA,
    r.CARGO,
    ha.ultima_asignacion

FROM activos a

LEFT JOIN responsables r
    ON a.responsable_id = r.id

LEFT JOIN (
    SELECT
        activo_id,
        MAX(fecha_asignacion) AS ultima_asignacion
    FROM historial_asignaciones
    GROUP BY activo_id
) ha
    ON ha.activo_id = a.id

WHERE a.eliminado = 0

ORDER BY a.id DESC
");

/* ===== DATOS ===== */

$fila = 6;

while($row = $sql->fetch(PDO::FETCH_ASSOC)){

$sheet->setCellValue('A'.$fila,$row['id']);
$sheet->setCellValue('B'.$fila,$row['serial']);
$sheet->setCellValue('C'.$fila,$row['hostname']);
$sheet->setCellValue('D'.$fila,$row['categoria']);
$sheet->setCellValue('E'.$fila,$row['marca']);
$sheet->setCellValue('F'.$fila,$row['numero_parte']);
$sheet->setCellValue('G'.$fila,$row['modelo']);
$sheet->setCellValue('H'.$fila,$row['procesador']);
$sheet->setCellValue('I'.$fila,$row['memoria']);
$sheet->setCellValue('J'.$fila,$row['almacenamiento']);
$sheet->setCellValue('K'.$fila,$row['sistema_operativo']);
$sheet->setCellValue('L'.$fila,$row['estado']);
$sheet->setCellValue('M'.$fila,$row['ubicacion']);
$sheet->setCellValue('N'.$fila,$row['observacion']);
$sheet->setCellValue('O'.$fila,$row['responsable_nombre']);
$sheet->setCellValue('P'.$fila,$row['AREA']);
$sheet->setCellValue('Q'.$fila,$row['CARGO']);
$sheet->setCellValue('R'.$fila,$row['ultima_asignacion']);

$fila++;

}

/* ===== BORDES TABLA ===== */
$sheet->setCellValue(
    'R'.$fila,
    !empty($row['ultima_asignacion'])
        ? date('d/m/Y H:i', strtotime($row['ultima_asignacion']))
        : 'Sin asignación'
);
$sheet->getStyle('A5:R'.($fila-1))->getBorders()->getAllBorders()->setBorderStyle(
\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
);

/* ===== DESCARGA ===== */

$filename = "reporte_activos_".date("Y-m-d").".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;