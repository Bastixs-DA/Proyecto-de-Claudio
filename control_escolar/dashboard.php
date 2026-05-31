<?php
require_once 'includes/header.php';
require_once 'config/conexion.php';

$total_alumnos    = $conexion->query("SELECT COUNT(*) FROM alumnos WHERE estatus='Activo'")->fetch_row()[0];
$total_profesores = $conexion->query("SELECT COUNT(*) FROM profesores WHERE estatus='Activo'")->fetch_row()[0];
$total_materias   = $conexion->query("SELECT COUNT(*) FROM materias")->fetch_row()[0];
$total_grupos     = $conexion->query("SELECT COUNT(*) FROM grupos")->fetch_row()[0];
?>

<h2 style="margin-bottom:24px; color:#1a237e;">Panel principal</h2>

<div class="stats-grid">
  <div class="stat-card">
    <span class="numero"><?= $total_alumnos ?></span>
    <span class="etiqueta">Alumnos activos</span>
  </div>
  <div class="stat-card" style="border-color:#2e7d32;">
    <span class="numero"><?= $total_profesores ?></span>
    <span class="etiqueta">Profesores</span>
  </div>
  <div class="stat-card" style="border-color:#f57c00;">
    <span class="numero"><?= $total_materias ?></span>
    <span class="etiqueta">Materias</span>
  </div>
  <div class="stat-card" style="border-color:#6a1b9a;">
    <span class="numero"><?= $total_grupos ?></span>
    <span class="etiqueta">Grupos</span>
  </div>
</div>

<div class="card">
  <div class="card-titulo">Accesos rapidos</div>
  <div style="display:flex; gap:12px; flex-wrap:wrap;">
    <a href="alumnos/lista.php"           class="btn btn-primario">Ver alumnos</a>
    <a href="alumnos/nuevo.php"           class="btn btn-verde">Nuevo alumno</a>
    <a href="calificaciones/capturar.php" class="btn btn-amarillo">Calificaciones</a>
    <a href="asistencias/lista.php"       class="btn btn-gris">Asistencias</a>
  </div>
</div>

<div class="card">
  <div class="card-titulo">Ultimos alumnos registrados</div>
  <div class="tabla-container">
    <table>
      <thead>
        <tr><th>#</th><th>Nombre</th><th>Grupo</th><th>Estatus</th></tr>
      </thead>
      <tbody>
        <?php
        $res = $conexion->query(
            "SELECT a.id_alumno, a.nombre, a.apellidos, g.nombre AS grupo, a.estatus
             FROM alumnos a
             LEFT JOIN grupos g ON a.id_grupo = g.id_grupo
             ORDER BY a.id_alumno DESC
             LIMIT 5"
        );
        while ($fila = $res->fetch_assoc()):
        ?>
        <tr>
          <td><?= $fila['id_alumno'] ?></td>
          <td><?= htmlspecialchars($fila['nombre'] . ' ' . $fila['apellidos']) ?></td>
          <td><?= htmlspecialchars($fila['grupo'] ?? '-') ?></td>
          <td>
            <span class="alerta <?= $fila['estatus'] === 'Activo' ? 'alerta-ok' : 'alerta-error' ?>"
                  style="padding:3px 10px; margin:0; display:inline-block; font-size:.82rem;">
              <?= $fila['estatus'] ?>
            </span>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
