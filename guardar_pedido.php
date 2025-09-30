<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $platillo = trim($_POST['platillo'] ?? '');
    $cantidad = intval($_POST['cantidad'] ?? 0);
    $direccion = trim($_POST['direccion'] ?? '');

    if ($nombre === '' || $platillo === '' || $cantidad <= 0 || $direccion === '') {
        $error = "Todos los campos son obligatorios y cantidad debe ser mayor a 0.";
    } else {
        $stmt = $conexion->prepare("INSERT INTO pedidos (nombre, platillo, cantidad, direccion) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nombre, $platillo, $cantidad, $direccion);
        if ($stmt->execute()) {
            $_SESSION['msg'] = "Pedido registrado correctamente.";
            header("Location: ver_pedidos.php");
            exit;
        } else {
            $error = "Error al guardar pedido: " . $conexion->error;
        }
        $stmt->close();
    }
    if (!empty($error)) {
        echo "<p style='color:red;'>".htmlspecialchars($error)."</p>";
        echo "<p><a href='pedidos.php'>Volver</a></p>";
    }
} else {
    header("Location: pedidos.php");
    exit;
}
?>