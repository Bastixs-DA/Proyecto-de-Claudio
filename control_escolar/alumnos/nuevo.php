<?php
require_once '../includes/header.php';
require_once '../config/conexion.php';

$errores = [];
$datos   = ['nombre'=>'','apellidos'=>'','fecha_nacimiento'=>'','curp'=>'','correo'=>'','telefono'=>'','id_grupo'=>'','estatus'=>'Activo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']           = trim($_POST['nombre'] ?? '');
    $datos['apellidos']        = trim($_POST['apellidos'] ?? '');
    $datos['fecha_nacimiento'] = trim($_POST['fecha_nacimiento'] ?? '');
    $datos['curp']             = strtoupper(trim($_POST['curp'] ?? ''));
    $datos['correo']           = trim($_POST['correo'] ?? '');
    $datos['telefono']         = trim($_POST['telefono'] ?? '');
    $datos['id_grupo']         = intval($_POST['id_grupo'] ?? 0);
    $datos['estatus']          = $_POST['estatus'] ?? 'Activo';

    // Validaciones
    if ($datos['nombre'] === '')    $errores[] = 'El nombre es obligatorio.';
    if ($datos['apellidos'] === '') $errores[] = 'Los apellidos son obligatorios.';
    if ($datos['curp'] !== '' && strlen($datos['curp']) !== 18)
        $errores[] = 'La CURP debe tener exactamente 18 caracteres.';

    if (empty($errores)) {
        $stmt = $conexion->prepare(
            "INSERT INTO alumnos (nombre, apellidos, fecha_nacimiento, curp, correo, telefono, id_grupo, estatus)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $grupo = $datos['id_grupo'] > 0 ? $datos['id_grupo'] : null;
        $fecha = $datos['fecha_nacimiento'] !== '' ? $datos['fecha_nacimiento'] : null;
        $curp  = $datos['curp'] !== '' ? $datos['curp'] : null;

        $stmt->bind_param('ssssssss',
            $datos['nombre'], $datos['apellidos'], $fecha,
            $curp, $datos['correo'], $datos['telefono'],
            $grupo, $datos['estatus']
        );

        if ($stmt->execute()) {
            header('Location: lista.php?msg=guardado');
            exit;
        } else {
            $errores[] = 'Error al guardar: ' . $conexion->error;
        }
    }
}

// Cargar grupos para el select
$grupos = $conexion->query("SELECT id_grupo, nombre, grado FROM grupos ORDER BY grado, nombre");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
  <h2 style="color:#1a237e;">Nuevo alumno</h2>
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
        <input type="text" name="nombre" value="<?= htmlspecialchars($datos['nombre']) ?>" required>
      </div>

      <div class="form-grupo">
        <label>Apellidos *</label>
        <input type="text" name="apellidos" value="<?= htmlspecialchars($datos['apellidos']) ?>" required>
      </div>

      <div class="form-grupo">
        <label>Fecha de nacimiento</label>
        <input type="date" name="fecha_nacimiento" value="<?= $datos['fecha_nacimiento'] ?>">
      </div>

      <div class="form-grupo">
        <label>CURP</label>
        <input type="text" name="curp" maxlength="18" placeholder="18 caracteres"
               value="<?= htmlspecialchars($datos['curp']) ?>" style="text-transform:uppercase;">
      </div>

      <div class="form-grupo">
        <label>Correo electrónico</label>
        <input type="email" name="correo" value="<?= htmlspecialchars($datos['correo']) ?>">
      </div>

      <div class="form-grupo">
        <label>Teléfono</label>
        <input type="tel" name="telefono" maxlength="15" value="<?= htmlspecialchars($datos['telefono']) ?>">
      </div>

      <div class="form-grupo">
        <label>Grupo</label>
        <select name="id_grupo">
          <option value="0">-- Sin grupo --</option>
          <?php while ($g = $grupos->fetch_assoc()): ?>
            <option value="<?= $g['id_grupo'] ?>"
              <?= $datos['id_grupo'] == $g['id_grupo'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($g['grado'] . ' - ' . $g['nombre']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-grupo">
        <label>Estatus</label>
        <select name="estatus">
          <option value="Activo"   <?= $datos['estatus']==='Activo'   ? 'selected':'' ?>>Activo</option>
          <option value="Baja"     <?= $datos['estatus']==='Baja'     ? 'selected':'' ?>>Baja</option>
          <option value="Egresado" <?= $datos['estatus']==='Egresado' ? 'selected':'' ?>>Egresado</option>
        </select>
      </div>

    </div>

    <div style="margin-top:10px; display:flex; gap:12px;">
      <button type="submit" class="btn btn-verde">Guardar alumno</button>
      <a href="lista.php" class="btn btn-gris">Cancelar</a>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>
