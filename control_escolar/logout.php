<?php
session_start();
session_destroy();
header('Location: /control_escolar/index.php');
exit;
?>
