<?php
require_once '../includes/header.php';
require_once '../config/conexion.php';

$mensaje = $_GET['msg'] ?? '';

// Busqueda
$buscar = trim($_GET['buscar'] ?? '');
$where  = "WHERE a.estatus != 'Baja'";
if ($buscar !== '') {
    $b = $conexion->real_escape_string($buscar);
    $where .= " AND (a.nombre LIKE '%$b%' OR a.apellidos LIKE '%$b%' OR a.curp LIKE '%$b%')";
}

$alumnos = $conexion->query(
    "SELECT a.id_alumno, a.nombre, a.apellidos, a.curp, a.correo, a.estatus,
            g.nombre AS grupo
     FROM alumnos a
     LEFT JOIN grupos g ON a.id_grupo = g.id_grupo
     $where
     ORDER BY a.apellidos, a.nombre"
);
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
  <h2 style="color:#1a237e;">Alumnos</h2>
  <a href="nuevo.php" class="btn btn-verde">+ Nuevo alumno</a>
</div>

<?php if ($mensaje === 'guardado'): ?>
  <div class="alerta alerta-ok">Alumno guardado correctamente.</div>
<?php elseif ($mensaje === 'actualizado'): ?>
  <div class="alerta alerta-ok">Alumno actualizado correctamente.</div>
<?php elseif ($mensaje === 'eliminado'): ?>
  <div class="alerta alerta-ok">Alumno eliminado correctamente.</div>
<?php endif; ?>

<!-- Buscador -->
<div class="card" style="padding:16px 24px; margin-bottom:16px;">
  <form method="GET" action="" style="display:flex; gap:10px;">
    <input type="text" name="buscar" placeholder="Buscar por nombre, apellido o CURP..."
           value="<?= htmlspecialchars($buscar) ?>"
           style="flex:1; padding:9px 14px; border:1px solid #ccc; border-radius:7px; font-size:.93rem;">
    <button type="submit" class="btn btn-primario">Buscar</button>
    <?php if ($buscar !== ''): ?>
      <a href="lista.php" class="btn btn-gris">Limpiar</a>
    <?php endif; ?>
  </form>
</div>

<div class="card">
  <div class="tabla-container">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nombre completo</th>
          <th>CURP</th>
          <th>Correo</th>
          <th>Grupo</th>
          <th>Estatus</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($alumnos->num_rows === 0): ?>
          <tr><td colspan="7" style="text-align:center; padding:24px; color:#999;">
            No se encontraron alumnos.
          </td></tr>
        <?php else: ?>
          <?php while ($a = $alumnos->fetch_assoc()): ?>
          <tr>
            <td><?= $a['id_alumno'] ?></td>
            <td><strong><?= htmlspecialchars($a['apellidos'] . ', ' . $a['nombre']) ?></strong></td>
            <td style="font-size:.85rem; color:#666;"><?= htmlspecialchars($a['curp'] ?? '-') ?></td>
            <td style="font-size:.85rem;"><?= htmlspecialchars($a['correo'] ?? '-') ?></td>
            <td><?= htmlspecialchars($a['grupo'] ?? '-') ?></td>
            <td>
              <span class="alerta <?= $a['estatus'] === 'Activo' ? 'alerta-ok' : 'alerta-info' ?>"
                    style="padding:2px 10px; margin:0; display:inline-block; font-size:.8rem;">
                <?= $a['estatus'] ?>
              </span>
            </td>
            <td style="display:flex; gap:6px; flex-wrap:wrap;">
              <a href="editar.php?id=<?= $a['id_alumno'] ?>" class="btn btn-amarillo" style="padding:5px 12px; font-size:.82rem;">Editar</a>
              <a href="eliminar.php?id=<?= $a['id_alumno'] ?>" class="btn btn-rojo"
                 style="padding:5px 12px; font-size:.82rem;"
                 onclick="return confirm('¿Seguro que quieres eliminar este alumno?')">Eliminar</a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
