<?php
session_start();
require_once 'config/conexion.php';

$error = '';

if (isset($_SESSION['id_usuario'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario']  ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usuario === '' || $password === '') {
        $error = 'Por favor llena todos los campos.';
    } else {
        $stmt = $conexion->prepare(
            "SELECT id_usuario, usuario, password, rol
             FROM usuarios
             WHERE usuario = ? AND estatus = 'Activo'
             LIMIT 1"
        );
        $stmt->bind_param('s', $usuario);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();

        if ($fila && password_verify($password, $fila['password'])) {
            $_SESSION['id_usuario'] = $fila['id_usuario'];
            $_SESSION['usuario']    = $fila['usuario'];
            $_SESSION['rol']        = $fila['rol'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Usuario o contrasena incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Control Escolar - Iniciar sesion</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <h1>Control Escolar</h1>
    <p class="subtitulo">Inicia sesion para continuar</p>

    <?php if ($error !== ''): ?>
      <div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-grupo">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario"
               placeholder="Escribe tu usuario"
               value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
               autocomplete="username" required>
      </div>
      <div class="form-grupo">
        <label for="password">Contrasena</label>
        <input type="password" id="password" name="password"
               placeholder="Escribe tu contrasena"
               autocomplete="current-password" required>
      </div>
      <br>
      <button type="submit" class="btn btn-primario" style="width:100%; padding:12px;">
        Entrar
      </button>
    </form>

    <p style="text-align:center; margin-top:18px; font-size:.82rem; color:#aaa;">
      Usuario: <strong>admin</strong> &nbsp;/&nbsp; Contrasena: <strong>admin123</strong>
    </p>
  </div>
</div>
</body>
</html>
