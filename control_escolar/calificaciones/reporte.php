<?php
require_once '../includes/header.php';
require_once '../config/conexion.php';

$grupos  = $conexion->query("SELECT id_grupo, nombre, grado FROM grupos ORDER BY grado, nombre");
$filtro_grupo  = intval($_GET['grupo']  ?? 0);
$filtro_periodo = trim($_GET['periodo'] ?? '');

$where = '1=1';
if ($filtro_grupo > 0) $where .= " AND a.id_grupo = $filtro_grupo";
if ($filtro_periodo !== '') $where .= " AND c.periodo = '".$conexion->real_escape_string($filtro_periodo)."'";

$res = $conexion->query(
    "SELECT a.nombre, a.apellidos, m.nombre AS materia, g.nombre AS grupo,
            c.parcial1, c.parcial2, c.parcial3, c.promedio, c.periodo
     FROM calificaciones c
     JOIN alumnos a  ON c.id_alumno  = a.id_alumno
     JOIN materias m ON c.id_materia = m.id_materia
     LEFT JOIN grupos g ON a.id_grupo = g.id_grupo
     WHERE $where
     ORDER BY a.apellidos, a.nombre, m.nombre"
);
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
  <h2 style="color:#1a237e;">Reporte de calificaciones</h2>
  <a href="capturar.php" class="btn btn-verde">+ Capturar</a>
</div>

<!-- Filtros -->
<div class="card" style="padding:16px 24px; margin-bottom:16px;">
  <form method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
    <div class="form-grupo" style="margin:0; min-width:180px;">
      <label>Grupo</label>
      <select name="grupo">
        <option value="0">Todos</option>
        <?php $grupos->data_seek(0); while ($g = $grupos->fetch_assoc()): ?>
          <option value="<?= $g['id_grupo'] ?>" <?= $filtro_grupo==$g['id_grupo']?'selected':'' ?>>
            <?= htmlspecialchars($g['grado'].' - '.$g['nombre']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-grupo" style="margin:0; min-width:140px;">
      <label>Periodo</label>
      <input type="text" name="periodo" placeholder="ej: 2025-1" value="<?= htmlspecialchars($filtro_periodo) ?>" maxlength="10">
    </div>
    <button type="submit" class="btn btn-primario">Filtrar</button>
    <a href="reporte.php" class="btn btn-gris">Limpiar</a>
  </form>
</div>

<div class="card">
  <div class="tabla-container">
    <table>
      <thead>
        <tr><th>Alumno</th><th>Grupo</th><th>Materia</th><th>Periodo</th><th>P1</th><th>P2</th><th>P3</th><th>Promedio</th></tr>
      </thead>
      <tbody>
        <?php if ($res->num_rows === 0): ?>
          <tr><td colspan="8" style="text-align:center; padding:24px; color:#999;">No hay calificaciones con esos filtros.</td></tr>
        <?php else: ?>
          <?php while ($r = $res->fetch_assoc()):
            $color = $r['promedio'] >= 6 ? '#2e7d32' : '#c62828';
          ?>
          <tr>
            <td><?= htmlspecialchars($r['apellidos'].', '.$r['nombre']) ?></td>
            <td><?= htmlspecialchars($r['grupo'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['materia']) ?></td>
            <td><?= $r['periodo'] ?></td>
            <td><?= $r['parcial1'] ?></td>
            <td><?= $r['parcial2'] ?></td>
            <td><?= $r['parcial3'] ?></td>
            <td><strong style="color:<?= $color ?>;"><?= $r['promedio'] ?></strong></td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
