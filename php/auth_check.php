<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| VALIDACIÓN DE SESIÓN
|--------------------------------------------------------------------------
*/

if (
    empty($_SESSION['usuario']) ||
    empty($_SESSION['rol'])
) {
    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| FUNCIÓN: Exigir Roles Específicos
|--------------------------------------------------------------------------
*/
function requireRole(array $rolesPermitidos): void
{
    if (!in_array($_SESSION['rol'], $rolesPermitidos, true)) {

        // Si es petición AJAX
        if (
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode([
                "success" => false,
                "error"   => "Acceso no autorizado"
            ]);
        } else {
            // Mostrar página de acceso denegado
            header("Location: no_autorizado.php");
        }

        exit;
    }
}