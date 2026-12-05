<?php
// ======================================
// CONFIGURACION BASE DE DATOS
// ======================================
$host = "localhost";
$dbname = "gestion_activos";
$user = "root";
$pass = "";

// ======================================
// CONEXION PDO (RECOMENDADO)
// ======================================
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // errores controlados
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // arrays asociativos
            PDO::ATTR_EMULATE_PREPARES => false // seguridad
        ]
    );

} catch (PDOException $e) {
    die("❌ Error conexión PDO: " . $e->getMessage());
}


// ======================================
// CONEXION MYSQLI (para tus scripts actuales)
// ======================================
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("❌ Error conexión MySQLi: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


// ======================================
// FUNCION UTIL (OPCIONAL)
// ======================================

function validarConexion($pdo) {
    try {
        $pdo->query("SELECT 1");
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>