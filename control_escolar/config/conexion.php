<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'control_escolar');

$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conexion->connect_error) {
    die('<p style="color:red;font-family:sans-serif;padding:20px;">
        Error de conexion: ' . $conexion->connect_error . '
        <br>Verifica que XAMPP este corriendo y que la base de datos exista.
    </p>');
}

$conexion->set_charset('utf8mb4');
?>
