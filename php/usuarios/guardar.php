<?php
require_once "../auth_check.php";
requireRole(['ROOT']);
require_once "../conexionbd.php";

header('Content-Type: application/json; charset=utf-8');

try {
    $id              = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $username        = trim($_POST['username'] ?? '');
    $cedula          = trim($_POST['cedula'] ?? '');
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $password        = $_POST['password'] ?? '';
    $rol             = trim($_POST['rol'] ?? '');
    $estado          = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;

    if ($username === '' || $nombre_completo === '' || $rol === '') {
        throw new Exception("Completa los campos obligatorios.");
    }

    if (!in_array($rol, ['ROOT', 'ADMIN', 'BASICO'], true)) {
        throw new Exception("Rol inválido.");
    }

    if (!in_array($estado, [0, 1], true)) {
        $estado = 1;
    }

    // Validar username único
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE username = ? AND id <> ?");
    $stmt->execute([$username, $id]);
    if ($stmt->fetch()) {
        throw new Exception("El nombre de usuario ya existe.");
    }

    // Validar cédula única si viene
    if ($cedula !== '') {
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE cedula = ? AND id <> ?");
        $stmt->execute([$cedula, $id]);
        if ($stmt->fetch()) {
            throw new Exception("La cédula ya está registrada.");
        }
    }

    if ($id > 0) {
        // EDITAR
        if ($password !== '') {
            if (strlen($password) < 6) {
                throw new Exception("La contraseña debe tener mínimo 6 caracteres.");
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conexion->prepare("
                UPDATE usuarios
                SET username = ?, cedula = ?, nombre_completo = ?, password = ?, rol = ?, estado = ?
                WHERE id = ?
            ");
            $stmt->execute([$username, $cedula ?: null, $nombre_completo, $passwordHash, $rol, $estado, $id]);
        } else {
            $stmt = $conexion->prepare("
                UPDATE usuarios
                SET username = ?, cedula = ?, nombre_completo = ?, rol = ?, estado = ?
                WHERE id = ?
            ");
            $stmt->execute([$username, $cedula ?: null, $nombre_completo, $rol, $estado, $id]);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Usuario actualizado correctamente.'
        ]);
    } else {
        // CREAR
        if ($password === '') {
            throw new Exception("La contraseña es obligatoria al crear.");
        }

        if (strlen($password) < 6) {
            throw new Exception("La contraseña debe tener mínimo 6 caracteres.");
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conexion->prepare("
            INSERT INTO usuarios (username, cedula, password, nombre_completo, rol, estado)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $username,
            $cedula ?: null,
            $passwordHash,
            $nombre_completo,
            $rol,
            $estado
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Usuario creado correctamente.'
        ]);
    }
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}