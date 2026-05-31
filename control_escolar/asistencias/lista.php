<?php
require_once '../includes/header.php';
require_once '../config/conexion.php';

$exito   = false;
$errores = [];

$alumnos  = $conexion->query("SELECT id_alumno, nombre, apellidos FROM alumnos WHERE estatus='Activo' ORDER BY apellidos, nombre");
$materias = $conexion->query("SELECT id_materia, nombre FROM materias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno  = intval($_POST['id_alumno']  ?? 0);
    $id_materia = intval($_POST['id_materia'] ?? 0);
    $fecha      = trim($_POST['fecha'] ?? '');
    $estado     = $_POST['estado'] ?? 'Presente';

    if ($id_alumno === 0)  $errores[] = 'Selecciona un alumno.';
    if ($id_materia === 0) $errores[] = 'Selecciona una materia.';
    if ($fecha === '')     $errores[] = 'La fecha es obligatoria.';

    if (empty($errores)) {
        $stmt = $conexion->prepare(
            "INSERT INTO asistencias (id_alumno, id_materia, fecha, estado)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE estado=VALUES(estado)"
        );
        $stmt->bind_param('iiss', $id_alumno, $id_materia, $fecha, $estado);
        if ($stmt->execute()) {
            $exito = true;
        } else {
            $errores[] = 'Error: ' . $conexion->error;
        }
    }
}

// Ultimas asistencias
$ultimas = $conexion->query(
    "SELECT a.nombre, a.apellidos, m.nombre AS materia,
            s.fecha, s.estado
     FROM asistencias s
     JOIN alumnos a  ON s.id_alumno  = a.id_alumno
     JOIN materias m ON s.id_materia = m.id_materia
     ORDER BY s.fecha DESC, s.id_asistencia DESC
     LIMIT 15"
);
?>

<h2 style="margin-bottom:20px; color:#1a237e;">Asistencias</h2>

<?php if ($exito): ?>
  <div class="alerta alerta-ok">Asistencia registrada correctamente.</div>
<?php endif; ?>
<?php if (!empty($errores)): ?>
  <div class="alerta alerta-error">
    <?php foreach ($errores as $e): echo '<div>'.htmlspecialchars($e).'</div>'; endforeach; ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-titulo">Registrar asistencia</div>
  <form method="POST" action="">
    <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:0 20px;">

      <div class="form-grupo">
        <label>Alumno *</label>
        <select name="id_alumno" required>
          <option value="0">-- Selecciona --</option>
          <?php $alumnos->data_seek(0); while ($a = $alumnos->fetch_assoc()): ?>
            <option value="<?= $a['id_alumno'] ?>"
              <?= ($_POST['id_alumno'] ?? 0) == $a['id_alumno'] ? 'selected':'' ?>>
              <?= htmlspecialchars($a['apellidos'].', '.$a['nombre']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-grupo">
        <label>Materia *</label>
        <select name="id_materia" required>
          <option value="0">-- Selecciona --</option>
          <?php $materias->data_seek(0); while ($m = $materias->fetch_assoc()): ?>
            <option value="<?= $m['id_materia'] ?>"
              <?= ($_POST['id_materia'] ?? 0) == $m['id_materia'] ? 'selected':'' ?>>
              <?= htmlspecialchars($m['nombre']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-grupo">
        <label>Fecha *</label>
        <input type="date" name="fecha" value="<?= $_POST['fecha'] ?? date('Y-m-d') ?>" required>
      </div>

      <div class="form-grupo">
        <label>Estado</label>
        <select name="estado">
          <?php foreach (['Presente','Falta','Tardanza','Justificada'] as $op): ?>
            <option value="<?= $op ?>" <?= ($_POST['estado'] ?? 'Presente')===$op?'selected':'' ?>><?= $op ?></option>
          <?php endforeach; ?>
        </select>
      </div>

    </div>
    <button type="submit" class="btn btn-verde">Registrar</button>
  </form>
</div>

<div class="card">
  <div class="card-titulo">Ultimas asistencias registradas</div>
  <div class="tabla-container">
    <table>
      <thead>
        <tr><th>Alumno</th><th>Materia</th><th>Fecha</th><th>Estado</th></tr>
      </thead>
      <tbody>
        <?php while ($r = $ultimas->fetch_assoc()):
          $colores = ['Presente'=>'alerta-ok','Falta'=>'alerta-error','Tardanza'=>'alerta-info','Justificada'=>'alerta-info'];
          $clase   = $colores[$r['estado']] ?? 'alerta-info';
        ?>
        <tr>
          <td><?= htmlspecialchars($r['apellidos'].', '.$r['nombre']) ?></td>
          <td><?= htmlspecialchars($r['materia']) ?></td>
          <td><?= $r['fecha'] ?></td>
          <td>
            <span class="alerta <?= $clase ?>" style="padding:2px 10px; margin:0; display:inline-block; font-size:.8rem;">
              <?= $r['estado'] ?>
            </span>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
