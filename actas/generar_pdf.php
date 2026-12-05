<?php

session_start();

require_once '../config/database.php';
require_once '../vendor/fpdf/fpdf.php';

if (!isset($_GET['id'])) {
    die('ID no recibido');
}

$acta_id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| CONSULTAR ACTA
|--------------------------------------------------------------------------
*/

$sqlActa = "
SELECT
    a.*,
    u.nombre_completo AS usuario_genera
FROM actas a
INNER JOIN usuarios u
    ON u.id = a.usuario_id
WHERE a.id = ?
";

$stmt = $pdo->prepare($sqlActa);
$stmt->execute([$acta_id]);

$acta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$acta) {
    die('Acta no encontrada');
}

/*
|--------------------------------------------------------------------------
| CONSULTAR EQUIPOS
|--------------------------------------------------------------------------
*/

$sqlEquipos = "
SELECT
    ac.serial,
    ac.placa,
    ac.categoria,
    ac.marca,
    ac.modelo,
    ac.estado
FROM acta_detalle ad
INNER JOIN activos ac
    ON ac.id = ad.activo_id
WHERE ad.acta_id = ?
ORDER BY ac.serial
";

$stmtEquipos = $pdo->prepare($sqlEquipos);
$stmtEquipos->execute([$acta_id]);

$equipos = $stmtEquipos->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| CLASE PDF
|--------------------------------------------------------------------------
*/

class PDF extends FPDF
{
    public function Header()
    {
        // Logo (opcional)
        /*
        $this->Image(
            '../../assets/img/logo_ocensa.png',
            10,
            8,
            25
        );
        */

        $this->SetFillColor(25, 135, 84);

        $this->Rect(
            0,
            0,
            297,
            22,
            'F'
        );

        $this->SetTextColor(255, 255, 255);

        $this->SetFont(
            'Arial',
            'B',
            16
        );

        $this->Cell(
            0,
            15,
            utf8_decode('ACTA DE ENTREGA DE ACTIVOS'),
            0,
            1,
            'C'
        );

        $this->Ln(3);

        $this->SetTextColor(0, 0, 0);
    }

    public function Footer()
    {
        $this->SetY(-15);

        $this->SetFont(
            'Arial',
            'I',
            8
        );

        $this->Cell(
            0,
            10,
            utf8_decode('Página ') . $this->PageNo() . ' / {nb}',
            0,
            0,
            'C'
        );
    }
}

/*
|--------------------------------------------------------------------------
| CREAR PDF
|--------------------------------------------------------------------------
*/

$pdf = new PDF(
    'L',
    'mm',
    'A4'
);

$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont(
    'Arial',
    '',
    10
);

/*
|--------------------------------------------------------------------------
| DATOS GENERALES
|--------------------------------------------------------------------------
*/

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(40, 8, 'Código Acta:', 0, 0);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(70, 8, utf8_decode($acta['codigo']), 0, 0);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(30, 8, 'Fecha:', 0, 0);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(50, 8, $acta['fecha'], 0, 1);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(40, 8, 'Generada por:', 0, 0);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(
    120,
    8,
    utf8_decode($acta['usuario_genera']),
    0,
    1
);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(40, 8, 'Entregado a:', 0, 0);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(
    120,
    8,
    utf8_decode($acta['entregado_a']),
    0,
    1
);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(40, 8, 'Tipo:', 0, 0);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(
    120,
    8,
    utf8_decode($acta['tipo']),
    0,
    1
);

$pdf->Ln(6);
/*
|--------------------------------------------------------------------------
| TABLA DE EQUIPOS
|--------------------------------------------------------------------------
*/

$pdf->SetFillColor(25, 135, 84);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetDrawColor(200, 200, 200);

$pdf->SetFont(
    'Arial',
    'B',
    9
);

$pdf->Cell(50, 8, 'SERIAL', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'PLACA', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'CATEGORÍA', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'MARCA', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'MODELO', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'ESTADO', 1, 1, 'C', true);

$pdf->SetFont(
    'Arial',
    '',
    8
);

$pdf->SetTextColor(0, 0, 0);

foreach ($equipos as $equipo) {

    $pdf->Cell(
        50,
        8,
        utf8_decode($equipo['serial']),
        1
    );

    $pdf->Cell(
        30,
        8,
        utf8_decode($equipo['placa']),
        1
    );

    $pdf->Cell(
        40,
        8,
        utf8_decode($equipo['categoria']),
        1
    );

    $pdf->Cell(
        35,
        8,
        utf8_decode($equipo['marca']),
        1
    );

    $pdf->Cell(
        60,
        8,
        utf8_decode($equipo['modelo']),
        1
    );

    $pdf->Cell(
        40,
        8,
        utf8_decode($equipo['estado']),
        1
    );

    $pdf->Ln();
}

/*
|--------------------------------------------------------------------------
| SI NO EXISTEN EQUIPOS
|--------------------------------------------------------------------------
*/

if (count($equipos) == 0) {

    $pdf->Cell(
        255,
        10,
        utf8_decode('No existen activos asociados a esta acta.'),
        1,
        1,
        'C'
    );
}

$pdf->Ln(8);

/*
|--------------------------------------------------------------------------
| OBSERVACIONES
|--------------------------------------------------------------------------
*/

$pdf->SetFont(
    'Arial',
    'B',
    11
);

$pdf->Cell(
    0,
    8,
    'OBSERVACIONES',
    0,
    1
);

$pdf->SetFont(
    'Arial',
    '',
    10
);

$observaciones = trim($acta['observaciones']);

if ($observaciones == '') {
    $observaciones = 'Sin observaciones.';
}

$pdf->MultiCell(
    0,
    7,
    utf8_decode($observaciones)
);

$pdf->Ln(12);
/*
|--------------------------------------------------------------------------
| FIRMAS
|--------------------------------------------------------------------------
*/

$pdf->SetFont(
    'Arial',
    '',
    10
);

$pdf->Ln(10);

$pdf->Cell(
    120,
    8,
    '________________________________________',
    0,
    0,
    'C'
);

$pdf->Cell(
    40,
    8,
    '',
    0,
    0
);

$pdf->Cell(
    120,
    8,
    '________________________________________',
    0,
    1,
    'C'
);

$pdf->Cell(
    120,
    8,
    utf8_decode($acta['usuario_genera']),
    0,
    0,
    'C'
);

$pdf->Cell(
    40,
    8,
    '',
    0,
    0
);

$pdf->Cell(
    120,
    8,
    utf8_decode($acta['entregado_a']),
    0,
    1,
    'C'
);

$pdf->Cell(
    120,
    8,
    'Entrega',
    0,
    0,
    'C'
);

$pdf->Cell(
    40,
    8,
    '',
    0,
    0
);

$pdf->Cell(
    120,
    8,
    'Recibe',
    0,
    1,
    'C'
);

/*
|--------------------------------------------------------------------------
| CREAR DIRECTORIO PDF
|--------------------------------------------------------------------------
*/

$directorio = __DIR__ . '/pdf/';

if (!is_dir($directorio)) {

    mkdir(
        $directorio,
        0777,
        true
    );
}

/*
|--------------------------------------------------------------------------
| NOMBRE DEL PDF
|--------------------------------------------------------------------------
*/

$codigo = trim($acta['codigo']);

if ($codigo == '') {
    $codigo = 'ACTA_' . $acta['id'];
}

$nombrePDF = preg_replace(
    '/[^A-Za-z0-9_-]/',
    '_',
    $codigo
) . '.pdf';

$rutaPDF = $directorio . $nombrePDF;

/*
|--------------------------------------------------------------------------
| ELIMINAR PDF ANTERIOR
|--------------------------------------------------------------------------
*/

if (file_exists($rutaPDF)) {
    unlink($rutaPDF);
}

/*
|--------------------------------------------------------------------------
| GUARDAR PDF
|--------------------------------------------------------------------------
*/

$pdf->Output(
    'F',
    $rutaPDF
);

/*
|--------------------------------------------------------------------------
| ACTUALIZAR BASE DE DATOS
|--------------------------------------------------------------------------
*/

$sqlUpdate = "
UPDATE actas
SET pdf = ?
WHERE id = ?
";

$stmtUpdate = $pdo->prepare($sqlUpdate);

$stmtUpdate->execute([
    'modules/actas/pdf/' . $nombrePDF,
    $acta_id
]);

/*
|--------------------------------------------------------------------------
| MOSTRAR PDF
|--------------------------------------------------------------------------
*/

$pdf->Output(
    'I',
    $nombrePDF
);

exit;