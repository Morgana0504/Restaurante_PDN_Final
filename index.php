<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurante Delicias</title>
  <link rel="stylesheet" href="estilos.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Open+Sans&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-orange-50 text-gray-800">
  <!-- Encabezado principal -->
  <header class="encabezado">
    <div class="header-left">
      <img src="Imagenes/logo_restaurante.png" alt="Logo del restaurante" class="logo">
    </div>

    <div class="header-center">
      <h1>Restaurante Delicias</h1>
      <p class="eslogan">¡Sabores que enamoran!</p>
    </div>

    <div class="header-right">
      <p>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?> (<?= htmlspecialchars($_SESSION['correo']) ?>)</p>
      <a class="btn-logout" href="logout.php">Cerrar sesión</a>
    </div>
  </header>

  <!-- Información institucional -->
  <section class="info-grid">
    <div class="horario">
      <h2>🕒 Horarios</h2>
      <p>Lunes a Sábado: 09:00 - 22:00<br>Domingo: 11:00 - 20:00</p>
    </div>
    <div class="ubicacion">
      <h2>📍 Ubicación</h2>
      <p>Calle Sabor #123, Pinal de Amoles, QRO</p>
    </div>
  </section>

  <!-- Galería de categorías -->
  <main class="main-content">
    <section class="gallery">
      <div class="item">
        <a href="platillo_del_dia.php">
          <img src="Imagenes/Pozole.jpg" alt="Platillos deliciosos">
          <div class="caption">Platillos del Día</div>
        </a>
      </div>
      <div class="item">
        <a href="tradicional.php">
          <img src="Imagenes/Tradicional.jpg" alt="Comida tradicional">
          <div class="caption">Comida Tradicional</div>
        </a>
      </div>
      <div class="item">
        <a href="postres.php">
          <img src="Imagenes/postres.jpg" alt="Postres de otro mundo" style="cursor:pointer;">
          <div class="caption">Menú de Postres</div>
        </a>
      </div>
      <div class="item">
        <a href="bebidas.php">
          <img src="Imagenes/Bebida.jpg" alt="Bebidas a tu gusto">
          <div class="caption">Menú de Bebidas</div>
        </a>
      </div>
    </section>

    <!-- Menú inferior -->
    <div class="menu-bar">
      <a href="index.php"><i class="fas fa-home"></i> Principal</a>
      <a href="pedidos.php"><i class="fas fa-receipt"></i> Pedidos</a>
    </div>
  </main>

  <!-- Footer -->
  <footer class="footer">&copy; Restaurante Delicias</footer>
</body>
</html>