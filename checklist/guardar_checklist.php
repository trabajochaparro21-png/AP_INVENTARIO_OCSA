<?php
require('fpdf/fpdf.php');
include '../php/conexion.php';

// ========================
// RECIBIR DATOS
// ========================
$activo_id = $_POST['activo_id'] ?? 0;
$nombre = $_POST['nombre'] ?? '';
$fecha = $_POST['fecha'] ?? date('Y-m-d');

// Validación básica
if(!$activo_id){
    die("❌ Activo no válido");
}

// ========================
// OBTENER SERIAL
// ========================
$stmt = $pdo->prepare("SELECT serial FROM activos WHERE id=?");
$stmt->execute([$activo_id]);
$serial = $stmt->fetchColumn();

if(!$serial){
    die("❌ No se encontró el activo");
}

// ========================
// VALIDAR DUPLICADO
// ========================
$stmt = $pdo->prepare("
SELECT id FROM checklist_alistamiento
WHERE activo_id=? AND estado='COMPLETADO'
");
$stmt->execute([$activo_id]);

if($stmt->rowCount() > 0){
    die("❌ Este equipo ya tiene checklist generado");
}

// ========================
// INSERTAR CABECERA
// ========================
$stmt = $pdo->prepare("
INSERT INTO checklist_alistamiento
(activo_id,serial,nombre,fecha,estado)
VALUES (?,?,?,?, 'COMPLETADO')
");
$stmt->execute([$activo_id,$serial,$nombre,$fecha]);

$checklist_id = $pdo->lastInsertId();

// ========================
// INSERTAR DETALLE
// ========================
if(isset($_POST['paso'])){
    foreach($_POST['paso'] as $param_id => $v){
        $stmt = $pdo->prepare("
        INSERT INTO checklist_detalle (checklist_id,paso,completado)
        VALUES (?,?,1)
        ");
        $stmt->execute([$checklist_id,$param_id]);
    }
}

// ========================
// CREAR CARPETA PDF (FIX ERROR)
// ========================
$dir = __DIR__ . '/pdf_checklist/';

if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

// ========================
// RUTA FINAL PDF
// ========================
$ruta = $dir . $serial . ".pdf";

// ========================
// GENERAR PDF
// ========================
$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'CHECKLIST DE ALISTAMIENTO OCENSA',0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Cell(0,7,"Serial: $serial",0,1);
$pdf->Cell(0,7,"Tecnico: $nombre",0,1);
$pdf->Cell(0,7,"Fecha: $fecha",0,1);

$pdf->Ln(5);

// ========================
// ENCABEZADO TABLA
// ========================
$pdf->SetFont('Arial','B',10);

$pdf->Cell(15,8,'#',1);
$pdf->Cell(135,8,'Descripcion',1);
$pdf->Cell(40,8,'Estado',1);
$pdf->Ln();

// ========================
// CUERPO TABLA
// ========================
$pdf->SetFont('Arial','',9);

$stmt = $pdo->prepare("
SELECT cp.orden, cp.descripcion
FROM checklist_detalle cd
JOIN checklist_parametros cp ON cp.id=cd.paso
WHERE cd.checklist_id=?
ORDER BY cp.orden
");
$stmt->execute([$checklist_id]);

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $pdf->Cell(15,7,$row['orden'],1);
    $pdf->Cell(135,7,utf8_decode($row['descripcion']),1);
    $pdf->Cell(40,7,'OK',1);
    $pdf->Ln();
}

// ========================
// GUARDAR PDF
// ========================
$pdf->Output("F", $ruta);

// ========================
// GUARDAR RUTA EN BD
// ========================
$stmt = $pdo->prepare("
UPDATE checklist_alistamiento
SET pdf_generado=?
WHERE id=?
");
$stmt->execute([$ruta,$checklist_id]);

// ========================
// MENSAJE + REDIRECCIÓN PROFESIONAL
// ========================
echo "
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Checklist Generado</title>

    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            text-align: center;
            animation: fadeIn 0.5s ease;
        }
        .card h2 {
            color: #28a745;
            margin-bottom: 10px;
        }
        .card p {
            color: #555;
        }
        @keyframes fadeIn {
            from {opacity:0; transform: translateY(20px);}
            to {opacity:1; transform: translateY(0);}
        }
    </style>

    <script>
        // Redirige después de 2 segundos
        setTimeout(function(){
            window.location.href = '../inventario.php';
        }, 2000);
    </script>
</head>

<body>
    <div class='card'>
        <h2>✅ PDF generado correctamente</h2>
        <p>El checklist del equipo <strong>$serial</strong> ha sido creado.</p>
        <p>Redirigiendo al inventario...</p>
    </div>
</body>
</html>
";
exit;