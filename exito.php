<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

// Validar que se recibió el ID del pedido
$id = $_GET["id"] ?? null;
if (!$id) {
    echo "<p>Error: No se recibió el ID del pedido.</p>";
    exit;
}

// Obtener los datos del pedido
$stmt = $conexion->prepare("SELECT nombre_cliente, fecha_entrega, hora_entrega, tipo_entrega, direccion_entrega, metodo_pago, tarjeta, productos, total FROM pedidos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$pedido = $resultado->fetch_assoc();
$stmt->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Compra Exitosa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 text-gray-800">
<header class="bg-orange-600 text-white py-6 shadow-md text-center">
  <h1 class="text-3xl font-bold">🎉 Pedido Confirmado</h1>
</header>

<main class="max-w-2xl mx-auto px-6 py-10 bg-white rounded-xl shadow-xl mt-10">
  <h2 class="text-xl font-semibold text-orange-700 mb-6">🧾 Baucher de compra</h2>

  <div class="space-y-2 text-sm">
    <p><strong>Cliente:</strong> <?= htmlspecialchars($pedido["nombre_cliente"]) ?></p>
    <p><strong>Fecha de entrega:</strong> <?= htmlspecialchars($pedido["fecha_entrega"]) ?></p>
    <p><strong>Hora de entrega:</strong> <?= htmlspecialchars($pedido["hora_entrega"]) ?></p>
    <p><strong>Tipo de entrega:</strong> <?= htmlspecialchars($pedido["tipo_entrega"]) ?></p>
    <?php if ($pedido["tipo_entrega"] === "domicilio"): ?>
      <p><strong>Dirección:</strong> <?= htmlspecialchars($pedido["direccion_entrega"]) ?></p>
    <?php endif; ?>
    <p><strong>Método de pago:</strong> <?= htmlspecialchars($pedido["metodo_pago"]) ?></p>
    <?php if ($pedido["metodo_pago"] === "digital"): ?>
      <p><strong>Tarjeta:</strong> **** **** **** <?= substr($pedido["tarjeta"], -4) ?></p>
    <?php endif; ?>
    <p><strong>Productos:</strong> <?= htmlspecialchars($pedido["productos"]) ?></p>
    <p><strong>Total:</strong> $<?= number_format($pedido["total"], 2) ?></p>
  </div>

  <div class="mt-8 text-center">
    <a href="index.php" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded shadow">
      🏠 Volver a la página principal
    </a>
  </div>
</main>

<footer class="text-center py-4 text-gray-600 mt-10">&copy; Restaurante Delicias</footer>
</body>
</html>
