<?php
require_once "php/auth_check.php";
requireRole(['ROOT', 'ADMIN', 'BASICO']);

require_once "php/conexionbd.php";

$nombre   = $_SESSION['nombre'] ?? 'Usuario';
$rol      = $_SESSION['rol'] ?? 'ADMIN';
$inicial  = strtoupper(substr($nombre, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Suministros</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include("assets/header_A.php"); ?>

<div class="mod-activos">
    <div class="toolbar">
        <?php if ($rol === 'ROOT' || $rol === 'ADMIN'): ?>
        <button id="btnNuevoRegistro" class="btn btn-primary">+ Nuevo Registro</button>
        <?php endif; ?>
        <div class="toolbar-right">
            <input type="text" id="buscadorSuministro" placeholder="Buscar suministro por nombre...">
            <label class="check-inline">
                <input type="checkbox" id="filtroStockBajo">
                Solo stock bajo
            </label>
        </div>
    </div>

    <!-- FORMULARIO NUEVO / EDITAR -->
    <div id="seccionRegistro" class="card" style="display:none;">
        <h2 id="tituloFormulario">Agregar Nuevo Suministro</h2>

        <form id="formAgregar">
            <input type="hidden" name="id" id="edit_id">

            <div class="form-grid">
                <div class="campo">
                    <label>Nombre del Suministro</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Ej: Guantes de látex" required>
                </div>

                <div class="campo">
                    <label>Cantidad Inicial</label>
                    <input type="number" name="cantidad" id="cantidad" value="0" min="0" required>
                </div>

                <div class="campo">
                    <label>Stock Mínimo</label>
                    <input type="number" name="stock_minimo" id="stock_minimo" value="0" min="0" required>
                </div>

                <div class="campo">
                    <label>Ubicación</label>
                    <input type="text" name="ubicacion" id="ubicacion" placeholder="Ej: Bodega A">
                </div>

                <div class="campo-boton actions-form">
                    <button type="submit" id="btnGuardar" class="btn btn-success">Guardar</button>
                    <button type="button" id="btnCancelarEdicion" class="btn btn-secondary" style="display:none;">Cancelar edición</button>
                </div>
            </div>
        </form>
    </div>

<div class="card tabla-card">
    <h2>Lista de Suministros</h2>
<!-- =========================
     DASHBOARD SIN GRÁFICOS (NUEVO)
========================= -->
<div class="card">
    <h2>📊 Análisis de Suministros</h2>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">
        
        <div class="card">
            <h3>Total Suministros</h3>

            <p id="totalCantidad" style="font-size:2rem;font-weight:bold;">0</p>

            <small id="totalRegistros" style="color:#7f8c8d;">
                0 registros
            </small>
        </div>

        <div class="card">
            <h3>Mayor Stock</h3>
            <p id="mayorStock" style="font-weight:bold;">-</p>
        </div>

        <div class="card">
            <h3>Menor Stock</h3>
            <p id="menorStock" style="font-weight:bold;">-</p>
        </div>

        <div class="card">
            <h3>Stock Bajo</h3>
            <p id="stockBajo" style="font-weight:bold;color:#e74c3c;">0</p>
        </div>

    </div>
</div>
    <div class="tabla-wrap">
        <table id="tablaSuministros">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cantidad</th>
                    <th>Stock Mínimo</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

    <!-- Modal Movimiento -->
    <div id="modalMovimiento" class="modal">
        <div class="modal-content">
            <span class="cerrar">&times;</span>
            <h2>Registrar Movimiento</h2>

            <form id="formMovimiento">
                <input type="hidden" name="suministro_id" id="suministro_id">

                <div class="campo">
                    <label>Tipo de movimiento</label>
                    <select name="tipo_movimiento" required>
                        <option value="ENTRADA">Entrada</option>
                        <option value="SALIDA">Salida</option>
                        <option value="AJUSTE">Ajuste</option>
                    </select>
                </div>

                <div class="campo">
                    <label>Cantidad</label>
                    <input type="number" name="cantidad" value="0" min="0" required>
                </div>

                <div class="campo">
                    <label>Observación</label>
                    <textarea name="observacion" placeholder="Observación"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Registrar</button>
            </form>
        </div>
    </div>

    <!-- Modal Historial -->
    <div id="modalHistorial" class="modal">
        <div class="modal-content modal-lg">
            <span class="cerrarHistorial">&times;</span>
            <h2>Historial de Movimientos</h2>

            <table id="tablaHistorial">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Anterior</th>
                        <th>Nueva</th>
                        <th>Observación</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Toast -->
    <div id="toastContainer" class="toast-container"></div>
</div>

<script>
    window.USER_ROLE = <?= json_encode($_SESSION['rol'] ?? 'BASICO') ?>;
</script>

<?php include("assets/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/scripts1.js"></script>
</body>
</html>