<?php
require_once "auth_check.php";
requireRole(['ROOT', 'ADMIN']);

require_once "conexionbd.php";
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// ======================================================
// CONSULTA DE ACTIVOS ELIMINADOS
// ======================================================
$sql = $conexion->query("
    SELECT 
        a.id,
        a.serial,
        a.placa,
        a.categoria,
        a.marca,
        a.numero_parte,
        a.modelo,
        a.procesador,
        a.memoria,
        a.almacenamiento,
        a.sistema_operativo,
        a.estado_so,
        a.estado,
        a.ubicacion,
        a.observacion,
        CONCAT(r.cedula, ' - ', r.nombre_completo) AS responsable_nombre,
        a.fecha_registro,
        a.fecha_actualizacion,
        a.eliminado
    FROM activos a
    LEFT JOIN responsables r ON a.responsable_id = r.id
    WHERE a.eliminado = 1
    ORDER BY a.id DESC
");

$registros = $sql->fetchAll(PDO::FETCH_ASSOC);

// ======================================================
// CREAR EXCEL
// ======================================================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Activos Eliminados');

// ======================================================
// TÍTULO PRINCIPAL
// ======================================================
$sheet->mergeCells('A1:S1');
$sheet->setCellValue('A1', 'REPORTE DE ACTIVOS ELIMINADOS');

$sheet->getStyle('A1')->applyFromArray([
    'font' => [
        'bold' => true,
        'size' => 16,
        'color' => ['rgb' => 'FFFFFF']
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'C0392B']
    ]
]);

$sheet->getRowDimension(1)->setRowHeight(28);

// ======================================================
// SUBTÍTULO / FECHA
// ======================================================
$sheet->mergeCells('A2:S2');
$sheet->setCellValue('A2', 'Generado el: ' . date('d/m/Y H:i:s'));

$sheet->getStyle('A2')->applyFromArray([
    'font' => [
        'italic' => true,
        'size' => 10,
        'color' => ['rgb' => '555555']
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ]
]);

// ======================================================
// ENCABEZADOS
// ======================================================
$headers = [
    'A3' => 'ID',
    'B3' => 'Serial',
    'C3' => 'Placa',
    'D3' => 'Categoría',
    'E3' => 'Marca',
    'F3' => 'No. Parte',
    'G3' => 'Modelo',
    'H3' => 'Procesador',
    'I3' => 'Memoria',
    'J3' => 'Almacenamiento',
    'K3' => 'Sistema Operativo',
    'L3' => 'Estado SO',
    'M3' => 'Estado',
    'N3' => 'Ubicación',
    'O3' => 'Observación',
    'P3' => 'Responsable',
    'Q3' => 'Fecha Registro',
    'R3' => 'Fecha Actualización',
    'S3' => 'Estado Registro'
];

foreach ($headers as $cell => $text) {
    $sheet->setCellValue($cell, $text);
}

// Estilo encabezados
$sheet->getStyle('A3:S3')->applyFromArray([
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF']
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
        'wrapText' => true
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'DC3545']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'CCCCCC']
        ]
    ]
]);

$sheet->getRowDimension(3)->setRowHeight(24);

// ======================================================
// LLENAR DATOS
// ======================================================
$fila = 4;

foreach ($registros as $row) {
    $sheet->setCellValue('A' . $fila, $row['id']);
    $sheet->setCellValue('B' . $fila, $row['serial']);
    $sheet->setCellValue('C' . $fila, $row['placa']);
    $sheet->setCellValue('D' . $fila, $row['categoria']);
    $sheet->setCellValue('E' . $fila, $row['marca']);
    $sheet->setCellValue('F' . $fila, $row['numero_parte']);
    $sheet->setCellValue('G' . $fila, $row['modelo']);
    $sheet->setCellValue('H' . $fila, $row['procesador']);
    $sheet->setCellValue('I' . $fila, $row['memoria']);
    $sheet->setCellValue('J' . $fila, $row['almacenamiento']);
    $sheet->setCellValue('K' . $fila, $row['sistema_operativo']);
    $sheet->setCellValue('L' . $fila, $row['estado_so']);
    $sheet->setCellValue('M' . $fila, $row['estado']);
    $sheet->setCellValue('N' . $fila, $row['ubicacion']);
    $sheet->setCellValue('O' . $fila, $row['observacion']);
    $sheet->setCellValue('P' . $fila, $row['responsable_nombre'] ?? 'Sin asignar');
    $sheet->setCellValue('Q' . $fila, $row['fecha_registro']);
    $sheet->setCellValue('R' . $fila, $row['fecha_actualizacion']);
    $sheet->setCellValue('S' . $fila, 'ELIMINADO');

    // Estilo de fila
    $sheet->getStyle("A{$fila}:S{$fila}")->applyFromArray([
        'alignment' => [
            'vertical' => Alignment::VERTICAL_CENTER,
            'wrapText' => true
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'E0E0E0']
            ]
        ]
    ]);

    // Color suave rojo para eliminados
    $sheet->getStyle("A{$fila}:S{$fila}")->getFill()->setFillType(Fill::FILL_SOLID);
    $sheet->getStyle("A{$fila}:S{$fila}")->getFill()->getStartColor()->setRGB('FFF5F5');

    $fila++;
}

// ======================================================
// SI NO HAY DATOS
// ======================================================
if (count($registros) === 0) {
    $sheet->mergeCells('A4:S4');
    $sheet->setCellValue('A4', 'No existen activos eliminados para exportar.');

    $sheet->getStyle('A4')->applyFromArray([
        'font' => [
            'italic' => true,
            'size' => 12,
            'color' => ['rgb' => '666666']
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER
        ]
    ]);
}

// ======================================================
// AUTO AJUSTE DE COLUMNAS
// ======================================================
foreach (range('A', 'S') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ======================================================
// CONGELAR ENCABEZADOS
// ======================================================
$sheet->freezePane('A4');

// ======================================================
// NOMBRE DEL ARCHIVO
// ======================================================
$nombreArchivo = 'Activos_Eliminados_' . date('Y-m-d_H-i-s') . '.xlsx';

// ======================================================
// LIMPIAR BUFFER (IMPORTANTE)
// ======================================================
if (ob_get_length()) {
    ob_end_clean();
}

// ======================================================
// HEADERS DE DESCARGA
// ======================================================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $nombreArchivo . '"');
header('Cache-Control: max-age=0');
header('Expires: 0');
header('Pragma: public');

// ======================================================
// SALIDA DEL ARCHIVO
// ======================================================
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;