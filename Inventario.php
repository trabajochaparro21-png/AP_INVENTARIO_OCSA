<?php
require_once "php/auth_check.php";
requireRole(['ROOT', 'ADMIN', 'BASICO']);

require_once "php/conexionbd.php";

$nombre   = $_SESSION['nombre'];
$rol      = $_SESSION['rol'];
$inicial  = strtoupper(substr($nombre, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <!-- ================= META ================= -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema Profesional de Gestión de Activos">
    <title>Gestión de Activos | Panel Administrativo</title>

    <!-- ================= ESTILOS ================= -->
    <link rel="stylesheet" href="css/inventario.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- ================= SCRIPTS BASE ================= -->j
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    
</head>

<body>

    <!-- ================= HEADER (EXTERNO) ================= -->                                                                                       
    <?php include("assets/header_A.php"); ?>

    <!-- ================= CONTENIDO PRINCIPAL ================= -->
    <main class="container-fluid px-3">

        <!-- Buscador Global -->
        <section id="buscadorGlobal"></section>

        <!-- Barra superior -->
        <section class="barra-superior">
        <?php if ($rol === 'ROOT'|| $rol === 'ADMIN'): ?>
            <button class="btn btn-primary" onclick="abrirModal()">
                + Registrar Activo
            </button>
        <?php endif; ?>
        <div class="svg-wrapper">
            <svg height="40" width="180" xmlns="http://www.w3.org/2000/svg">
                <rect id="shape" height="40" width="180"></rect>
            </svg>
            <div id="text">
                <a href="eliminados.php">
                <span class="spot"></span>🗑️ equipos retirados
                </a>
            </div>
        </div>

        <?php if ($rol === 'ROOT'|| $rol === 'ADMIN'): ?>
        <div class="svg-wrapper">
            <svg height="40" width="180" xmlns="http://www.w3.org/2000/svg">
                <rect id="shape" height="40" width="180"></rect>
            </svg>
            <div id="text">
                <a href="hoja_vida.php">
                <span class="spot"></span>💻Diagnóstico equipos
                </a>
            </div>
        </div>
    <?php endif; ?>
    
        <div class="svg-wrapper">
            <svg height="40" width="180" xmlns="http://www.w3.org/2000/svg">
                <rect id="shape" height="40" width="180"></rect>
            </svg>
            <div id="text">
                <a href="php/exportar_excel.php">
                <span class="spot"></span>📊 Exportar Excel
                </a>
            </div>
        </div>

    
        </section>
        <!-- ================= TABLA ================= -->
        <section class="tabla-contenedor">
            <table id="tablaActivos" class="display">
                <thead>
                    <tr>
                        <?php
                        $columnas = [
                            "Serial", "Placa", "Categoría", "Marca", "No. Parte",
                            "Modelo","Hostname", "Estado", "Ubicación",
                            "Observación", "Responsable"
                        ];

                        foreach ($columnas as $index => $columna) {
echo "<th>{$columna}<br>
      <input
          type='text'
          class='filtro-input'
          id='filtro_{$index}'
          name='filtro_{$index}'
          data-col='{$index}'
          placeholder='Filtrar'>
      </th>";
                        }
                        ?>
                        <th class="col-acciones">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = $conexion->query("
                    SELECT a.*, 
                        CONCAT(r.cedula, ' - ', r.nombre_completo) AS responsable_nombre,
                        c.pdf_generado
                    FROM activos a
                    LEFT JOIN responsables r ON a.responsable_id = r.id
                    LEFT JOIN (
                        SELECT serial, pdf_generado
                        FROM checklist_alistamiento
                        ORDER BY id DESC
                    ) c ON c.serial = a.serial
                    WHERE a.eliminado = 0
                    GROUP BY a.id
                    ORDER BY a.id DESC
                    ");

                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) :
                       
                    ?>
                        <tr>
                            
                            <td><?= htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['placa'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['categoria'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['marca'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['numero_parte'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['modelo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['hostname'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['estado'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['ubicacion'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['observacion'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['responsable_nombre'] ?? 'Sin asignar', ENT_QUOTES, 'UTF-8'); ?></td>

<td class="col-acciones">

    <div class="acciones">

    <button
        class="btn btn-primary btn-sm"
        onclick="verActivo(<?= $row['id'] ?>)">

        <i class="fa-solid fa-eye"></i>

    </button>

    </div>

</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

    </main>
<div class="modal fade"
    id="modalDetalleActivo"
    tabindex="-1">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="fa-solid fa-desktop"></i>

                    Información del Activo

                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div
                class="modal-body"
                id="contenidoDetalleActivo">

                <div class="text-center p-5">

                    <i class="fas fa-spinner fa-spin"></i>

                    Cargando información...

                </div>

            </div>

        </div>

    </div>

</div>

    <!-- ================= MODAL ================= -->
    <div id="modalRegistro" class="modal-flotante">
        <div class="modal-contenido">

            <button class="close" onclick="cerrarModal()">&times;</button>
            <h3>Registrar Nuevo Activo</h3>

            <form action="php/guardar.php" method="POST" class="form-grid">

                <input type="text" name="serial" placeholder="Serial *" required>
                <input type="text" name="placa" placeholder="Placa">
                <input type="text" name="categoria" placeholder="Categoría">
                <input type="text" name="marca" placeholder="Marca">
                <input type="text" name="numero_parte" placeholder="Número de Parte">
                <input type="text" name="modelo" placeholder="Modelo">
                <input type="text" name="procesador" placeholder="Procesador">
                <input type="text" name="memoria" placeholder="Memoria">
                <input type="text" name="almacenamiento" placeholder="Almacenamiento">
                <input type="text" name="sistema_operativo" placeholder="Sistema Operativo">
                <input type="text" name="estado_so" placeholder="Estado SO">
                <input type="text" name="hostname" placeholder="Hostname">
                <input type="text" name="estado" placeholder="Estado">
                <input type="text" name="ubicacion" placeholder="Ubicación">
                <textarea name="observacion" placeholder="Observaciones"></textarea>

                <button class="btn btn-success" type="submit">
                    Guardar Activo
                </button>
            </form>

            <hr>

            <button class="btn btn-secondary" onclick="toggleImportar()">
                📂 Importar Excel
            </button>

            <!-- CONTENEDOR OCULTO -->
            <div id="contenedorImportar" class="importar-box">

                <h4>Importar desde Excel</h4>

                <form action="php/importar_excel.php" method="POST" enctype="multipart/form-data">
        
                    <input type="file" name="archivo_excel" accept=".xls,.xlsx" required>

                    <button class="btn btn-primary" type="submit">
                        Importar Excel
                    </button>

                </form>

            </div>

        </div>
    </div>

<!-- MODAL EDITAR ACTIVO -->
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">
          <i class="fa-solid fa-pen-to-square"></i> Editar Activo
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="contenidoEditar">
        <!-- Aquí se carga editar.php -->
        <div class="text-center p-4">
          <i class="fa fa-spinner fa-spin"></i> Cargando información...
        </div>
      </div>

    </div>
  </div>
</div>

    <div id="overlay" class="overlay" onclick="cerrarModal()"></div>

    <!-- ================= SCRIPTS ================= -->

    <script src="js/inventario.js"></script>
    
<?php include("assets/footer.php"); ?>

</body>

</html>

