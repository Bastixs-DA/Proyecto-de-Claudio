<?php
require_once '../includes/header.php';
require_once '../config/conexion.php';

$errores  = [];
$exito    = false;
$alumnos  = $conexion->query("SELECT id_alumno, nombre, apellidos FROM alumnos WHERE estatus='Activo' ORDER BY apellidos, nombre");
$materias = $conexion->query("SELECT id_materia, nombre FROM materias ORDER BY nombre");

// Guardar calificacion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno  = intval($_POST['id_alumno']  ?? 0);
    $id_materia = intval($_POST['id_materia'] ?? 0);
    $parcial1   = floatval($_POST['parcial1'] ?? 0);
    $parcial2   = floatval($_POST['parcial2'] ?? 0);
    $parcial3   = floatval($_POST['parcial3'] ?? 0);
    $periodo    = trim($_POST['periodo'] ?? '');

    if ($id_alumno === 0)  $errores[] = 'Selecciona un alumno.';
    if ($id_materia === 0) $errores[] = 'Selecciona una materia.';
    if ($periodo === '')   $errores[] = 'El periodo es obligatorio (ej: 2025-1).';
    foreach (['parcial1'=>$parcial1,'parcial2'=>$parcial2,'parcial3'=>$parcial3] as $n=>$v) {
        if ($v < 0 || $v > 10) $errores[] = "La nota de $n debe estar entre 0 y 10.";
    }

    if (empty($errores)) {
        // INSERT o UPDATE si ya existe
        $stmt = $conexion->prepare(
            "INSERT INTO calificaciones (id_alumno, id_materia, parcial1, parcial2, parcial3, periodo)
             VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE parcial1=VALUES(parcial1), parcial2=VALUES(parcial2), parcial3=VALUES(parcial3)"
        );
        $stmt->bind_param('iiddds', $id_alumno, $id_materia, $parcial1, $parcial2, $parcial3, $periodo);
        if ($stmt->execute()) {
            $exito = true;
        } else {
            $errores[] = 'Error al guardar: ' . $conexion->error;
        }
    }
}
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
  <h2 style="color:#1a237e;">Captura de calificaciones</h2>
  <a href="reporte.php" class="btn btn-primario">Ver reporte</a>
</div>

<?php if ($exito): ?>
  <div class="alerta alerta-ok">Calificaciones guardadas correctamente.</div>
<?php endif; ?>
<?php if (!empty($errores)): ?>
  <div class="alerta alerta-error">
    <?php foreach ($errores as $e): echo '<div>'.htmlspecialchars($e).'</div>'; endforeach; ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-titulo">Registrar / actualizar calificaciones</div>

  <form method="POST" action="">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 24px;">

      <div class="form-grupo">
        <label>Alumno *</label>
        <select name="id_alumno" required>
          <option value="0">-- Selecciona alumno --</option>
          <?php
          $alumnos->data_seek(0);
          while ($a = $alumnos->fetch_assoc()):
          ?>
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
          <option value="0">-- Selecciona materia --</option>
          <?php
          $materias->data_seek(0);
          while ($m = $materias->fetch_assoc()):
          ?>
            <option value="<?= $m['id_materia'] ?>"
              <?= ($_POST['id_materia'] ?? 0) == $m['id_materia'] ? 'selected':'' ?>>
              <?= htmlspecialchars($m['nombre']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-grupo">
        <label>Periodo *</label>
        <input type="text" name="periodo" placeholder="ej: 2025-1"
               value="<?= htmlspecialchars($_POST['periodo'] ?? '') ?>" maxlength="10">
      </div>

    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0 24px; margin-top:4px;">
      <div class="form-grupo">
        <label>Parcial 1 (0-10)</label>
        <input type="number" name="parcial1" min="0" max="10" step="0.1"
               value="<?= htmlspecialchars($_POST['parcial1'] ?? '0') ?>">
      </div>
      <div class="form-grupo">
        <label>Parcial 2 (0-10)</label>
        <input type="number" name="parcial2" min="0" max="10" step="0.1"
               value="<?= htmlspecialchars($_POST['parcial2'] ?? '0') ?>">
      </div>
      <div class="form-grupo">
        <label>Parcial 3 (0-10)</label>
        <input type="number" name="parcial3" min="0" max="10" step="0.1"
               value="<?= htmlspecialchars($_POST['parcial3'] ?? '0') ?>">
      </div>
    </div>

    <p style="font-size:.85rem; color:#888; margin-bottom:16px;">
      El promedio se calcula automaticamente. Si el alumno ya tiene calificaciones en ese periodo, se actualizaran.
    </p>

    <button type="submit" class="btn btn-verde">Guardar calificaciones</button>
  </form>
</div>

<!-- Ultimas calificaciones registradas -->
<div class="card">
  <div class="card-titulo">Ultimas calificaciones registradas</div>
  <div class="tabla-container">
    <table>
      <thead>
        <tr><th>Alumno</th><th>Materia</th><th>Periodo</th><th>P1</th><th>P2</th><th>P3</th><th>Promedio</th></tr>
      </thead>
      <tbody>
        <?php
        $res = $conexion->query(
            "SELECT a.nombre, a.apellidos, m.nombre AS materia,
                    c.parcial1, c.parcial2, c.parcial3, c.promedio, c.periodo
             FROM calificaciones c
             JOIN alumnos a ON c.id_alumno = a.id_alumno
             JOIN materias m ON c.id_materia = m.id_materia
             ORDER BY c.id_calificacion DESC LIMIT 10"
        );
        while ($r = $res->fetch_assoc()):
            $color = $r['promedio'] >= 6 ? '#2e7d32' : '#c62828';
        ?>
        <tr>
          <td><?= htmlspecialchars($r['apellidos'].', '.$r['nombre']) ?></td>
          <td><?= htmlspecialchars($r['materia']) ?></td>
          <td><?= $r['periodo'] ?></td>
          <td><?= $r['parcial1'] ?></td>
          <td><?= $r['parcial2'] ?></td>
          <td><?= $r['parcial3'] ?></td>
          <td><strong style="color:<?= $color ?>;"><?= $r['promedio'] ?></strong></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
