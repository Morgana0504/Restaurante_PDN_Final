<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
include "conexion.php";

$resultado = $conexion->query("SELECT * FROM pedidos ORDER BY fecha_entrega DESC");
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ver Pedidos - Restaurante Delicias</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 text-gray-800">

  <!-- Encabezado -->
  <header class="bg-orange-600 text-white py-6 shadow-md">
    <div class="flex items-center justify-between px-6">
      <div class="flex items-center space-x-4">
        <img src="Imagenes/logo_restaurante.png" alt="Logo del restaurante" class="w-16 h-16 rounded-full shadow-lg">
        <h1 class="text-3xl font-bold">Pedidos Registrados</h1>
      </div>
    </div>
  </header>

  <!-- Navegación -->
  <nav class="bg-white shadow-md py-4 px-6 flex justify-center space-x-6 text-orange-700 font-semibold">
    <a href="index.php" class="hover:text-orange-900">🏠 Principal</a>
    <a href="menu.php" class="hover:text-orange-900">🍽️ Menú</a>
    <a href="pedidos.php" class="hover:text-orange-900">🧾 Pedidos</a>
    <a href="ver_pedidos.php" class="hover:text-orange-900">📋 Ver Pedidos</a>
  </nav>

  <!-- Contenido principal -->
  <main class="px-6 py-10">
    <?php if($msg): ?>
      <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow">
        <?=htmlspecialchars($msg)?>
      </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
      <table class="min-w-full bg-white rounded-lg shadow-md">
        <thead class="bg-orange-600 text-white">
          <tr>
            <th class="py-3 px-4 text-left">ID</th>
            <th class="py-3 px-4 text-left">Cliente</th>
            <th class="py-3 px-4 text-left">Productos</th>
            <th class="py-3 px-4 text-left">Total</th>
            <th class="py-3 px-4 text-left">Dirección</th>
            <th class="py-3 px-4 text-left">Fecha</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while($fila = $resultado->fetch_assoc()): ?>
              <tr class="border-b hover:bg-orange-100">
                <td class="py-2 px-4"><?= htmlspecialchars($fila['id']) ?></td>
                <td class="py-2 px-4"><?= htmlspecialchars($fila['nombre_cliente']) ?></td>
                <td class="py-2 px-4"><?= htmlspecialchars($fila['productos']) ?></td>
                <td class="py-2 px-4">$<?= number_format($fila['total'], 2) ?></td>
                <td class="py-2 px-4"><?= htmlspecialchars($fila['direccion_entrega'] ?? 'N/A') ?></td>
                <td class="py-2 px-4"><?= htmlspecialchars($fila['fecha_entrega']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center py-4 text-red-600">⚠️ No hay pedidos registrados.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Footer -->
  <footer class="text-center py-6 text-gray-600">&copy; Restaurante Delicias</footer>
</body>
</html>
