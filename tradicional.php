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
    $mensaje = "🍲 <strong>$nombre</strong> añadido al carrito.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Tradicional - SHAMMP</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 text-gray-800">

<header class="header-bar">
    <div class="logo-container">
        <img src="Imagenes/logo_restaurante.png" alt="Logo SHAMMP" class="logo-small">
    </div>
    <h1>Menú Tradicional</h1>
    <p class="eslogan">¡Elige tu comida favorita y añádela al carrito!</p>
</header>

<main class="max-w-6xl mx-auto px-4 py-10">
    <?php if($mensaje): ?>
        <div class="success mb-6"><?= $mensaje ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php
    $guisos = [
        ["nombre"=>"Caldo de res", "precio"=>145, "imagen"=>"caldo de res.png"],
        ["nombre"=>"Caldo de pollo", "precio"=>160, "imagen"=>"caldo de pollo.png"],
        ["nombre"=>"Birria", "precio"=>155, "imagen"=>"birria.png"],
        ["nombre"=>"Tinga de Pollo", "precio"=>110, "imagen"=>"tinga.png"],
        ["nombre"=>"Mole Verde", "precio"=>130, "imagen"=>"pollo verde.png"],
        ["nombre"=>"Enchiladas Queretanas", "precio"=>125, "imagen"=>"enchiladas queretanas.jpeg"],
        ["nombre"=>"Rajas con Crema", "precio"=>95, "imagen"=>"rajas con crema.png"],
        ["nombre"=>"Chicharrón en Salsa Verde", "precio"=>105, "imagen"=>"chicharron en salsa verde.png"],
        ["nombre"=>"Enchiladas Suizas", "precio"=>80, "imagen"=>"enchiladas suizas.png"]
    ];

    foreach($guisos as $g) {
        echo '<div class="bg-white rounded-lg shadow-md p-6 text-center">';
        echo '<img src="Imagenes/' . $g["imagen"] . '" alt="' . $g["nombre"] . '" class="w-full max-h-64 object-contain rounded-md mb-4">';
        echo '<h3 class="text-xl font-semibold text-green-700">' . $g["nombre"] . '</h3>';
        echo '<p class="text-gray-600 mb-2">Precio: $' . number_format($g["precio"], 2) . '</p>';
        echo '<form method="post">';
        echo '<input type="hidden" name="nombre" value="' . $g["nombre"] . '">';
        echo '<input type="hidden" name="precio" value="' . $g["precio"] . '">';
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

<footer class="footer-small">&copy; SHAMMP – ¡El sabor Queretano en cada bocado! 🍲</footer>
</body>
</html>