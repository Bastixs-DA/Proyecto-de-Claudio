<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_usuario'])) {
    header('Location: /control_escolar/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Control Escolar</title>
  <link rel="stylesheet" href="/control_escolar/css/estilos.css">
</head>
<body>

<nav class="navbar">
  <div class="nav-brand">Escuela</div>
  <ul class="nav-links">
    <li><a href="/control_escolar/dashboard.php">Inicio</a></li>
    <li><a href="/control_escolar/alumnos/lista.php">Alumnos</a></li>
    <li><a href="/control_escolar/calificaciones/capturar.php">Calificaciones</a></li>
    <li><a href="/control_escolar/asistencias/lista.php">Asistencias</a></li>
  </ul>
  <div class="nav-user">
    <?= htmlspecialchars($_SESSION['usuario']) ?>
    <span class="badge"><?= htmlspecialchars($_SESSION['rol']) ?></span>
    | <a href="/control_escolar/logout.php">Salir</a>
  </div>
</nav>

<main class="contenido">
