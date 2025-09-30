<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Procesar eliminación de producto
if (isset($_GET["eliminar"])) {
    $index = (int) $_GET["eliminar"];
    $carrito = $_SESSION["carrito"] ?? [];
    unset($carrito[$index]);
    $_SESSION["carrito"] = array_values($carrito);
    header("Location: confirmar_pedido.php");
    exit;
}

// Recuperar carrito actualizado
$carrito = $_SESSION["carrito"] ?? [];

// Guardar datos del formulario si vienen por POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombre"])) {
    $_SESSION["pedido_temp"] = $_POST;
}

// Recuperar datos del pedido
$datos = $_SESSION["pedido_temp"] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Confirmar Pedido</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50">
<main class="max-w-3xl mx-auto py-10 px-4 bg-white rounded shadow mt-10">
  <h2 class="text-xl font-semibold text-orange-700 mb-6 text-center">🧾 Detalles del pedido</h2>
  <ul class="mb-6 space-y-2 text-sm">
    <li><strong>Nombre:</strong> <?= htmlspecialchars($datos["nombre"] ?? '') ?></li>
    <li><strong>Fecha:</strong> <?= htmlspecialchars($datos["fecha"] ?? '') ?></li>
    <li><strong>Hora:</strong> <?= htmlspecialchars($datos["hora"] ?? '') ?></li>
    <li><strong>Entrega:</strong> <?= htmlspecialchars($datos["entrega"] ?? '') ?></li>
    <?php if (($datos["entrega"] ?? '') === "domicilio"): ?>
      <li><strong>Dirección:</strong> <?= htmlspecialchars($datos["direccion"] ?? '') ?></li>
    <?php endif; ?>
    <li><strong>Pago:</strong> <?= htmlspecialchars($datos["pago"] ?? '') ?></li>
    <?php if (($datos["pago"] ?? '') === "digital"): ?>
      <li><strong>Tarjeta:</strong> **** **** **** <?= substr($datos["tarjeta"] ?? '', -4) ?></li>
    <?php endif; ?>
  </ul>

  <h2 class="text-xl font-semibold text-orange-700 mb-4 text-center">🛒 Productos en tu carrito</h2>
  <?php if (empty($carrito)): ?>
    <p class="text-red-600 text-center">⚠️ No puedes confirmar un pedido sin productos.</p>
  <?php else: ?>
    <table class="w-full bg-white rounded shadow mb-6 text-sm">
      <thead class="bg-orange-100 text-orange-700">
        <tr><th class="py-2 px-4">Producto</th><th class="py-2 px-4">Precio</th><th class="py-2 px-4">Acción</th></tr>
      </thead>
      <tbody>
        <?php foreach ($carrito as $i => $item): ?>
        <tr class="border-b">
          <td class="py-2 px-4"><?= htmlspecialchars($item["nombre"]) ?></td>
          <td class="py-2 px-4">$<?= number_format($item["precio"], 2) ?></td>
          <td class="py-2 px-4">
            <a href="confirmar_pedido.php?eliminar=<?= $i ?>" class="text-red-600 hover:underline">Eliminar</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <form action="procesar_pedido.php" method="POST">
      <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 px-6 rounded shadow">
        ✅ Confirmar y Registrar Pedido
      </button>
    </form>
  <?php endif; ?>

  <div class="mt-6 text-center">
    <a href="index.php" class="bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 px-6 rounded shadow inline-block">
      🏠 Volver a la página principal
    </a>
  </div>
</main>
</body>
</html>
