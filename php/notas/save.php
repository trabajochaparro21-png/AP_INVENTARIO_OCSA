<?php
require_once "../auth_check.php";
requireRole(['ROOT','ADMIN','BASICO']);
require_once "../conexionbd.php";

$usuario_id = $_SESSION['id'];

$data = json_decode(file_get_contents("php://input"), true);

$id        = $data['id'] ?? null;
$titulo    = $data['titulo'] ?? '';
$contenido = $data['contenido'] ?? '';
$color     = $data['color'] ?? 'default';

if ($id) {
    // ✅ ACTUALIZAR (solo del usuario logueado)
    $sql = $conexion->prepare("
        UPDATE notas 
        SET titulo = ?, contenido = ?, color = ?, fecha_actualizacion = NOW()
        WHERE id = ? AND usuario_id = ?
    ");
    $sql->execute([$titulo, $contenido, $color, $id, $usuario_id]);
} else {
    // ✅ CREAR (asignada automáticamente al usuario)
    $sql = $conexion->prepare("
        INSERT INTO notas (usuario_id, titulo, contenido, color, fecha_actualizacion)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $sql->execute([$usuario_id, $titulo, $contenido, $color]);
}

echo json_encode(["ok" => true]);
