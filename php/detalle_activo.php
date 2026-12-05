<?php

require_once "conexionbd.php";

$id = intval($_GET['id'] ?? 0);

if($id <= 0){

    die("
        <div class='alert alert-danger'>
            Activo no encontrado
        </div>
    ");
}

$sql = $conexion->prepare("

SELECT

    a.*,

    r.cedula,
    r.nombre_completo,
    r.AREA,
    r.CARGO,

    c.pdf_generado

FROM activos a

LEFT JOIN responsables r
    ON a.responsable_id = r.id

LEFT JOIN (

    SELECT
        serial,
        pdf_generado

    FROM checklist_alistamiento

    ORDER BY id DESC

) c
    ON c.serial = a.serial

WHERE a.id = :id

LIMIT 1

");

$sql->execute([
    'id' => $id
]);

$activo = $sql->fetch(PDO::FETCH_ASSOC);

if(!$activo){

    die("
        <div class='alert alert-danger'>
            No se encontró el activo
        </div>
    ");
}

?>

<div class="detalle-activo">

    <div class="hero-activo">

        <div class="hero-icon">

            <i class="fa-solid fa-laptop"></i>

        </div>

        <div>

            <h3>
                <?= htmlspecialchars($activo['marca']) ?>
                <?= htmlspecialchars($activo['modelo']) ?>
            </h3>

            <p>

                Serial:
                <strong>
                    <?= htmlspecialchars($activo['serial']) ?>
                </strong>

            </p>

            <p>

                Estado:
                <span class="badge bg-success">
                    <?= htmlspecialchars($activo['estado']) ?>
                </span>

            </p>

        </div>

    </div>

    <hr>

    <div class="row">

        <div class="col-md-6">

            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <i class="fa-solid fa-circle-info"></i>
                    Información General

                </div>

                <div class="card-body">

                    <p><strong>Serial:</strong> <?= htmlspecialchars($activo['serial']) ?></p>

                    <p><strong>Placa:</strong> <?= htmlspecialchars($activo['placa']) ?></p>

                    <p><strong>Categoría:</strong> <?= htmlspecialchars($activo['categoria']) ?></p>

                    <p><strong>Marca:</strong> <?= htmlspecialchars($activo['marca']) ?></p>

                    <p><strong>Modelo:</strong> <?= htmlspecialchars($activo['modelo']) ?></p>

                    <p><strong>No. Parte:</strong> <?= htmlspecialchars($activo['numero_parte']) ?></p>

                    <p><strong>Hostname:</strong> <?= htmlspecialchars($activo['hostname']) ?></p>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <i class="fa-solid fa-microchip"></i>
                    Hardware

                </div>

                <div class="card-body">

                    <p><strong>Procesador:</strong> <?= htmlspecialchars($activo['procesador']) ?></p>

                    <p><strong>Memoria:</strong> <?= htmlspecialchars($activo['memoria']) ?></p>

                    <p><strong>Almacenamiento:</strong> <?= htmlspecialchars($activo['almacenamiento']) ?></p>

                    <p><strong>Sistema Operativo:</strong> <?= htmlspecialchars($activo['sistema_operativo']) ?></p>

                    <p><strong>Estado SO:</strong> <?= htmlspecialchars($activo['estado_so']) ?></p>

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-md-6">

            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <i class="fa-solid fa-user"></i>

                    Responsable

                </div>

                <div class="card-body">

                    <p>

                        <strong>Cédula:</strong>

                        <?= htmlspecialchars($activo['cedula'] ?? 'Sin asignar') ?>

                    </p>

                    <p>

                        <strong>Nombre:</strong>

                        <?= htmlspecialchars($activo['nombre_completo'] ?? 'Sin asignar') ?>

                    </p>

                    <p>

                        <strong>Cargo:</strong>

                        <?= htmlspecialchars($activo['CARGO'] ?? 'No registrado') ?>

                    </p>

                    <p>

                        <strong>Área:</strong>

                        <?= htmlspecialchars($activo['AREA'] ?? 'No registrada') ?>

                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <i class="fa-solid fa-location-dot"></i>
                    Estado y Ubicación

                </div>

                <div class="card-body">

                    <p>

                        <strong>Estado:</strong>

                        <?= htmlspecialchars($activo['estado']) ?>

                    </p>

                    <p>

                        <strong>Ubicación:</strong>

                        <?= htmlspecialchars($activo['ubicacion']) ?>

                    </p>

                    <p>

                        <strong>Observación:</strong><br>

                        <?= nl2br(htmlspecialchars($activo['observacion'])) ?>

                    </p>

                </div>

            </div>

        </div>

    </div>

    <hr>

    <div class="acciones-detalle">

  <!-- EDITAR -->
 <a class="btn btn-warning btn-sm" href="php/editar.php?id=<?= $activo['id']; ?>" title="Editar"> <i class="fa-solid fa-pen-to-square"></i> </a>


<!-- GENERAR ASIGNACION -->

<a href="asignacion.php?serial=<?= urlencode($activo['serial']); ?>" 
   class="btn btn-sm btn-success" 
   title="Asignar Activo">
   <i class="fas fa-user-check"></i>
</a>

<!-- GENERAR RETIRO -->
<a href="desasignar.php?serial=<?= urlencode($activo['serial']); ?>"
   class="btn btn-sm btn-warning"
   title="Retirar Activo">
   <i class="fa-solid fa-right-from-bracket"></i>
</a>

        <!-- CHECKLIST -->
        <a class="btn btn-success btn-sm"
           href="checklist/checklist.php?serial=<?= $activo['serial'] ?>"
           title="Checklist">
           <i class="fa-solid fa-clipboard-check"></i>
        </a>

        <!-- PDF -->
        <?php if(!empty($activo['pdf_generado'])): ?>

            <a href="checklist/pdf_checklist/<?= basename($activo['pdf_generado']) ?>"
               target="_blank"
               class="btn btn-info btn-sm"
               title="Ver PDF">
               <i class="fa-solid fa-file-pdf"></i>
            </a>

        <?php else: ?>

            <span class="badge bg-danger" title="Pendiente">
                <i class="fa-solid fa-circle-xmark"></i>
            </span>

        <?php endif; ?>

<a href="bitlocker.php?serial=<?= urlencode($activo['serial']); ?>" 
   class="btn btn-sm btn-dark" 
   title="BitLocker">
   <i class="fas fa-shield-alt"></i>
</a>

        <!-- ELIMINAR -->
        <a class="btn btn-danger btn-sm"
           href="php/eliminar.php?id=<?= $activo['id']; ?>"
           onclick="return confirm('¿Eliminar este activo?')"
           title="Eliminar">
           <i class="fa-solid fa-trash"></i>
        </a>

    </div>

</div>