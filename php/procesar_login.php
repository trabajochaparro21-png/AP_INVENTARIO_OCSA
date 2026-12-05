<?php
declare(strict_types=1);

session_start();
require_once "conexionbd.php";

/* ======================================================
   FUNCIÓN: Redirección por Rol
   ====================================================== */
function redirectByRole(string $rol): void
{
    switch ($rol) {

        case 'ROOT':
            header("Location: ../dashboard_bi/dashboard.php");
            break;

        case 'ADMIN':
            header("Location: ../dashboard_bi/dashboard.php");
            break;

        case 'BASICO':
            header("Location:../dashboard_bi/dashboard.php");
            break;

        default:
            // Si el rol no coincide con ninguno
            session_destroy();
            header("Location: ../login.php");
            break;
    }

    exit();
}

/* ======================================================
   PROCESAR LOGIN
   ====================================================== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        header("Location: ../login.php?error=2");
        exit();
    }

    $sql = "SELECT * FROM usuarios 
            WHERE username = :username 
            AND estado = 1 
            LIMIT 1";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario['password'])) {

        // 🔐 Protección contra Session Fixation
        session_regenerate_id(true);

        // 🔐 Crear sesión
        $_SESSION['usuario'] = $usuario['username'];
        $_SESSION['rol'] = $usuario['rol'];
        $_SESSION['nombre'] = $usuario['nombre_completo'];
        $_SESSION['id'] = $usuario['id'];

        // 🚀 Redirigir según rol
        redirectByRole($usuario['rol']);

    } else {

        header("Location: ../login.php?error=1");
        exit();
    }
}