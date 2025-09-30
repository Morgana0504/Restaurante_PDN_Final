<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST["nombre"];
    $precio = (float) $_POST["precio"];
    $_SESSION["carrito"][] = ["nombre" => $nombre, "precio" => $precio];
    $mensaje = "🍨 <strong>$nombre</strong> añadido al carrito.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú de Postres</title>
  <link rel="stylesheet" href="estilos.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Open+Sans&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 text-gray-800">

  <!-- Encabezado pastel -->
  <header class="header-bar">
    <div class="logo-container">
      <img src="Imagenes/logo_restaurante.png" alt="Logo del restaurante" class="logo-small">
    </div>
    <h1>Menú de Postres</h1>
    <p class="eslogan">¡Elige tu favorito y añádelo al carrito!</p>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-10">
    <?php if (isset($mensaje)): ?>
      <div class="success"><?= $mensaje ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $postres = [
        ["nombre" => "Pastel de Chocolate", "precio" => 35, "imagen" => "pastel_chocolate.jpg"],
        ["nombre" => "Flan Napolitano", "precio" => 30, "imagen" => "flan_napolitano.jpg"],
        ["nombre" => "Helado Artesanal", "precio" => 25, "imagen" => "helado_artesanal.jpg"],
        ["nombre" => "Cheesecake de Fresa", "precio" => 35, "imagen" => "cheesecake_fresa.jpg"],
        ["nombre" => "Gelatina de Mosaico", "precio" => 20, "imagen" => "gelatina_mosaico.jpg"],
        ["nombre" => "Pay de Limón", "precio" => 30, "imagen" => "pay_limon.jpg"],
        ["nombre" => "Brownie con Nuez", "precio" => 30, "imagen" => "brownie_nuez.jpg"],
        ["nombre" => "Cupcake Vainilla", "precio" => 20, "imagen" => "cupcake_vainilla.jpg"],
        ["nombre" => "Tiramisú Italiano", "precio" => 35, "imagen" => "tiramisu.jpg"]
      ];

      foreach ($postres as $p) {
        echo '<div class="bg-white rounded-lg shadow-md p-6 text-center">';
        echo '<img src="Imagenes/' . $p["imagen"] . '" alt="' . $p["nombre"] . '" class="w-full max-h-64 object-contain rounded-md mb-4">';
        echo '<h3 class="text-xl font-semibold text-orange-700">' . $p["nombre"] . '</h3>';
        echo '<p class="text-gray-600 mb-2">Precio: $' . number_format($p["precio"], 2) . '</p>';
        echo '<form method="post">';
        echo '<input type="hidden" name="nombre" value="' . $p["nombre"] . '">';
        echo '<input type="hidden" name="precio" value="' . $p["precio"] . '">';
        echo '<button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 px-4 rounded shadow">Añadir al carrito</button>';
        echo '</form>';
        echo '</div>';
      }
      ?>
    </div>

    <!-- Navegación -->
    <div class="text-center mt-10 space-x-4">
      <a href="carrito.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">
        🛒 Ver Carrito
      </a>
      <a href="index.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">
        ← Volver al Inicio
      </a>
    </div>
  </main>

  <footer class="footer-small">&copy; Restaurante Delicias – ¡Sabores que enamoran!</footer>
</body>
</html>