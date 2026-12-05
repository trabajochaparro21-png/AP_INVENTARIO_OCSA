<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require "php/conexionbd.php"; 

$usuario_id = (int) $_SESSION['id'];

// =============================
// CONSULTAR SOLO EL USUARIO LOGUEADO
// =============================
$sql = "SELECT id, username, cedula, nombre_completo, rol, estado, fecha_creacion, fecha_actualizacion
        FROM usuarios
        WHERE id = :id
        LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->execute([':id' => $usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Token CSRF simple
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION['csrf_token'];

// Mensajes flash
$success = $_SESSION['success'] ?? null;
$error   = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil | Gestión de Activos</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS del módulo -->
    <link rel="stylesheet" href="css/perfil.css">
</head>
<body>
<?php include("assets/header_A.php"); ?>
<div class="perfil-page">

    <!-- ENCABEZADO -->
    <div class="perfil-header">
        <div class="perfil-header-left">
            <div class="avatar-circle">
                <?php
                $iniciales = '';
                if (!empty($usuario['nombre_completo'])) {
                    $partes = explode(' ', trim($usuario['nombre_completo']));
                    $iniciales .= strtoupper(substr($partes[0], 0, 1));
                    if (count($partes) > 1) {
                        $iniciales .= strtoupper(substr(end($partes), 0, 1));
                    }
                } else {
                    $iniciales = strtoupper(substr($usuario['username'], 0, 2));
                }
                echo htmlspecialchars($iniciales);
                ?>
            </div>

            <div>
                <h1>Mi Perfil</h1>
                <p>Administra tu información personal y credenciales de acceso</p>
            </div>
        </div>


    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span><?= htmlspecialchars($success) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <div class="perfil-grid">

        <!-- COLUMNA IZQUIERDA -->
        <div class="card profile-summary">
            <div class="card-header">
                <h2><i class="fa-solid fa-id-badge"></i> Información de cuenta</h2>
            </div>

            <div class="card-body">
                <div class="summary-avatar">
                    <div class="avatar-circle large">
                        <?= htmlspecialchars($iniciales) ?>
                    </div>
                </div>

                <div class="summary-name">
                    <?= htmlspecialchars($usuario['nombre_completo'] ?: 'Sin nombre registrado') ?>
                </div>

                <div class="summary-username">
                    @<?= htmlspecialchars($usuario['username']) ?>
                </div>

                <div class="summary-badges">
                    <span class="badge badge-role"><?= htmlspecialchars($usuario['rol']) ?></span>
                    <span class="badge <?= (int)$usuario['estado'] === 1 ? 'badge-active' : 'badge-inactive' ?>">
                        <?= (int)$usuario['estado'] === 1 ? 'Activo' : 'Inactivo' ?>
                    </span>
                </div>

                <div class="summary-info">
                    <div class="info-item">
                        <span class="label">Cédula</span>
                        <span class="value"><?= htmlspecialchars($usuario['cedula'] ?: 'No registrada') ?></span>
                    </div>

                    <div class="info-item">
                        <span class="label">Usuario</span>
                        <span class="value"><?= htmlspecialchars($usuario['username']) ?></span>
                    </div>

                    <div class="info-item">
                        <span class="label">Creado</span>
                        <span class="value"><?= htmlspecialchars(date("d/m/Y H:i", strtotime($usuario['fecha_creacion']))) ?></span>
                    </div>

                    <div class="info-item">
                        <span class="label">Última actualización</span>
                        <span class="value">
                            <?= !empty($usuario['fecha_actualizacion']) ? htmlspecialchars(date("d/m/Y H:i", strtotime($usuario['fecha_actualizacion']))) : 'Sin cambios' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="right-column">

            <!-- DATOS PERSONALES -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fa-solid fa-user-pen"></i> Actualizar datos personales</h2>
                </div>

                <div class="card-body">
                    <form action="php/actualizar_perfil.php" method="POST" class="form-grid" id="formPerfil">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

                        <div class="form-group">
                            <label for="nombre_completo">Nombre completo</label>
                            <input
                                type="text"
                                id="nombre_completo"
                                name="nombre_completo"
                                maxlength="150"
                                required
                                value="<?= htmlspecialchars($usuario['nombre_completo'] ?? '') ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="cedula">Cédula</label>
                            <input
                                type="text"
                                id="cedula"
                                name="cedula"
                                maxlength="20"
                                value="<?= htmlspecialchars($usuario['cedula'] ?? '') ?>"
                                placeholder="Ej: 1234567890"
                            >
                        </div>

                        <div class="form-group full">
                            <label for="username">Nombre de usuario</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                maxlength="50"
                                required
                                value="<?= htmlspecialchars($usuario['username']) ?>"
                                placeholder="Ej: jloaiza"
                            >
                            <small>Debe ser único. Solo letras, números, puntos, guiones o guion bajo.</small>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- CAMBIO DE CONTRASEÑA -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fa-solid fa-lock"></i> Cambiar contraseña</h2>
                </div>

                <div class="card-body">
                    <form action="php/cambiar_password.php" method="POST" class="form-grid" id="formPassword">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

                        <div class="form-group full">
                            <label for="password_actual">Contraseña actual</label>
                            <div class="password-wrapper">
                                <input type="password" id="password_actual" name="password_actual" required>
                                <button type="button" class="toggle-pass" data-target="password_actual">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_nueva">Nueva contraseña</label>
                            <div class="password-wrapper">
                                <input type="password" id="password_nueva" name="password_nueva" required minlength="8">
                                <button type="button" class="toggle-pass" data-target="password_nueva">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            <small>Mínimo 8 caracteres.</small>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmar">Confirmar nueva contraseña</label>
                            <div class="password-wrapper">
                                <input type="password" id="password_confirmar" name="password_confirmar" required minlength="8">
                                <button type="button" class="toggle-pass" data-target="password_confirmar">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="password-strength full">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <span id="strengthText">Seguridad de la contraseña</span>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-warning">
                                <i class="fa-solid fa-key"></i> Actualizar contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- AVISO DE SEGURIDAD -->
            <div class="card security-note">
                <div class="card-body">
                    <div class="security-box">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <h3>Seguridad de la cuenta</h3>
                            <p>
                                Desde este módulo solo puedes actualizar tu propia información.
                                No puedes ver, editar ni eliminar otras cuentas del sistema.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include("assets/footer.php"); ?>
<script src="js/perfil.js"></script>
</body>
</html>