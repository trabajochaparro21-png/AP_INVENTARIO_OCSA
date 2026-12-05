<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/conexionbd.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../perfil.php");
    exit;
}

if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    $_SESSION['error'] = "Token de seguridad inválido. Intenta nuevamente.";
    header("Location: ../perfil.php");
    exit;
}

$usuario_id = (int) $_SESSION['id'];

$nombre_completo = trim($_POST['nombre_completo'] ?? '');
$cedula          = trim($_POST['cedula'] ?? '');
$username        = trim($_POST['username'] ?? '');

// =============================
// VALIDACIONES
// =============================
if ($nombre_completo === '') {
    $_SESSION['error'] = "El nombre completo es obligatorio.";
    header("Location: ../perfil.php");
    exit;
}

if ($username === '') {
    $_SESSION['error'] = "El nombre de usuario es obligatorio.";
    header("Location: ../perfil.php");
    exit;
}

if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
    $_SESSION['error'] = "El nombre de usuario solo puede contener letras, números, puntos, guiones y guion bajo (3 a 50 caracteres).";
    header("Location: ../perfil.php");
    exit;
}

if ($cedula !== '' && strlen($cedula) > 20) {
    $_SESSION['error'] = "La cédula no puede superar 20 caracteres.";
    header("Location: ../perfil.php");
    exit;
}

try {
    // =============================
    // VALIDAR USERNAME ÚNICO
    // =============================
    $sqlCheckUser = "SELECT id FROM usuarios WHERE username = :username AND id <> :id LIMIT 1";
    $stmtCheckUser = $conexion->prepare($sqlCheckUser);
    $stmtCheckUser->execute([
        ':username' => $username,
        ':id'       => $usuario_id
    ]);

    if ($stmtCheckUser->fetch()) {
        $_SESSION['error'] = "El nombre de usuario ya está en uso por otra cuenta.";
        header("Location: ../perfil.php");
        exit;
    }

    // =============================
    // VALIDAR CÉDULA ÚNICA (si no es null/vacía)
    // =============================
    if ($cedula !== '') {
        $sqlCheckCedula = "SELECT id FROM usuarios WHERE cedula = :cedula AND id <> :id LIMIT 1";
        $stmtCheckCedula = $conexion->prepare($sqlCheckCedula);
        $stmtCheckCedula->execute([
            ':cedula' => $cedula,
            ':id'     => $usuario_id
        ]);

        if ($stmtCheckCedula->fetch()) {
            $_SESSION['error'] = "La cédula ya está registrada en otra cuenta.";
            header("Location: ../perfil.php");
            exit;
        }
    }

    // =============================
    // ACTUALIZAR SOLO SU PROPIO USUARIO
    // =============================
    $sqlUpdate = "UPDATE usuarios
                  SET nombre_completo = :nombre_completo,
                      cedula = :cedula,
                      username = :username
                  WHERE id = :id
                  LIMIT 1";

    $stmtUpdate = $conexion->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':nombre_completo' => $nombre_completo,
        ':cedula'          => ($cedula === '' ? null : $cedula),
        ':username'        => $username,
        ':id'              => $usuario_id
    ]);

    // Actualizar nombre en sesión si tu sistema lo usa
    $_SESSION['nombre'] = $nombre_completo;
    $_SESSION['username'] = $username;

    $_SESSION['success'] = "Tu perfil fue actualizado correctamente.";
    header("Location: ../perfil.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Error al actualizar el perfil: " . $e->getMessage();
    header("Location: ../perfil.php");
    exit;
}