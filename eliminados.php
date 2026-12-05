<?php
require_once "php/auth_check.php";
requireRole(['ROOT', 'ADMIN']);

require_once "php/conexionbd.php";

$nombre   = $_SESSION['nombre'] ?? 'Usuario';
$rol      = $_SESSION['rol'] ?? 'ADMIN';
$inicial  = strtoupper(substr($nombre, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <!-- ================= META ================= -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Listado de activos eliminados">
    <title>🗑️ Activos Eliminados | Panel Administrativo</title>

    <!-- ================= ESTILOS ================= -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="css/inventario.css">

    <!-- ================= SCRIPTS BASE ================= -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <style>
        /* =========================================
           ESTILOS EXTRA SOLO PARA ESTA VISTA
        ========================================= */
        .titulo-seccion {
            margin: 20px 0 10px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #fff5f5, #ffe3e3);
            border-left: 6px solid #dc3545;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .titulo-seccion h2 {
            margin: 0;
            font-size: 24px;
            color: #b02a37;
        }

        .titulo-seccion p {
            margin: 6px 0 0;
            color: #6c757d;
            font-size: 14px;
        }

        .barra-superior {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin: 15px 0 20px;
        }

        .accionesel {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s ease-in-out;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-1px);
            opacity: 0.95;
        }

        .btn-primary {
            background: #0d6efd;
            color: #fff;
        }

        .btn-success {
            background: #198754;
            color: #fff;
        }

        .btn-secondary {
            background: #6c757d;
            color: #fff;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 20px;
        }

        .badge-danger {
            background: #f8d7da;
            color: #842029;
        }

        .tabla-contenedor {
            background: #fff;
            padding: 15px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .filtro-input {
            width: 100%;
            margin-top: 6px;
            padding: 4px 6px;
            font-size: 12px;
            display: none;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        #buscadorGlobal {
            margin-bottom: 15px;
        }

        .dataTables_filter input {
            padding: 8px 12px !important;
            border-radius: 10px !important;
            border: 1px solid #ccc !important;
            min-width: 260px;
        }

        .mensaje-vacio {
            text-align: center;
            padding: 30px;
            color: #6c757d;
            font-weight: 500;
        }

        .barra-inferior {
            margin-top: 14px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>

<body>

    <!-- ================= HEADER ================= -->
    <?php include("assets/header_A.php"); ?>

    <!-- ================= CONTENIDO PRINCIPAL ================= -->
    <main class="container">

        <!-- ================= TÍTULO ================= -->
        <section class="titulo-seccion">
            <h2>🗑️ Activos Eliminados</h2>
            <p>En esta vista se muestran únicamente los activos marcados como eliminados. Puedes restaurarlos cuando sea necesario.</p>
        </section>

        <!-- ================= BUSCADOR GLOBAL ================= -->
        <section id="buscadorGlobal"></section>

        <!-- ================= BARRA SUPERIOR ================= -->
        <section class="barra-superior">
            <div class="accionesel">
                <a href="inventario.php" class="btn btn-primary">📦 Volver al Inventario</a>
                <a href="php/exportar_excel_eliminados.php" class="btn btn-secondary">📊 Exportar Eliminados</a>
            </div>
        </section>

        <!-- ================= TABLA ================= -->
        <section class="tabla-contenedor">
            <table id="tablaActivos" class="display" style="width:100%">
                <thead>
                    <tr>
                        <?php
                        $columnas = [
                            "ID", "Serial", "Placa", "Categoría", "Marca", "No. Parte",
                            "Modelo", "Procesador", "Memoria", "Almacenamiento",
                            "SO", "Estado SO", "Estado", "Ubicación",
                            "Observación", "Responsable", "Registro",
                            "Actualización", "Estado Registro"
                        ];

                        foreach ($columnas as $index => $columna) {
                            echo "<th>{$columna}<br>
                                  <input class='filtro-input' data-col='{$index}'></th>";
                        }
                        ?>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = $conexion->query("
                        SELECT a.*, 
                               CONCAT(r.cedula, ' - ', r.nombre_completo) AS responsable_nombre
                        FROM activos a
                        LEFT JOIN responsables r ON a.responsable_id = r.id
                        WHERE a.eliminado = 1
                        ORDER BY a.id DESC
                    ");

                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) :
                    ?>
                        <tr>
                            <td><?= (int)$row['id']; ?></td>
                            <td><?= htmlspecialchars($row['serial'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['placa'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['categoria'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['marca'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['numero_parte'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['modelo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['procesador'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['memoria'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['almacenamiento'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['sistema_operativo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['estado_so'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['estado'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['ubicacion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['observacion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['responsable_nombre'] ?? 'Sin asignar', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['fecha_registro'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['fecha_actualizacion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>

                            <!-- Estado visual -->
                            <td>
                                <span class="badge badge-danger">🗑️ Eliminado</span>
                            </td>

                            <!-- Acciones -->
                            <td>
                                <div class="acciones">
                                    <a class="btn btn-success"
                                       href="php/restaurar.php?id=<?= (int)$row['id']; ?>"
                                       onclick="return confirm('¿Deseas restaurar este activo?')">
                                        ♻️ Restaurar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

    </main>

    <!-- ================= FOOTER ================= -->
    <?php include("assets/footer.php"); ?>

    <!-- ================= SCRIPT DATATABLE ================= -->
    <script>
        $(document).ready(function () {

            var table = $('#tablaActivos').DataTable({
                lengthMenu: [10, 20, 50, 100],
                pageLength: 20,
                order: [[0, "desc"]],
                responsive: true,
                autoWidth: false,

                dom:
                    "ft" +
                    "<'barra-inferior'lpi>",

                language: {
                    search: "",
                    searchPlaceholder: "🔎 Buscar activos eliminados...",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    zeroRecords: "No se encontraron activos eliminados",
                    emptyTable: "No hay activos eliminados registrados",
                    paginate: {
                        previous: "Anterior",
                        next: "Siguiente"
                    }
                },

                initComplete: function () {
                    // Mover buscador arriba
                    var buscador = $('.dataTables_filter');
                    $('#buscadorGlobal').html('').append(buscador);

                    // Filtros por columna
                    $('.filtro-input').on('keyup change', function () {
                        var col = $(this).data('col');
                        table.column(col).search(this.value).draw();
                    });
                }
            });

            // Mostrar / ocultar filtros por columna al hacer click en el encabezado
            $('#tablaActivos thead').on('click', 'th', function () {
                var input = $(this).find(".filtro-input");

                if (input.length) {
                    $(".filtro-input").not(input).hide();
                    input.toggle().focus();
                }
            });

            // Evitar que el click en el input dispare el ordenamiento
            $('#tablaActivos thead').on('click', '.filtro-input', function (e) {
                e.stopPropagation();
            });

        });
    </script>

</body>
</html>