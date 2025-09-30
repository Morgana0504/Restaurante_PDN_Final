<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$carrito = $_SESSION["carrito"] ?? [];
$total = 0;
foreach ($carrito as $item) {
  $total += $item["precio"];
}

if (isset($_POST["vaciar"])) {
  $_SESSION["carrito"] = [];
  header("Location: carrito.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tu Carrito - Restaurante Delicias</title>
  <link rel="stylesheet" href="estilos.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Open+Sans&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 text-gray-800">

  <!-- Encabezado -->
  <header class="header-bar">
    <div class="logo-container">
      <img src="Imagenes/logo_restaurante.png" alt="Logo del restaurante" class="logo-small">
    </div>
    <h1>Tu Carrito</h1>
    <p class="eslogan">Revisa tus selecciones antes de confirmar</p>
  </header>

  <main class="max-w-4xl mx-auto px-4 py-10">
    <?php if (empty($carrito)): ?>
      <div class="mensaje">🛒 Tu carrito está vacío. ¡Añade algo delicioso!</div>
    <?php else: ?>
      <table class="w-full text-left border-collapse mb-6 bg-white rounded-lg shadow-md">
        <thead class="bg-orange-100 text-orange-700">
          <tr>
            <th class="py-2 px-4 border-b">Producto</th>
            <th class="py-2 px-4 border-b">Precio</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($carrito as $item): ?>
            <tr class="border-b hover:bg-orange-50">
              <td class="py-2 px-4"><?= htmlspecialchars($item["nombre"]) ?></td>
              <td class="py-2 px-4">$<?= number_format($item["precio"], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="bg-orange-200 font-semibold">
            <td class="py-2 px-4 text-right">Total:</td>
            <td class="py-2 px-4">$<?= number_format($total, 2) ?></td>
          </tr>
        </tfoot>
      </table>

      <form method="post" class="text-center mb-6">
        <button name="vaciar" type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded shadow">
          🗑 Vaciar Carrito
        </button>
      </form>
    <?php endif; ?>

<!-- Botón para agregar a pedidos -->
<div class="text-center mb-6">
  <a href="pedidos.php" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded shadow">
    ✅ Agregar a Pedidos
  </a>
</div>

    <!-- Navegación -->
    <div class="text-center space-x-4">
      <a href="index.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">
        🏠 Inicio
      </a>
      <a href="platillo_del_dia.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">
        🍛 Platillo del Día
      </a>
      <a href="tradicional.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">
        🍲 Comida Tradicional
      </a>
      <a href="postres.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">
        🍰 Postres
      </a>
      <a href="bebidas.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">
        🥤 Bebidas
      </a>
    </div>
  </main>

  <footer class="footer-small">&copy; Restaurante Delicias – ¡Sabores que enamoran!</footer>
</body>
</html>