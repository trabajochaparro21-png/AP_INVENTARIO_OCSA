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

$password_actual    = $_POST['password_actual'] ?? '';
$password_nueva     = $_POST['password_nueva'] ?? '';
$password_confirmar = $_POST['password_confirmar'] ?? '';

// =============================
// VALIDACIONES
// =============================
if ($password_actual === '' || $password_nueva === '' || $password_confirmar === '') {
    $_SESSION['error'] = "Todos los campos de contraseña son obligatorios.";
    header("Location: ../perfil.php");
    exit;
}

if (strlen($password_nueva) < 8) {
    $_SESSION['error'] = "La nueva contraseña debe tener al menos 8 caracteres.";
    header("Location: ../perfil.php");
    exit;
}

if ($password_nueva !== $password_confirmar) {
    $_SESSION['error'] = "La confirmación de la nueva contraseña no coincide.";
    header("Location: ../perfil.php");
    exit;
}

if ($password_actual === $password_nueva) {
    $_SESSION['error'] = "La nueva contraseña no puede ser igual a la actual.";
    header("Location: ../perfil.php");
    exit;
}

try {
    // =============================
    // OBTENER HASH ACTUAL
    // =============================
    $sql = "SELECT password FROM usuarios WHERE id = :id LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => $usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $_SESSION['error'] = "Usuario no encontrado.";
        header("Location: ../perfil.php");
        exit;
    }

    // =============================
    // VALIDAR PASSWORD ACTUAL
    // =============================
    if (!password_verify($password_actual, $usuario['password'])) {
        $_SESSION['error'] = "La contraseña actual es incorrecta.";
        header("Location: ../perfil.php");
        exit;
    }

    // =============================
    // GENERAR NUEVO HASH
    // =============================
    $nuevo_hash = password_hash($password_nueva, PASSWORD_DEFAULT);

    // =============================
    // ACTUALIZAR PASSWORD
    // =============================
    $sqlUpdate = "UPDATE usuarios
                  SET password = :password
                  WHERE id = :id
                  LIMIT 1";

    $stmtUpdate = $conexion->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':password' => $nuevo_hash,
        ':id'       => $usuario_id
    ]);

    $_SESSION['success'] = "Tu contraseña fue actualizada correctamente.";
    header("Location: ../perfil.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Error al cambiar la contraseña: " . $e->getMessage();
    header("Location: ../perfil.php");
    exit;
}