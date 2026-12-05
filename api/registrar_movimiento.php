<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../db.php';

try {
    $suministro_id = isset($_POST['suministro_id']) ? intval($_POST['suministro_id']) : 0;
    $tipo = trim($_POST['tipo_movimiento'] ?? '');
    $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 0;
    $observacion = trim($_POST['observacion'] ?? '');

    // 
   session_start();
    $usuario_id = $_SESSION['usuario_id'] ?? 1;

    if ($suministro_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Suministro inválido.']);
        exit;
    }

    if (!in_array($tipo, ['ENTRADA', 'SALIDA', 'AJUSTE'])) {
        echo json_encode(['success' => false, 'message' => 'Tipo de movimiento inválido.']);
        exit;
    }

    if ($cantidad < 0) {
        echo json_encode(['success' => false, 'message' => 'La cantidad no puede ser negativa.']);
        exit;
    }

    // Validar que exista el usuario
    $stmtUser = $pdo->prepare("SELECT id FROM usuarios WHERE id = ?");
    $stmtUser->execute([$usuario_id]);
    $usuarioExiste = $stmtUser->fetch(PDO::FETCH_ASSOC);

    if (!$usuarioExiste) {
        echo json_encode(['success' => false, 'message' => 'El usuario configurado para registrar movimientos no existe.']);
        exit;
    }

    // Obtener suministro
    $stmt = $pdo->prepare("SELECT cantidad FROM suministros WHERE id = ?");
    $stmt->execute([$suministro_id]);
    $suministro = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$suministro) {
        echo json_encode(['success' => false, 'message' => 'Suministro no encontrado.']);
        exit;
    }

    $cantidad_anterior = intval($suministro['cantidad']);

    if ($tipo === 'ENTRADA') {
        $cantidad_nueva = $cantidad_anterior + $cantidad;
    } elseif ($tipo === 'SALIDA') {
        $cantidad_nueva = $cantidad_anterior - $cantidad;

        if ($cantidad_nueva < 0) {
            echo json_encode(['success' => false, 'message' => 'No hay suficiente stock para realizar la salida.']);
            exit;
        }
    } else { // AJUSTE
        $cantidad_nueva = $cantidad;
    }

    $pdo->beginTransaction();

    // Actualizar suministro
    $stmt = $pdo->prepare("UPDATE suministros SET cantidad = ? WHERE id = ?");
    $stmt->execute([$cantidad_nueva, $suministro_id]);

    // Registrar movimiento
    $stmt = $pdo->prepare("
        INSERT INTO movimientos_suministros 
        (suministro_id, tipo_movimiento, cantidad, cantidad_anterior, cantidad_nueva, observacion, usuario_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $suministro_id,
        $tipo,
        $cantidad,
        $cantidad_anterior,
        $cantidad_nueva,
        $observacion,
        $usuario_id
    ]);

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Movimiento registrado correctamente.']);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al registrar movimiento.',
        'debug' => $e->getMessage() // quítalo en producción si quieres
    ]);
}
?>