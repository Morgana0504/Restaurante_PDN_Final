<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

// Captura de datos del formulario
$datos = $_SESSION["pedido_temp"];
$nombre = $datos['nombre'];
$fecha = $datos['fecha'];
$hora = $datos['hora'];
$entrega = $datos['entrega'];
$direccion = ($entrega === 'domicilio') ? $datos['direccion'] : null;
$pago = $datos['pago'];
$tarjeta = ($pago === 'digital') ? $datos['tarjeta'] : null;
$correo = $_SESSION['correo'] ?? null;

// Validación de fecha y hora mínima
$hoy = date('Y-m-d');
if ($fecha === $hoy) {
    $hora_entrega = strtotime("$fecha $hora");
    $hora_minima = strtotime('+3 hours');

    if ($hora_entrega <= $hora_minima) {
        echo "<script>alert('Los pedidos para hoy deben hacerse con al menos 3 horas de anticipación.'); window.history.back();</script>";
        exit;
    }
}

// Validación de tarjeta
if ($pago === 'digital' && !preg_match('/^\d{16}$/', $tarjeta)) {
    echo "<script>alert('El número de tarjeta debe tener 16 dígitos.'); window.history.back();</script>";
    exit;
}

// Validación de carrito
$carrito = $_SESSION["carrito"] ?? [];
if (empty($carrito)) {
    echo "<script>alert('No puedes procesar un pedido sin productos.'); window.location.href='carrito.php';</script>";
    exit;
}

$total = 0;
foreach ($carrito as $item) {
    $total += $item["precio"];
}
$productos = implode(", ", array_map(fn($i) => $i["nombre"], $carrito));

// Baucher
$baucher = "🧾 Baucher de compra\n";
$baucher .= "Cliente: $nombre\n";
$baucher .= "Fecha de entrega: $fecha\n";
$baucher .= "Hora de entrega: $hora\n";
$baucher .= "Tipo de entrega: $entrega\n";
$baucher .= "Dirección: " . ($direccion ?? 'N/A') . "\n";
$baucher .= "Método de pago: $pago\n";
if ($pago === 'digital') {
    $baucher .= "Tarjeta: **** **** **** " . substr($tarjeta, -4) . "\n";
}
$baucher .= "Productos: $productos\n";
$baucher .= "Total: $" . number_format($total, 2) . "\n";


// Guardar en base de datos
$stmt = $conexion->prepare("INSERT INTO pedidos (nombre_cliente, fecha_entrega, hora_entrega, tipo_entrega, direccion_entrega, metodo_pago, tarjeta, productos, total, baucher) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssds", $nombre, $fecha, $hora, $entrega, $direccion, $pago, $tarjeta, $productos, $total, $baucher);
$stmt->execute();
$id_pedido = $stmt->insert_id;
$stmt->close();
$conexion->close();

// Vaciar el carrito
$_SESSION["carrito"] = [];



header("Location: exito.php?id=$id_pedido");
exit;
?>