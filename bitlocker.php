<?php
require_once "config.php";
include "assets/header_A.php";

$activo = null;
$mensaje = "";


/* =========================================
   OBTENER SERIAL DESDE INVENTARIO
========================================= */
if (isset($_GET['serial']) && !empty($_GET['serial'])) {
    $serial = $conn->real_escape_string($_GET['serial']);

    $sql = "SELECT * FROM activos 
            WHERE serial = '$serial' 
            AND eliminado = 0 
            LIMIT 1";

    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $activo = $resultado->fetch_assoc();
        $activo_id = $activo['id'];
    } else {
        $mensaje = "❌ No se encontró el activo.";
    }
} else {
    // 🚨 BLOQUEA acceso directo sin serial
    header("Location: Inventario.php");
    exit;
}
?>


<link rel="stylesheet" href="css/bitlocker.css">

<div class="contenido">
    <div class="card">

        <h2>Gestión PDF BitLocker</h2>

        <?php if ($mensaje != ""): ?>
            <div class="alerta error"><?= $mensaje ?></div>
        <?php endif; ?>

        <?php if ($activo): ?>
            <hr>

            <h3>Información del Equipo</h3>

            <table style="width:100%; border-collapse: collapse;">
                <tr>
                    <td><strong>Serial:</strong></td>
                    <td><?= htmlspecialchars($activo['serial']) ?></td>
                </tr>
                <tr>
                    <td><strong>Marca:</strong></td>
                    <td><?= htmlspecialchars($activo['marca']) ?></td>
                </tr>
                <tr>
                    <td><strong>Modelo:</strong></td>
                    <td><?= htmlspecialchars($activo['modelo']) ?></td>
                </tr>
                <tr>
                    <td><strong>Estado:</strong></td>
                    <td><?= htmlspecialchars($activo['estado']) ?></td>
                </tr>
            </table>

            <hr>

            <h3>Documentos BitLocker</h3>

            <?php
            $activo_id = $activo['id'];

            $result = $conn->query("
                SELECT * 
                FROM pdf_bitlocker 
                WHERE activo_id = $activo_id 
                ORDER BY fecha_subida DESC
            ");
            ?>

 <?php if (!$result || $result->num_rows == 0): ?>

    <div class="alerta error">
        ⚠ Este equipo no tiene PDF cargado
    </div>

<?php else: ?>

    <ul class="pdf-list">

        <?php while ($row = $result->fetch_assoc()): ?>

            <li>
                <a href="uploads/bitlocker/<?= htmlspecialchars($row['nombre_archivo']) ?>" target="_blank">
                    <?= htmlspecialchars($row['nombre_archivo']) ?>
                </a>

                <a href="php/eliminar_pdf.php?id=<?= $row['id'] ?>&serial=<?= htmlspecialchars($_GET['serial'] ?? '') ?>"
                   onclick="return confirm('¿Eliminar este PDF?');"
                   class="delete">
                   Eliminar
                </a>
            </li>

        <?php endwhile; ?>

    </ul>

    <a href="php/eliminar_todos_pdf.php?activo_id=<?= $activo_id ?>&serial=<?= htmlspecialchars($_GET['serial'] ?? '') ?>"
       onclick="return confirm('¿Eliminar TODOS los PDFs?');"
       class="btn-delete-masivo">
       🗑 Eliminar Todos
    </a>
            <hr>
<?php endif; ?>

            <hr>

            <h4>
                <?= ($result && $result->num_rows > 0) 
                    ? "Subir / Reemplazar Documento" 
                    : "Subir Documento"; ?>
            </h4>

            <form method="POST" action="php/procesar_bitlocker.php?serial=<?= htmlspecialchars($_GET['serial'] ?? '') ?>" enctype="multipart/form-data">

                <input type="hidden" name="activo_id" value="<?= $activo['id'] ?>">

                <input type="file" name="pdf[]" accept="application/pdf" required multiple>

                <button type="submit" class="btn">Guardar PDF</button>

            </form>

        <?php endif; ?>

    </div>
</div>

<?php include "assets/footer.php"; ?>
