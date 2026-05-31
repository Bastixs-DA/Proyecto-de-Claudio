<?php
require_once '../includes/header.php';
require_once '../config/conexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id === 0) { header('Location: lista.php'); exit; }

// Cargar datos actuales
$stmt = $conexion->prepare("SELECT * FROM alumnos WHERE id_alumno = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$alumno = $stmt->get_result()->fetch_assoc();

if (!$alumno) { header('Location: lista.php'); exit; }

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre           = trim($_POST['nombre'] ?? '');
    $apellidos        = trim($_POST['apellidos'] ?? '');
    $fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
    $curp             = strtoupper(trim($_POST['curp'] ?? ''));
    $correo           = trim($_POST['correo'] ?? '');
    $telefono         = trim($_POST['telefono'] ?? '');
    $id_grupo         = intval($_POST['id_grupo'] ?? 0);
    $estatus          = $_POST['estatus'] ?? 'Activo';

    if ($nombre === '')    $errores[] = 'El nombre es obligatorio.';
    if ($apellidos === '') $errores[] = 'Los apellidos son obligatorios.';
    if ($curp !== '' && strlen($curp) !== 18)
        $errores[] = 'La CURP debe tener exactamente 18 caracteres.';

    if (empty($errores)) {
        $stmt = $conexion->prepare(
            "UPDATE alumnos
             SET nombre=?, apellidos=?, fecha_nacimiento=?, curp=?,
                 correo=?, telefono=?, id_grupo=?, estatus=?
             WHERE id_alumno=?"
        );
        $grupo = $id_grupo > 0 ? $id_grupo : null;
        $fecha = $fecha_nacimiento !== '' ? $fecha_nacimiento : null;
        $c     = $curp !== '' ? $curp : null;

        $stmt->bind_param('ssssssssi',
            $nombre, $apellidos, $fecha, $c,
            $correo, $telefono, $grupo, $estatus, $id
        );

        if ($stmt->execute()) {
            header('Location: lista.php?msg=actualizado');
            exit;
        } else {
            $errores[] = 'Error al actualizar: ' . $conexion->error;
        }
    }

    // Si hubo error, mostrar lo que escribio el usuario
    $alumno = array_merge($alumno, compact('nombre','apellidos','fecha_nacimiento','curp','correo','telefono','id_grupo','estatus'));
}

$grupos = $conexion->query("SELECT id_grupo, nombre, grado FROM grupos ORDER BY grado, nombre");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
  <h2 style="color:#1a237e;">Editar alumno</h2>
  <a href="lista.php" class="btn btn-gris">← Volver a la lista</a>
</div>

<?php if (!empty($errores)): ?>
  <div class="alerta alerta-error">
    <?php foreach ($errores as $e): ?>
      <div><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-titulo">Datos del alumno</div>

  <form method="POST" action="">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 24px;">

      <div class="form-grupo">
        <label>Nombre(s) *</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($alumno['nombre']) ?>" required>
      </div>

      <div class="form-grupo">
        <label>Apellidos *</label>
        <input type="text" name="apellidos" value="<?= htmlspecialchars($alumno['apellidos']) ?>" required>
      </div>

      <div class="form-grupo">
        <label>Fecha de nacimiento</label>
        <input type="date" name="fecha_nacimiento" value="<?= $alumno['fecha_nacimiento'] ?>">
      </div>

      <div class="form-grupo">
        <label>CURP</label>
        <input type="text" name="curp" maxlength="18"
               value="<?= htmlspecialchars($alumno['curp'] ?? '') ?>"
               style="text-transform:uppercase;">
      </div>

      <div class="form-grupo">
        <label>Correo electrónico</label>
        <input type="email" name="correo" value="<?= htmlspecialchars($alumno['correo'] ?? '') ?>">
      </div>

      <div class="form-grupo">
        <label>Teléfono</label>
        <input type="tel" name="telefono" maxlength="15"
               value="<?= htmlspecialchars($alumno['telefono'] ?? '') ?>">
      </div>

      <div class="form-grupo">
        <label>Grupo</label>
        <select name="id_grupo">
          <option value="0">-- Sin grupo --</option>
          <?php while ($g = $grupos->fetch_assoc()): ?>
            <option value="<?= $g['id_grupo'] ?>"
              <?= $alumno['id_grupo'] == $g['id_grupo'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($g['grado'] . ' - ' . $g['nombre']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-grupo">
        <label>Estatus</label>
        <select name="estatus">
          <option value="Activo"   <?= $alumno['estatus']==='Activo'   ? 'selected':'' ?>>Activo</option>
          <option value="Baja"     <?= $alumno['estatus']==='Baja'     ? 'selected':'' ?>>Baja</option>
          <option value="Egresado" <?= $alumno['estatus']==='Egresado' ? 'selected':'' ?>>Egresado</option>
        </select>
      </div>

    </div>

    <div style="margin-top:10px; display:flex; gap:12px;">
      <button type="submit" class="btn btn-amarillo">Guardar cambios</button>
      <a href="lista.php" class="btn btn-gris">Cancelar</a>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>
