<?php
$conn = new mysqli("localhost","root","","gestion_activos");

$valor = strtoupper($_GET['valor']);

/* =====================================================
   1️⃣ BUSCAR SI ES SERIAL
===================================================== */

$stmt = $conn->prepare("
SELECT a.*, r.cedula, r.nombre_completo
FROM activos a
LEFT JOIN responsables r ON a.responsable_id = r.id
WHERE a.serial = ?
");
$stmt->bind_param("s",$valor);
$stmt->execute();
$resActivo = $stmt->get_result();

if($resActivo->num_rows > 0){

    $activo = $resActivo->fetch_assoc();

    echo "<h3>DATOS DEL EQUIPO</h3>";
    echo "<table>";
    echo "<tr>
            <th>SERIAL</th>
            <th>PLACA</th>
            <th>CATEGORIA</th>
            <th>MARCA</th>
            <th>MODELO</th>
            <th>ESTADO</th>
          </tr>";
    echo "<tr>
            <td>{$activo['serial']}</td>
            <td>{$activo['placa']}</td>
            <td>{$activo['categoria']}</td>
            <td>{$activo['marca']}</td>
            <td>{$activo['modelo']}</td>
            <td><span class='badge activo'>{$activo['estado']}</span></td>
          </tr>";
    echo "</table>";

    echo "<h3>RESPONSABLE ACTUAL</h3>";
    if($activo['cedula']){
        echo "<p><strong>CÉDULA:</strong> {$activo['cedula']} <br>
              <strong>NOMBRE:</strong> {$activo['nombre_completo']}</p>";
    } else {
        echo "<p>EQUIPO SIN ASIGNAR</p>";
    }

    // HISTORIAL
    echo "<h3>HISTORIAL DE ASIGNACIONES</h3>";

    $stmt2 = $conn->prepare("
    SELECT h.*, r.cedula, r.nombre_completo
    FROM historial_asignaciones h
    JOIN responsables r ON h.responsable_id = r.id
    WHERE h.activo_id = ?
    ORDER BY h.fecha_asignacion DESC
    ");
    $stmt2->bind_param("i",$activo['id']);
    $stmt2->execute();
    $hist = $stmt2->get_result();

    echo "<table>";
    echo "<tr>
            <th>CÉDULA</th>
            <th>NOMBRE</th>
            <th>FECHA ASIGNACIÓN</th>
            <th>FECHA DESASIGNACIÓN</th>
          </tr>";

    while($row = $hist->fetch_assoc()){
        echo "<tr>
                <td>{$row['cedula']}</td>
                <td>{$row['nombre_completo']}</td>
                <td>{$row['fecha_asignacion']}</td>
                <td>{$row['fecha_desasignacion']}</td>
              </tr>";
    }

    echo "</table>";
    exit;
}

/* =====================================================
   2️⃣ BUSCAR SI ES CÉDULA
===================================================== */

$stmt = $conn->prepare("
SELECT * FROM responsables WHERE cedula = ?
");
$stmt->bind_param("s",$valor);
$stmt->execute();
$resResponsable = $stmt->get_result();

if($resResponsable->num_rows > 0){

    $responsable = $resResponsable->fetch_assoc();

    echo "<h3>DATOS DEL RESPONSABLE</h3>";
    echo "<p><strong>CÉDULA:</strong> {$responsable['cedula']}<br>
          <strong>NOMBRE:</strong> {$responsable['nombre_completo']}</p>";

    echo "<h3>EQUIPOS ASIGNADOS (HISTÓRICO)</h3>";

    $stmt2 = $conn->prepare("
    SELECT a.serial, a.placa, a.categoria, a.marca, a.modelo, a.estado,
           h.fecha_asignacion, h.fecha_desasignacion
    FROM historial_asignaciones h
    JOIN activos a ON h.activo_id = a.id
    WHERE h.responsable_id = ?
    ORDER BY h.fecha_asignacion DESC
    ");
    $stmt2->bind_param("i",$responsable['id']);
    $stmt2->execute();
    $equipos = $stmt2->get_result();

    echo "<table>";
    echo "<tr>
            <th>SERIAL</th>
            <th>PLACA</th>
            <th>CATEGORIA</th>
            <th>MARCA</th>
            <th>MODELO</th>
            <th>ESTADO</th>
            <th>F. ASIGNACIÓN</th>
            <th>F. DESASIGNACIÓN</th>
          </tr>";

    while($row = $equipos->fetch_assoc()){
        echo "<tr>
                <td>{$row['serial']}</td>
                <td>{$row['placa']}</td>
                <td>{$row['categoria']}</td>
                <td>{$row['marca']}</td>
                <td>{$row['modelo']}</td>
                <td>{$row['estado']}</td>
                <td>{$row['fecha_asignacion']}</td>
                <td>{$row['fecha_desasignacion']}</td>
              </tr>";
    }

    echo "</table>";
    exit;
}

echo "<p style='color:red'>No se encontraron resultados</p>";
?>
