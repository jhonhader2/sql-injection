<?php

$server = "localhost";
$user   = "root";
$pass   = ""; // Contraseña para protección de la base de datos
$db     = "seguridadaccesos";

$conexion = new mysqli($server, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

