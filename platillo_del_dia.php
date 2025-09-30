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
    $mensaje = "🍛 <strong>$nombre</strong> añadido al carrito.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Platillo del Día - Restaurante Delicias</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .header-bar {
      background-color: #e67e22;
      color: white;
      text-align: center;
      padding: 25px 0;
      margin-bottom: 30px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .logo-container {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 10px;
    }
    .logo-small {
      width: 80px;
      height: auto;
      margin-right: 15px;
    }
    .eslogan {
      font-style: italic;
      font-size: 1.2rem;
      margin-top: 10px;
      opacity: 0.9;
    }
    .success {
      background-color: #d4edda;
      color: #155724;
      padding: 15px;
      border-radius: 4px;
      margin-bottom: 20px;
      text-align: center;
      border-left: 4px solid #28a745;
    }
    .footer-small {
      background-color: #e67e22;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      font-size: 0.9rem;
    }
    .dish-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .dish-image {
      height: 600px;
      object-fit: cover;
      width: 100%;
      border-radius: 8px;
    }
  </style>
</head>
<body class="bg-orange-50 text-gray-800">
  <header class="header-bar">
    <div class="logo-container">
      <img src="Imagenes/logo_restaurante.png" alt="Logo del restaurante" class="logo-small">
      <div>
        <h1 class="text-3xl font-bold">Restaurante Delicias</h1>
        <p class="eslogan">¡Sabores que enamoran!</p>
        <p class="eslogan">¡Elige tu favorito y añádelo al carrito!</p>
      </div>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-6">
    <h2 class="text-3xl font-bold text-center text-orange-700 mb-8">Platillo del Día</h2>

    <?php if (!empty($mensaje)): ?>
      <div class="success"><?= $mensaje ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-lg p-6 max-w-2xl mx-auto dish-card">
      <img id="dish-image" class="dish-image mb-4" src="" alt="Imagen del platillo">
      <h3 class="day-title text-xl font-semibold text-orange-600 mb-2" id="day-title">Cargando...</h3>
      <h4 class="dish-name text-2xl font-bold text-gray-800 mb-3" id="dish-name">Cargando...</h4>
      <p class="dish-description text-gray-600 mb-4" id="dish-description">Cargando...</p>
      <p class="dish-price text-xl font-bold text-orange-600 mb-4" id="dish-price">Cargando...</p>

      <form method="POST" action="" id="add-to-cart-form">
        <input type="hidden" name="nombre" id="nombre" value="">
        <input type="hidden" name="precio" id="precio" value="">
        <button type="submit" class="add-to-cart bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 px-6 rounded shadow w-full">
          Añadir al carrito
        </button>
      </form>
    </div>

    <div class="text-center mt-10 space-x-4">
      <a href="carrito.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">🛒 Ver Carrito</a>
      <a href="index.php" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded shadow">← Volver al Inicio</a>
    </div>
  </main>

  <footer class="footer-small">&copy; Restaurante Delicias</footer>

  <script>
    const menuSemanal = [
      {
        dia: "Lunes",
        platillo: "Tinga de res",
        descripcion: "Carne deshebrada en salsa de jitomate con chipotle, servida con tostadas o arroz.",
        imagen: "Imagenes/tinga_de_res.png",
        precio: 135.00
      },
      {
        dia: "Martes",
        platillo: "Sopa de tortilla",
        descripcion: "Caldo con tiras de tortilla frita, chile pasilla, aguacate, queso y crema.",
        imagen: "Imagenes/Sopa_de_tortilla.png",
        precio: 110.00
      },
      {
        dia: "Miércoles",
        platillo: "Enchiladas verdes de pollo",
        descripcion: "Tortillas rellenas de pollo bañadas en salsa verde, con crema, queso y cebolla.",
        imagen: "Imagenes/Enchiladas_verdes.png",
        precio: 130.00
      },
      {
        dia: "Jueves",
        platillo: "Pastel azteca",
        descripcion: "Capas de tortilla, pollo, rajas de chile poblano, crema y queso gratinado.",
        imagen: "Imagenes/Pastel_azteca.png",
        precio: 1200.00
      },
      {
        dia: "Viernes",
        platillo: "Pozole rojo",
        descripcion: "Caldo de maíz con carne de cerdo, acompañado de lechuga, rábano, cebolla y orégano.",
        imagen: "Imagenes/Pozole.png",
        precio: 135.00
      },
      {
        dia: "Sábado",
        platillo: "Tacos dorados de pollo",
        descripcion: "Tortillas rellenas de pollo, fritas y acompañadas de crema, queso y salsa.",
        imagen: "Imagenes/Tacos_dorados.png",
        precio: 110.00
      },
      {
        dia: "Domingo",
        platillo: "Menudo estilo norteño",
        descripcion: "Caldo espeso de pancita de res con chile rojo, servido con orégano, cebolla y limón.",
        imagen: "Imagenes/Menudo.png",
        precio: 140.00
      }
    ];

    const fecha = new Date();
    let diaNumero = fecha.getDay();
    diaNumero = diaNumero === 0 ? 6 : diaNumero - 1;
    const platilloDelDia = menuSemanal[diaNumero];

    document.getElementById('day-title').textContent = platilloDelDia.dia;
    document.getElementById('dish-name').textContent = platilloDelDia.platillo;
    document.getElementById('dish-description').textContent = platilloDelDia.descripcion;
    document.getElementById('dish-price').textContent = `Precio: $${platilloDelDia.precio.toFixed(2)}`;
    document.getElementById('nombre').value = platilloDelDia.platillo;
    document.getElementById('precio').value = platilloDelDia.precio;

    const dishImage = document.getElementById('dish-image');
    if (platilloDelDia.imagen) {
      dishImage.src = platilloDelDia.imagen;
      dishImage.alt = platilloDelDia.platillo;
      dishImage.style.display = 'block';
    } else {
      dishImage.style.display = 'none';
    }
  </script>
</body>
</html>
``