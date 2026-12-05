<?php
session_start();

/*
|--------------------------------------------------------------------------
| Ajusta estas rutas si tu proyecto usa otra estructura.
|--------------------------------------------------------------------------
*/
$nombre = htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['username'] ?? 'Usuario', ENT_QUOTES, 'UTF-8');
$rol    = htmlspecialchars($_SESSION['rol'] ?? 'SIN ROL', ENT_QUOTES, 'UTF-8');

/*
|--------------------------------------------------------------------------
| Descomenta si quieres obligar login.
|--------------------------------------------------------------------------
*/
// if (!isset($_SESSION['id'])) {
//     header("Location: login.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acceso denegado | Gestión de Activos</title>
    <meta name="description" content="No tienes permisos para acceder a esta sección del sistema." />
    <meta name="robots" content="noindex, nofollow" />

    <style>
        :root {
            --bg-1: #0f172a;
            --bg-2: #111827;
            --card: rgba(255, 255, 255, 0.08);
            --card-border: rgba(255, 255, 255, 0.14);
            --text: #e5e7eb;
            --muted: #94a3b8;
            --danger: #ef4444;
            --danger-soft: rgba(239, 68, 68, 0.15);
            --warning: #f59e0b;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --success: #10b981;
            --shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
            --radius: 24px;
            --radius-sm: 14px;
            --transition: 0.25s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.14), transparent 35%),
                radial-gradient(circle at 85% 15%, rgba(239, 68, 68, 0.14), transparent 30%),
                radial-gradient(circle at 50% 80%, rgba(16, 185, 129, 0.08), transparent 25%),
                linear-gradient(135deg, var(--bg-1), var(--bg-2));
            color: var(--text);
            overflow-x: hidden;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: radial-gradient(circle at center, rgba(0,0,0,1), rgba(0,0,0,0.35));
            pointer-events: none;
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 780px;
        }

        .card {
            position: relative;
            overflow: hidden;
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            padding: 34px;
        }

        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(255,255,255,0.04), transparent 45%),
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.12), transparent 30%);
            pointer-events: none;
        }

        .header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .icon-wrap {
            width: 74px;
            height: 74px;
            min-width: 74px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, rgba(239, 68, 68, 0.22), rgba(239, 68, 68, 0.08));
            border: 1px solid rgba(239, 68, 68, 0.22);
            box-shadow: inset 0 0 18px rgba(239, 68, 68, 0.12);
            animation: pulse 2.8s infinite;
        }

        .icon {
            font-size: 2rem;
            line-height: 1;
            filter: drop-shadow(0 4px 14px rgba(239, 68, 68, 0.35));
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: inset 0 0 18px rgba(239, 68, 68, 0.12); }
            50% { transform: scale(1.03); box-shadow: inset 0 0 22px rgba(239, 68, 68, 0.18); }
        }

        .title-group {
            flex: 1;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            color: #fecaca;
            background: var(--danger-soft);
            border: 1px solid rgba(239, 68, 68, 0.22);
            padding: 8px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .title {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        .subtitle {
            font-size: 1rem;
            color: var(--muted);
            line-height: 1.6;
            max-width: 560px;
        }

        .content {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.25fr 0.95fr;
            gap: 24px;
            margin-top: 20px;
        }

        .panel {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 22px;
        }

        .panel h2 {
            font-size: 1rem;
            margin-bottom: 14px;
            color: #f8fafc;
        }

        .panel p {
            color: var(--muted);
            line-height: 1.7;
            font-size: 0.96rem;
        }

        .user-info {
            display: grid;
            gap: 14px;
        }

        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
        }

        .info-label {
            font-size: 0.9rem;
            color: var(--muted);
            font-weight: 600;
        }

        .info-value {
            font-size: 0.95rem;
            font-weight: 700;
            color: #f8fafc;
            text-align: right;
            word-break: break-word;
        }

        .role-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 800;
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(59, 130, 246, 0.2);
            color: #bfdbfe;
        }

        .actions {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .btn {
            appearance: none;
            border: none;
            outline: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 50px;
            padding: 0 18px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: transform var(--transition), box-shadow var(--transition), background var(--transition), border-color var(--transition);
            user-select: none;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            color: #fff;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.35);
        }

        .btn-secondary {
            background: rgba(255,255,255,0.05);
            color: var(--text);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.08);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #fecaca;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.16);
        }

        .footer-note {
            margin-top: 18px;
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        .countdown {
            font-weight: 800;
            color: #f8fafc;
        }

        .mini-alert {
            margin-top: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            background: rgba(245, 158, 11, 0.10);
            border: 1px solid rgba(245, 158, 11, 0.16);
            color: #fde68a;
            font-size: 0.92rem;
            line-height: 1.5;
            position: relative;
            z-index: 1;
        }

        .code-line {
            display: inline-block;
            margin-top: 8px;
            font-weight: 800;
            color: #fef3c7;
        }

        @media (max-width: 860px) {
            .content {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 24px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .icon-wrap {
                width: 64px;
                height: 64px;
                min-width: 64px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 14px;
            }

            .card {
                padding: 18px;
                border-radius: 18px;
            }

            .panel {
                padding: 16px;
            }

            .title {
                font-size: 1.55rem;
            }

            .subtitle {
                font-size: 0.95rem;
            }

            .info-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-value {
                text-align: left;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <div class="bg-grid"></div>

    <main class="container" role="main" aria-labelledby="titulo-acceso-denegado">
        <section class="card" aria-live="polite">
            <header class="header">
                <div class="icon-wrap" aria-hidden="true">
                    <span class="icon">⛔</span>
                </div>

                <div class="title-group">
                    <div class="badge">Acceso restringido</div>
                    <h1 class="title" id="titulo-acceso-denegado">No tienes autorización para acceder a esta sección</h1>
                    <p class="subtitle">
                        El sistema ha bloqueado esta acción porque tu perfil actual no cuenta con los permisos necesarios
                        para visualizar o administrar este recurso.
                    </p>
                </div>
            </header>

            <div class="content">
                <div class="panel">
                    <h2>¿Qué significa esto?</h2>
                    <p>
                        Tu sesión está activa, pero el rol asignado a tu cuenta no tiene privilegios suficientes
                        para ingresar a esta página o ejecutar esta acción.
                    </p>

                    <div class="mini-alert">
                        Si consideras que esto es un error, comunícate con el administrador del sistema
                        para validar permisos, roles o restricciones configuradas para tu usuario.
                        <span class="code-line">Código de acceso: 403 - Forbidden</span>
                    </div>
                </div>

                <div class="panel">
                    <h2>Información de la sesión</h2>

                    <div class="user-info">
                        <div class="info-row">
                            <span class="info-label">Usuario</span>
                            <span class="info-value"><?= $nombre ?></span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Rol actual</span>
                            <span class="info-value">
                                <span class="role-chip"><?= $rol ?></span>
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Estado</span>
                            <span class="info-value">Sesión activa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="actions">
                <button type="button" class="btn btn-primary" id="btnVolver">
                    ↩️ Volver a la página anterior
                </button>

                <a href="index.php" class="btn btn-secondary">
                    🏠 Ir al inicio
                </a>

                <a href="logout.php" class="btn btn-danger">
                    🚪 Cerrar sesión
                </a>
            </div>

            <p class="footer-note">
                Redirección automática al inicio en
                <span class="countdown" id="countdown">10</span>
                segundos.
            </p>
        </section>
    </main>

    <script>
        (function () {
            "use strict";

            const btnVolver = document.getElementById("btnVolver");
            const countdownEl = document.getElementById("countdown");
            let seconds = 10;

            // Volver atrás de forma segura
            btnVolver.addEventListener("click", function () {
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    window.location.href = "index.php";
                }
            });

            // Contador de redirección automática
            const timer = setInterval(function () {
                seconds--;
                if (countdownEl) {
                    countdownEl.textContent = String(seconds);
                }

                if (seconds <= 0) {
                    clearInterval(timer);
                    window.location.href = "index.php";
                }
            }, 1000);

            // Evita que el contador siga si la pestaña no está visible 
            document.addEventListener("visibilitychange", function () {
                // Se deja sin pausar para mantener UX simple en producción
            });
        })();
    </script>
</body>
</html>