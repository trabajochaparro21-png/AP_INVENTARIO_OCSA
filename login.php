<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard_bi/dashboard.php");
    exit();
}

$logoInterno = "assets/img/logo.png";   // Logo interno del sistema
$logoExterno = "assets/logo.png";       // Logo externo OCENSA (alargado)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestión de Activos</title>
    <link rel="stylesheet" href="css/login.css">
    <script src="js/validacion.js" defer></script>
</head>
<body>

    <!-- Fondo decorativo -->
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="bg-orb orb-3"></div>

    <div class="login-page">

        <!-- LOGO EXTERNO / INSTITUCIONAL -->
        <div class="brand-header">
            <div class="brand-header-inner">
                <img 
                    src="<?php echo htmlspecialchars($logoExterno, ENT_QUOTES, 'UTF-8'); ?>" 
                    alt="OCENSA" 
                    class="brand-logo-externo"
                    onerror="this.style.display='none'"
                >
            </div>
        </div>

        <!-- TARJETA LOGIN -->
        <div class="login-card">
            
            <!-- LOGO INTERNO -->
            <div class="login-logo-wrap">
                <div class="login-logo-glow"></div>
                <div class="login-logo-circle">
                    <img 
                        src="<?php echo htmlspecialchars($logoInterno, ENT_QUOTES, 'UTF-8'); ?>" 
                        alt="Logo Sistema" 
                        class="login-logo"
                        onerror="this.style.display='none'"
                    >
                </div>
            </div>

            <!-- TITULOS -->
            <div class="login-header">
                <h1>Gestión de Activos</h1>
                <p>Acceso seguro a la plataforma de administración</p>
            </div>

            <!-- ERROR -->
            <?php if (isset($_GET['error'])): ?>
                <div class="error-box" role="alert">
                    <span class="error-icon">⚠️</span>
                    <span>Usuario o contraseña incorrectos</span>
                </div>
            <?php endif; ?>

            <!-- FORMULARIO -->
            <form action="php/procesar_login.php" method="POST" onsubmit="return validarLogin();" class="login-form" autocomplete="off">
                
                <div class="input-group">
                    <label for="username">Usuario</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text" 
                            name="username" 
                            id="username" 
                            placeholder="Ingrese su usuario"
                            autocomplete="username"
                            required
                        >
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            placeholder="Ingrese su contraseña"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <span class="btn-text">Iniciar Sesión</span>
                    <span class="btn-shine"></span>
                </button>
            </form>

            <!-- FOOTER DEL LOGIN -->
            <div class="login-footer">
                <p>Sistema corporativo de inventario y control</p>
            </div>
        </div>

    </div>

</body>
</html>