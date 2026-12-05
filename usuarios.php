<?php
require_once "php/auth_check.php";
requireRole(['ROOT']);

require_once "php/conexionbd.php";

$nombre   = $_SESSION['nombre'] ?? 'ROOT';
$rol      = $_SESSION['rol'] ?? 'ROOT';
$inicial  = strtoupper(substr($nombre, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios | Sistema</title>

    <link rel="stylesheet" href="css/usuarios.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery (si ya lo tienes en header, no pasa nada) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<?php include("assets/header_A.php"); ?>

<div class="usuarios-page">
    <div class="usuarios-container">

        <div class="page-header">
            <div>
                <h1>👤 Gestión de Usuarios</h1>
                
            </div>

            <button class="btn btn-primary" id="btnNuevoUsuario">
                + Nuevo Usuario
            </button>
        </div>

        <!-- RESUMEN -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-title">Total Usuarios</span>
                <span class="stat-value" id="totalUsuarios">0</span>
            </div>
            <div class="stat-card">
                <span class="stat-title">Activos</span>
                <span class="stat-value success" id="totalActivos">0</span>
            </div>
            <div class="stat-card">
                <span class="stat-title">Inactivos</span>
                <span class="stat-value danger" id="totalInactivos">0</span>
            </div>
        </div>

        <!-- FILTROS -->
        <div class="card filtros-card">
            <div class="filtros-grid">
                <div class="input-group">
                    <label for="filtroBusqueda">Buscar</label>
                    <input type="text" id="filtroBusqueda" placeholder="Usuario, nombre o cédula...">
                </div>

                <div class="input-group">
                    <label for="filtroRol">Rol</label>
                    <select id="filtroRol">
                        <option value="">Todos</option>
                        <option value="ROOT">ROOT</option>
                        <option value="ADMIN">ADMIN</option>
                        <option value="BASICO">BÁSICO</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="filtroEstado">Estado</label>
                    <select id="filtroEstado">
                        <option value="">Todos</option>
                        <option value="1">Activos</option>
                        <option value="0">Inactivos</option>
                    </select>
                </div>

                <div class="acciones-filtro">
                    <button class="btn btn-secondary" id="btnFiltrar">Filtrar</button>
                    <button class="btn btn-light" id="btnLimpiarFiltros">Limpiar</button>
                </div>
            </div>
        </div>

        <!-- TABLA -->
        <div class="card tabla-card">
            <div class="tabla-responsive">
                <table class="tabla-usuarios">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Cédula</th>
                            <th>Nombre Completo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Fecha Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaUsuariosBody">
                        <tr>
                            <td colspan="8" class="text-center">Cargando usuarios...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
        <div class="modal-header">
            <h2 id="modalTitulo">Nuevo Usuario</h2>
            <button class="btn-close" id="btnCerrarModal">&times;</button>
        </div>

        <form id="formUsuario" autocomplete="off">
            <input type="hidden" id="id" name="id">

            <div class="form-grid">
                <div class="input-group">
                    <label for="username">Usuario *</label>
                    <input type="text" id="username" name="username" required maxlength="50">
                </div>

                <div class="input-group">
                    <label for="cedula">Cédula</label>
                    <input type="text" id="cedula" name="cedula" maxlength="20">
                </div>

                <div class="input-group full">
                    <label for="nombre_completo">Nombre Completo *</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" required maxlength="150">
                </div>

                <div class="input-group">
                    <label for="password">Contraseña <span id="passwordHint">*</span></label>
                    <input type="password" id="password" name="password" maxlength="255">
                </div>

                <div class="input-group">
                    <label for="confirm_password">Confirmar Contraseña</label>
                    <input type="password" id="confirm_password" name="confirm_password" maxlength="255">
                </div>

                <div class="input-group">
                    <label for="rolUsuario">Rol *</label>
                    <select id="rolUsuario" name="rol" required>
                        <option value="">Seleccione...</option>
                        <option value="ROOT">ROOT</option>
                        <option value="ADMIN">ADMIN</option>
                        <option value="BASICO">BÁSICO</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="estadoUsuario">Estado *</label>
                    <select id="estadoUsuario" name="estado" required>
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-light" id="btnCancelarModal">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="btnGuardarUsuario">Guardar Usuario</button>
            </div>
        </form>
    </div>
</div>

<?php include("assets/footer.php"); ?>

<script src="js/usuarios.js"></script>
</body>
</html>