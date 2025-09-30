<?php
// conexion.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "restaurante";

$conexion = new mysqli($host, $user, $pass, $db);
if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>
