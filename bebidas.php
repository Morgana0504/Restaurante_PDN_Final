<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST["nombre"];
    $precio = (float) $_POST["precio"];
    $_SESSION["carrito"][] = ["nombre" => $nombre, "precio" => $precio];
    $mensaje = "🥤 <strong>$nombre</strong> añadido al carrito.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú de Bebidas - SHAMMP</title>
  <link rel="stylesheet" href="estilos.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 text-gray-800">

<header class="header-bar">
  <div class="logo-container">
    <img src="Imagenes/logo_restaurante.png" alt="Logo SHAMMP" class="logo-small">
  </div>
  <h1>Menú de Bebidas 🥤</h1>
  <p class="eslogan">¡Elige tu bebida favorita y añádela al carrito!</p>
</header>

<main class="max-w-6xl mx-auto px-4 py-10">
  <?php if($mensaje): ?>
    <div class="success mb-6"><?= $mensaje ?></div>
  <?php endif; ?>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php
    $bebidas = [
        ["nombre"=>"Agua de Jamaica", "precio"=>25, "imagen"=>"agua_jamaica.jpg"],
        ["nombre"=>"Agua de Horchata", "precio"=>25, "imagen"=>"agua_horchata.jpg"],
        ["nombre"=>"Agua de Tamarindo", "precio"=>25, "imagen"=>"agua_tamarindo.jpg"],
        ["nombre"=>"Agua de Limón con Chía", "precio"=>30, "imagen"=>"agua_limon_chia.jpg"],
        ["nombre"=>"Café de Olla", "precio"=>20, "imagen"=>"cafe_olla.jpg"],
        ["nombre"=>"Chocolate Caliente", "precio"=>35, "imagen"=>"chocolate_caliente.jpg"],
        ["nombre"=>"Champurrado", "precio"=>40, "imagen"=>"champurrado.jpg"],
        ["nombre"=>"Limonada Natural", "precio"=>30, "imagen"=>"limonada_natural.jpg"],
        ["nombre"=>"Naranjada", "precio"=>30, "imagen"=>"naranjada.jpg"],
        ["nombre"=>"Refresco en lata", "precio"=>25, "imagen"=>"refresco_lata.jpg"],
        ["nombre"=>"Agua mineral con limón", "precio"=>28, "imagen"=>"agua_mineral.jpg"],
        ["nombre"=>"Coca de vidrio", "precio"=>30, "imagen"=>"coca_vidrio.jpg"],
        ["nombre"=>"Michelada", "precio"=>70, "imagen"=>"michelada.jpg"],
        ["nombre"=>"Piña Colada sin alcohol", "precio"=>60, "imagen"=>"pina_colada.jpg"],
        ["nombre"=>"Clericot (sin alcohol)", "precio"=>55, "imagen"=>"clericot.jpg"]
    ];

    foreach($bebidas as $b) {
        echo '<div class="bg-white rounded-lg shadow-md p-6 text-center">';
        echo '<img src="Imagenes/' . $b["imagen"] . '" alt="' . $b["nombre"] . '" class="w-full max-h-64 object-contain rounded-md mb-4">';
        echo '<h3 class="text-xl font-semibold text-green-700">' . $b["nombre"] . '</h3>';
        echo '<p class="text-gray-600 mb-2">Precio: $' . number_format($b["precio"],2) . '</p>';
        echo '<form method="post">';
        echo '<input type="hidden" name="nombre" value="' . $b["nombre"] . '">';
        echo '<input type="hidden" name="precio" value="' . $b["precio"] . '">';
        echo '<button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded shadow">Añadir al carrito</button>';
        echo '</form>';
        echo '</div>';
    }
    ?>
  </div>

  <div class="text-center mt-10 space-x-4">
    <a href="carrito.php" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded shadow">🛒 Ver Carrito</a>
    <a href="index.php" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded shadow">← Volver al Inicio</a>
  </div>
</main>

<footer class="footer-small">&copy; SHAMMP – ¡Bebidas que refrescan! 🌿</footer>
</body>
</html>