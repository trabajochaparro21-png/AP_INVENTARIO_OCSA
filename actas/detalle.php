<?php
session_start();

require_once '../config/database.php';

if (!isset($_GET['id'])) {
    die("ID de acta no recibido.");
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

$stmtActa = $pdo->prepare($sqlActa);
$stmtActa->execute([$acta_id]);

$acta = $stmtActa->fetch(PDO::FETCH_ASSOC);

if (!$acta) {
    die("Acta no encontrada.");
}

/*
|--------------------------------------------------------------------------
| CONSULTAR EQUIPOS DEL ACTA
|--------------------------------------------------------------------------
*/

$sqlEquipos = "
SELECT
    ac.id,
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
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detalle Acta <?= htmlspecialchars($acta['codigo']) ?></title>

https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css

https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css

<style>

body{
    background:#f4f7f6;
}

.card{
    border:none;
    border-radius:15px;
}

.header-acta{
    background:linear-gradient(135deg,#0f5132,#198754);
    color:white;
}

.tabla-verde thead{
    background:#198754;
    color:white;
}

.badge-generada{
    background:#198754;
}

.badge-firmada{
    background:#0d6efd;
}

.info-label{
    font-weight:600;
    color:#198754;
}

</style>

</head>

<body>

<div class="container-fluid py-4">

    <div class="card shadow-lg">

        <div class="card-header header-acta">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h3 class="mb-1">
                        <i class="fas fa-file-signature"></i>
                        Detalle de Acta
                    </h3>

                    <small>
                        Código:
                        <?= htmlspecialchars($acta['codigo']) ?>
                    </small>
                </div>

                <div>

                    <?php if($acta['estado'] == 'FIRMADA'): ?>

                        <span class="badge badge-firmada p-2">
                            ACTA FIRMADA
                        </span>

                    <?php else: ?>

                        <span class="badge badge-generada p-2">
                            ACTA GENERADA
                        </span>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <div class="info-label">
                        Código Acta
                    </div>

                    <div>
                        <?= htmlspecialchars($acta['codigo']) ?>
                    </div>

                </div>

                <div class="col-md-3 mb-3">

                    <div class="info-label">
                        Fecha
                    </div>

                    <div>
                        <?= htmlspecialchars($acta['fecha']) ?>
                    </div>

                </div>

                <div class="col-md-3 mb-3">

                    <div class="info-label">
                        Generada por
                    </div>

                    <div>
                        <?= htmlspecialchars($acta['usuario_genera']) ?>
                    </div>

                </div>

                <div class="col-md-3 mb-3">

                    <div class="info-label">
                        Tipo Acta
                    </div>

                    <div>
                        <?= htmlspecialchars($acta['tipo']) ?>
                    </div>

                </div>

            </div>

            <hr>

            <div class="row">

                <div class="col-md-12">

                    <div class="info-label mb-1">
                        Entregado a
                    </div>

                    <div class="alert alert-success">

                        <i class="fas fa-user-check"></i>

                        <?= htmlspecialchars($acta['entregado_a']) ?>

                    </div>

                </div>

            </div>

            <hr>

            <h5 class="mb-3">

                <i class="fas fa-laptop"></i>

                Equipos Asociados

            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover tabla-verde">

                    <thead>

                        <tr>

                            <th>Serial</th>
                            <th>Placa</th>
                            <th>Categoría</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Estado</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if(count($equipos) > 0): ?>

                            <?php foreach($equipos as $equipo): ?>

                                <tr>

                                    <td><?= htmlspecialchars($equipo['serial']) ?></td>

                                    <td><?= htmlspecialchars($equipo['placa']) ?></td>

                                    <td><?= htmlspecialchars($equipo['categoria']) ?></td>

                                    <td><?= htmlspecialchars($equipo['marca']) ?></td>

                                    <td><?= htmlspecialchars($equipo['modelo']) ?></td>

                                    <td><?= htmlspecialchars($equipo['estado']) ?></td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="6" class="text-center text-muted">

                                    No existen equipos asociados.

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <hr>

            <div class="row">

                <div class="col-md-12">

                    <div class="info-label mb-2">

                        Observaciones

                    </div>

                    <div class="card border-success">

                        <div class="card-body">

                            <?= nl2br(htmlspecialchars($acta['observaciones'] ?? 'Sin observaciones')) ?>

                        </div>

                    </div>

                </div>

            </div>

            <div class="text-end mt-4">

                crear.php

                    <i class="fas fa-arrow-left"></i>

                    Volver

                </a>

                generar_pdf.php?id=<?= $acta_id ?>                   class="btn btn-success">

                    <i class="fas fa-file-pdf"></i>

                    Generar PDF

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>