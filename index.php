<?php
session_start();


if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard_bi/dashboard.php");
     exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCENSA | Cargando...</title>
    <meta name="description" content="Cargando sistema de gestión de activos">
    <meta name="theme-color" content="#05070d">

    <style>
        :root{
            --bg-1: #05070d;
            --bg-2: #0a1020;
            --bg-3: #111827;
            --moon-light: #e8edf7;
            --moon-mid: #cdd7e8;
            --moon-dark: #9aa7bf;
            --glow: rgba(190, 215, 255, .38);
            --ring: #9fd3ff;
            --ring-soft: rgba(159, 211, 255, .16);
            --text: #eaf2ff;
            --muted: #9fb0c9;
            --accent: #7ecbff;
            --shadow: rgba(0,0,0,.55);
        }

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body{
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at 20% 20%, #16213a 0%, transparent 18%),
                        radial-gradient(circle at 80% 30%, #101a33 0%, transparent 20%),
                        radial-gradient(circle at 50% 80%, #0b1225 0%, transparent 25%),
                        linear-gradient(160deg, var(--bg-1) 0%, var(--bg-2) 45%, var(--bg-3) 100%);
            color: var(--text);
        }

        body{
            position: relative;
        }

        /* Fondo estrellado */
        .stars,
        .stars::before,
        .stars::after{
            position: absolute;
            inset: 0;
            content: "";
            display: block;
            pointer-events: none;
        }

        .stars{
            background-image:
                radial-gradient(2px 2px at 10% 20%, rgba(255,255,255,.9) 40%, transparent 45%),
                radial-gradient(1.5px 1.5px at 25% 70%, rgba(255,255,255,.7) 40%, transparent 45%),
                radial-gradient(2px 2px at 80% 15%, rgba(255,255,255,.8) 40%, transparent 45%),
                radial-gradient(1.8px 1.8px at 70% 65%, rgba(255,255,255,.6) 40%, transparent 45%),
                radial-gradient(1.4px 1.4px at 40% 40%, rgba(255,255,255,.8) 40%, transparent 45%),
                radial-gradient(1.6px 1.6px at 60% 85%, rgba(255,255,255,.7) 40%, transparent 45%);
            animation: twinkle 4s ease-in-out infinite alternate;
            opacity: .85;
        }

        .stars::before{
            background-image:
                radial-gradient(1px 1px at 15% 85%, rgba(255,255,255,.65) 40%, transparent 45%),
                radial-gradient(2px 2px at 55% 25%, rgba(255,255,255,.55) 40%, transparent 45%),
                radial-gradient(1.2px 1.2px at 90% 50%, rgba(255,255,255,.75) 40%, transparent 45%),
                radial-gradient(1.8px 1.8px at 35% 15%, rgba(255,255,255,.5) 40%, transparent 45%);
            animation: twinkle 6s ease-in-out infinite alternate-reverse;
            opacity: .65;
        }

        .stars::after{
            background-image:
                radial-gradient(1.5px 1.5px at 30% 55%, rgba(255,255,255,.45) 40%, transparent 45%),
                radial-gradient(1.2px 1.2px at 75% 75%, rgba(255,255,255,.6) 40%, transparent 45%),
                radial-gradient(2px 2px at 50% 10%, rgba(255,255,255,.45) 40%, transparent 45%);
            animation: twinkle 8s ease-in-out infinite alternate;
            opacity: .45;
        }

        .loader-screen{
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 24px;
            z-index: 2;
            transition: opacity .8s ease, transform .8s ease, filter .8s ease;
        }

        .loader-screen.fade-out{
            opacity: 0;
            transform: scale(1.02);
            filter: blur(6px);
        }

        .scene{
            position: relative;
            width: min(72vw, 420px);
            height: min(72vw, 420px);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        /* Halo exterior */
        .moon-halo{
            position: absolute;
            width: 82%;
            height: 82%;
            border-radius: 50%;
            background:
                radial-gradient(circle,
                    rgba(195, 225, 255, .16) 0%,
                    rgba(155, 205, 255, .10) 35%,
                    rgba(120, 180, 255, .06) 55%,
                    rgba(120, 180, 255, 0) 75%);
            filter: blur(12px);
            animation: haloPulse 3.8s ease-in-out infinite;
            z-index: 1;
        }

        /* Anillo orbital */
        .orbit-ring{
            position: absolute;
            width: 94%;
            height: 94%;
            border-radius: 50%;
            z-index: 4;
        }

        .orbit-ring::before{
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,.06);
            box-shadow: 0 0 0 1px rgba(255,255,255,.03) inset;
        }

        .orbit-ring::after{
            content: "";
            position: absolute;
            inset: -2px;
            border-radius: 50%;
            background:
                conic-gradient(
                    from 0deg,
                    transparent 0deg 25deg,
                    rgba(126, 203, 255, .25) 40deg,
                    rgba(159, 211, 255, .95) 80deg,
                    rgba(220, 244, 255, 1) 110deg,
                    rgba(159, 211, 255, .55) 145deg,
                    transparent 180deg 360deg
                );
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 8px), #000 calc(100% - 7px));
            mask: radial-gradient(farthest-side, transparent calc(100% - 8px), #000 calc(100% - 7px));
            animation: rotateRing 2.2s linear infinite;
            filter: drop-shadow(0 0 8px rgba(159, 211, 255, .35))
                    drop-shadow(0 0 18px rgba(159, 211, 255, .18));
        }

        /* Luna */
        .moon-wrap{
            position: relative;
            width: 58%;
            height: 58%;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: moonFloat 4s ease-in-out infinite;
        }

        .moon{
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            overflow: hidden;
            background:
                radial-gradient(circle at 30% 28%, #f7fbff 0%, var(--moon-light) 18%, var(--moon-mid) 52%, var(--moon-dark) 78%, #7d8ca6 100%);
            box-shadow:
                inset -18px -18px 35px rgba(70, 85, 110, .45),
                inset 12px 12px 20px rgba(255,255,255,.22),
                0 0 30px rgba(220, 235, 255, .22),
                0 0 60px rgba(180, 210, 255, .10),
                0 18px 40px var(--shadow);
        }

        /* Sombra de fase lunar */
        .moon::before{
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background:
                radial-gradient(circle at 72% 50%,
                    rgba(10,16,30,0) 0%,
                    rgba(10,16,30,.10) 28%,
                    rgba(10,16,30,.25) 52%,
                    rgba(10,16,30,.55) 72%,
                    rgba(10,16,30,.82) 100%);
            mix-blend-mode: multiply;
        }

        /* Textura / cráteres */
        .moon::after{
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background:
                radial-gradient(circle at 26% 32%, rgba(120,135,160,.28) 0 6%, transparent 7%),
                radial-gradient(circle at 40% 22%, rgba(115,130,155,.20) 0 4%, transparent 5%),
                radial-gradient(circle at 58% 36%, rgba(105,120,150,.22) 0 7%, transparent 8%),
                radial-gradient(circle at 68% 58%, rgba(100,115,145,.18) 0 5%, transparent 6%),
                radial-gradient(circle at 38% 62%, rgba(110,125,150,.24) 0 8%, transparent 9%),
                radial-gradient(circle at 54% 74%, rgba(125,140,165,.18) 0 4%, transparent 5%),
                radial-gradient(circle at 24% 72%, rgba(105,120,145,.18) 0 5%, transparent 6%),
                radial-gradient(circle at 76% 26%, rgba(135,150,175,.12) 0 3%, transparent 4%);
            opacity: .9;
            filter: blur(.15px);
        }

        /* Logo al centro */
        .logo-core{
            position: absolute;
            inset: 50%;
            transform: translate(-50%, -50%);
            width: 42%;
            height: 42%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(10,18,35,.85) 0%, rgba(5,10,20,.92) 70%, rgba(2,6,12,.98) 100%);
            border: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 6;
            box-shadow:
                inset 0 0 18px rgba(255,255,255,.04),
                0 0 18px rgba(0,0,0,.35);
            backdrop-filter: blur(4px);
        }

        .logo-core img{
            width: 70%;
            height: 70%;
            object-fit: contain;
            filter: drop-shadow(0 0 8px rgba(255,255,255,.18));
            animation: logoPulse 2.4s ease-in-out infinite;
        }

        .logo-fallback{
            font-weight: 800;
            font-size: clamp(18px, 3vw, 28px);
            letter-spacing: 1px;
            color: #dce9ff;
            text-shadow: 0 0 12px rgba(126, 203, 255, .18);
        }

        /* Partícula orbital */
        .orbiter{
            position: absolute;
            width: 94%;
            height: 94%;
            border-radius: 50%;
            z-index: 5;
            animation: rotateRing 2.2s linear infinite;
        }

        .orbiter::before{
            content: "";
            position: absolute;
            top: 1px;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: radial-gradient(circle, #ffffff 0%, #d7f0ff 35%, #7ecbff 100%);
            box-shadow:
                0 0 10px rgba(255,255,255,.85),
                0 0 20px rgba(126,203,255,.55),
                0 0 35px rgba(126,203,255,.25);
        }

        /* Texto */
        .brand{
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text);
            text-shadow: 0 0 16px rgba(126,203,255,.12);
            margin-bottom: 8px;
        }

        .subtitle{
            font-size: clamp(13px, 1.6vw, 16px);
            color: var(--muted);
            margin-bottom: 18px;
            text-align: center;
            max-width: 520px;
        }

        /* Barra inferior */
        .progress-wrap{
            width: min(520px, 88vw);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .progress-meta{
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: var(--muted);
            letter-spacing: .3px;
        }

        .progress-bar{
            position: relative;
            width: 100%;
            height: 10px;
            border-radius: 999px;
            background: rgba(255,255,255,.06);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.04);
            box-shadow: inset 0 0 12px rgba(0,0,0,.28);
        }

        .progress-fill{
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0%;
            border-radius: inherit;
            background:
                linear-gradient(90deg,
                    rgba(126,203,255,.55) 0%,
                    rgba(170,225,255,.85) 40%,
                    rgba(240,250,255,1) 50%,
                    rgba(170,225,255,.85) 60%,
                    rgba(126,203,255,.55) 100%);
            box-shadow:
                0 0 12px rgba(126,203,255,.35),
                0 0 24px rgba(126,203,255,.18);
            transition: width .12s linear;
        }

        .progress-fill::after{
            content: "";
            position: absolute;
            right: -18px;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,.95) 0%, rgba(190,235,255,.75) 40%, rgba(126,203,255,.15) 75%, transparent 100%);
            filter: blur(1px);
        }

        .status{
            margin-top: 14px;
            font-size: 12px;
            color: #b8c9e3;
            text-align: center;
            min-height: 16px;
            letter-spacing: .4px;
        }

        /* Responsive */
        @media (max-width: 640px){
            .scene{
                width: min(82vw, 340px);
                height: min(82vw, 340px);
            }

            .progress-bar{
                height: 9px;
            }

            .subtitle{
                padding: 0 8px;
            }
        }

        /* Animaciones */
        @keyframes rotateRing{
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        @keyframes haloPulse{
            0%, 100%{
                transform: scale(1);
                opacity: .8;
            }
            50%{
                transform: scale(1.05);
                opacity: 1;
            }
        }

        @keyframes moonFloat{
            0%, 100%{
                transform: translateY(0px);
            }
            50%{
                transform: translateY(-8px);
            }
        }

        @keyframes logoPulse{
            0%, 100%{
                transform: scale(1);
                opacity: .95;
            }
            50%{
                transform: scale(1.05);
                opacity: 1;
            }
        }

        @keyframes twinkle{
            0%{
                opacity: .45;
            }
            100%{
                opacity: .95;
            }
        }
    </style>
</head>
<body>

    <div class="stars"></div>

    <main class="loader-screen" id="loaderScreen">
        <section class="scene" aria-label="Pantalla de carga lunar">
            <div class="moon-halo"></div>
            <div class="orbit-ring"></div>
            <div class="orbiter"></div>

            <div class="moon-wrap">
                <div class="moon"></div>

                <div class="logo-core">
                    <!-- CAMBIA ESTA RUTA POR TU LOGO REAL -->
                    <img
                        src="assets/img/logo.png"
                        alt="Logo OCENSA"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                    >
                    <div class="logo-fallback" style="display:none;">OC</div>
                </div>
            </div>
        </section>

        <div class="brand">OCENSA</div>
        <div class="subtitle">Inicializando sistema de gestión de activos...</div>

        <div class="progress-wrap">
            <div class="progress-meta">
                <span id="loadingText">Preparando entorno...</span>
                <span id="percentText">0%</span>
            </div>

            <div class="progress-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                <div class="progress-fill" id="progressFill"></div>
            </div>

            <div class="status" id="statusText">Cargando módulos principales...</div>
        </div> 
    </main>

    <script>
        (() => {
            "use strict";

            // Ruta dashboard
            const REDIRECT_URL = "login.php";

            const loaderScreen = document.getElementById("loaderScreen");
            const progressFill = document.getElementById("progressFill");
            const percentText = document.getElementById("percentText");
            const loadingText = document.getElementById("loadingText");
            const statusText = document.getElementById("statusText");
            const progressBar = document.querySelector(".progress-bar");

            const steps = [
                { at: 10, title: "Preparando entorno...", status: "Validando recursos iniciales..." },
                { at: 25, title: "Cargando interfaz...", status: "Aplicando estilos y componentes..." },
                { at: 45, title: "Sincronizando módulos...", status: "Conectando vistas del sistema..." },
                { at: 65, title: "Verificando seguridad...", status: "Inicializando controles de acceso..." },
                { at: 82, title: "Finalizando carga...", status: "Preparando redirección al dashboard..." },
                { at: 100, title: "Completado", status: "Redirigiendo..." }
            ];

            let progress = 0;
            const totalDuration = 3800; // ms
            const intervalTime = 35;
            const increment = 100 / (totalDuration / intervalTime);

            function updateStep(value) {
                let current = steps[0];

                for (const step of steps) {
                    if (value >= step.at) {
                        current = step;
                    }
                }

                loadingText.textContent = current.title;
                statusText.textContent = current.status;
            }

            function setProgress(value) {
                const safeValue = Math.max(0, Math.min(100, Math.round(value)));
                progressFill.style.width = safeValue + "%";
                percentText.textContent = safeValue + "%";
                progressBar.setAttribute("aria-valuenow", safeValue);
                updateStep(safeValue);
            }

            function finishAndRedirect() {
                loaderScreen.classList.add("fade-out");

                setTimeout(() => {
                    window.location.href = REDIRECT_URL;
                }, 850);
            }

            // Inicio suave
            setTimeout(() => {
                const timer = setInterval(() => {
                    progress += increment + (Math.random() * 1.5);

                    if (progress >= 100) {
                        progress = 100;
                        setProgress(progress);
                        clearInterval(timer);

                        setTimeout(() => {
                            finishAndRedirect();
                        }, 500);
                        return;
                    }

                    setProgress(progress);
                }, intervalTime);
            }, 250);

            // Seguridad extra por si algo falla
            setTimeout(() => {
                if (progress < 100) {
                    setProgress(100);
                    finishAndRedirect();
                }
            }, 6500);
        })();
    </script>

</body>
</html>