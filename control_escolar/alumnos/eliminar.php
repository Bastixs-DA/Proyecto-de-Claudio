<?php
require_once '../includes/header.php';
require_once '../config/conexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id === 0) { header('Location: lista.php'); exit; }

$stmt = $conexion->prepare("DELETE FROM alumnos WHERE id_alumno = ?");
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: lista.php?msg=eliminado');
exit;
?>
