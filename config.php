<?php
/* ======================================================
   CONFIGURACIÓN GENERAL
   ====================================================== */

date_default_timezone_set('America/Bogota'); // Cambiar si es necesario

// Modo de entorno: true = desarrollo / false = producción
$modo_desarrollo = true;

/* ======================================================
   DATOS DE CONEXIÓN
   ====================================================== */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestion_activos');

/* ======================================================
   CONEXIÓN A BASE DE DATOS
   ====================================================== */

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexión
if ($conn->connect_error) {
    
    if ($modo_desarrollo) {
        die("❌ Error de conexión: " . $conn->connect_error);
    } else {
        die("❌ Error interno del sistema. Contacte al administrador.");
    }
}

// Configurar charset
$conn->set_charset("utf8mb4");

/* ======================================================
   CONFIGURACIONES ADICIONALES
   ====================================================== */

// Manejo de errores MySQLi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Función para limpiar datos
function limpiar($dato) {
    global $conn;
    return htmlspecialchars(strip_tags($conn->real_escape_string($dato)));
}

/* ======================================================
   FIN CONFIG
   ====================================================== */
?>
