<?php

require_once __DIR__ . '/../config/config.php';
require_once BASE_PATH . '/php/auth_check.php';

$nombre  = $_SESSION['nombre'] ?? 'Usuario';
$rol     = $_SESSION['rol'] ?? 'USER';
$inicial = strtoupper(substr($nombre, 0, 1));

$esAdmin = ($rol === 'ROOT' || $rol === 'ADMIN');

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCENSA - Gestión de Activos</title>
    <!-- Favicon -->
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/favicon.ico">

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">

    

</head>

<body>

<div class="ocensa-layout">

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">

        <!-- HEADER -->
        <div class="sidebar-header">
            <h2>🖥</h2>
            <span class="role-badge">
                Activos TI <?= htmlspecialchars($rol) ?>
            </span>
        </div>

        <ul class="menu">

            <!-- Dashboard -->
            <li>
                <a href="<?= BASE_URL ?>/dashboard_bi/dashboard.php">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Activos -->
            <li class="menu-dropdown">
                <a href="#" class="menu-toggle">
                    <span class="icon">🗂️</span>
                    <span>Activos</span>
                    <span class="arrow">▾</span>
                </a>

                <ul class="submenu">
                    <li><a href="<?= BASE_URL ?>/inventario.php"><span class="icon">💻</span><span>Inventario</span></a></li>
                    <li><a href="<?= BASE_URL ?>/suministros.php"><span class ="icon">📦</span><span>Suministros</span></a></li>
                    <li><a href="<?= BASE_URL ?>/consulta_activos.php"><span class ="icon">🔎</span><span>Consulta historial</span></a></li>
                </ul>
            </li>

            <!-- Recordatorios -->
            <li class="menu-dropdown">
                <a href="#" class="menu-toggle">
                    <span class="icon">📅</span>
                    <span>Recordatorios</span>
                    <span class="arrow">▾</span>
                </a>

                <ul class="submenu">
                    <li><a href="<?= BASE_URL ?>/pendientes.php"><span class="icon">⏰</span><span>Pendientes</span></a></li>
                    <li><a href="<?= BASE_URL ?>/notas.php"><span class="icon">🗒️</span><span>Notas</span></a></li>
                </ul>
            </li>

            <!-- OPERACIONES (UNIFICADO ✅) -->
            <?php if ($esAdmin): ?>
            <li class="menu-dropdown">
                <a href="#" class="menu-toggle">
                    <span class="icon">⚙</span>
                    <span>Documentacion</span>
                    <span class="arrow">▾</span>
                </a>

                <ul class="submenu">
                    <li><a href="<?= BASE_URL ?>/asignacion.php"><span class="icon">📝</span><span>Generar Acta</span></a></li>
                    <li><a href="<?= BASE_URL ?>/desasignar.php"><span class="icon">📤</span><span>Generar Retiro</span></a></li>
                    <li><a href="<?= BASE_URL ?>/hoja_vida.php"><span class="icon">💻</span><span>Diagnóstico equipos</span></a></li>
                </ul>
            </li>
            <?php endif; ?>

            <!-- Checklist -->
            <li>
                <a href="<?= BASE_URL ?>/checklist/admin_checklist.php">
                    <span class="icon">✅</span>
                    <span>Checklist</span>
                </a>
            </li>

            <!-- CONFIGURACIÓN -->
            <li class="menu-dropdown">
                <a href="#" class="menu-toggle">
                    <span class="icon">⚙</span>
                    <span>Configuración</span>
                    <span class="arrow">▾</span>
                </a>

                <ul class="submenu">

                    <?php if ($rol === 'ROOT'): ?>
                        <li>
                            <a href="<?= BASE_URL ?>/auditor/modulos/reportes/reportes.php">
                                <span class="icon">📊</span><span>Reportes</span>
                            </a>
                        </li>

                        <li>
                            <a href="<?= BASE_URL ?>/usuarios.php">
                                <span class="icon">👥</span><span>Usuarios</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li>
                        <a href="<?= BASE_URL ?>/perfil.php">
                            <span class="icon">👤</span><span>Perfil</span>
                        </a>
                    </li>

                </ul>
            </li>

        </ul>

        <!-- FOOTER SIDEBAR -->
        <div class="sidebar-footer">
            Sistema OCENSA<br>
            <strong>V1.021.0</strong>
        </div>

    </aside>


    <!-- ===== MAIN ===== -->
    <div class="ocensa-main">

        <!-- ===== TOPBAR ===== -->
        <header class="ocensa-topbar">

            <div class="left-section">
                <button id="toggleBtn">☰</button>
                <h1 class="titulo-sistema">OCENSA Gestión de Activos</h1>
            </div>

            <div class="user-section">

                <div class="user-avatar">
                    <?= htmlspecialchars($inicial) ?>
                </div>

                <div class="user-data">
                    <span class="user-name"><?= htmlspecialchars($nombre) ?></span>
                    <span class="user-role"><?= htmlspecialchars($rol) ?></span>
                </div>

                <a href="<?= BASE_URL ?>/php/logout.php" class="logout-btn">
                    Cerrar Sesión
                </a>

            </div>

        </header>

        <!-- ===== CONTENIDO ===== -->
        <div class="contenido">
