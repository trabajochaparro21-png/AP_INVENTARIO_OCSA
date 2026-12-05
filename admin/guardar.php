<?php
require_once "conexion.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "error" => "Método no permitido"]);
    exit;
}

try {

    // Validar ID
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        throw new Exception("ID inválido");
    }

    // Sanitizar y validar datos
    $username = trim($_POST['username'] ?? '');
    $nombre   = trim($_POST['nombre_completo'] ?? '');
    $rol      = trim($_POST['rol'] ?? '');
    $estado   = filter_input(INPUT_POST, 'estado', FILTER_VALIDATE_INT);
    $password = $_POST['password'] ?? '';

    if ($username === '' || $nombre === '') {
        throw new Exception("Usuario y nombre son obligatorios");
    }

    // Validar rol permitido
    $rolesPermitidos = ['ROOT', 'ADMIN', 'BASICO'];
    if (!in_array($rol, $rolesPermitidos, true)) {
        throw new Exception("Rol inválido");
    }

    // Validar estado (0 o 1)
    if (!in_array($estado, [0, 1], true)) {
        throw new Exception("Estado inválido");
    }

    // Si se envía contraseña, validarla
    if (!empty($password)) {

        if (strlen($password) < 6) {
            throw new Exception("La contraseña debe tener al menos 6 caracteres");
        }

        // HASH SEGURO RECOMENDADO
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($passwordHash === false) {
            throw new Exception("Error al encriptar la contraseña");
        }

        $sql = "UPDATE usuarios 
                SET username = :username, 
                    password = :password, 
                    nombre_completo = :nombre, 
                    rol = :rol, 
                    estado = :estado 
                WHERE id = :id";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $passwordHash,
            ':nombre'   => $nombre,
            ':rol'      => $rol,
            ':estado'   => $estado,
            ':id'       => $id
        ]);

    } else {

        $sql = "UPDATE usuarios 
                SET username = :username, 
                    nombre_completo = :nombre, 
                    rol = :rol, 
                    estado = :estado 
                WHERE id = :id";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':nombre'   => $nombre,
            ':rol'      => $rol,
            ':estado'   => $estado,
            ':id'       => $id
        ]);
    }

    if ($stmt->rowCount() === 0) {
        throw new Exception("No se realizaron cambios o usuario no existe");
    }

    echo json_encode(["success" => true]);

} catch (PDOException $e) {

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Error de base de datos"
    ]);

} catch (Exception $e) {

    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>