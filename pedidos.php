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
  <title>Pedidos - Restaurante Delicias</title>
  <link rel="stylesheet" href="estilos.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<header class="bg-orange-600 text-white py-6 shadow-md">
  <div class="flex flex-col items-center justify-center space-y-4">
    <img src="Imagenes/logo_restaurante.png" alt="Logo del restaurante" class="w-24 h-24 rounded-full shadow-lg">
    <h1 class="text-4xl font-bold text-center">Restaurante Delicias</h1>
  </div>
</header>

<main class="relative min-h-screen bg-orange-50 flex flex-col items-center justify-center px-4 py-10 space-y-10">
  <!-- Mosaico decorativo -->
  <div class="absolute inset-0 z-0 grid grid-cols-3 gap-4 opacity-30 pointer-events-none">
    <img src="Imagenes/p10pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 1">
    <img src="Imagenes/p2pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 2">
    <img src="Imagenes/p9pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 3">
    <img src="Imagenes/p3pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 4">
    <img src="Imagenes/bbpedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 5">
    <img src="Imagenes/Bebida.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 6">
    <img src="Imagenes/p4pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 7">
    <img src="Imagenes/p5pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 8">
    <img src="Imagenes/p6pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 9">
    <img src="Imagenes/p7pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 10">
    <img src="Imagenes/p8pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 11">
    <img src="Imagenes/p1pedido.jpg" class="w-full h-32 object-cover rounded-lg shadow-md" alt="Platillo 12">
  </div>

  <!-- Formulario de pedido -->
  <section class="relative z-10 bg-white rounded-xl shadow-xl p-8 w-full max-w-md">
<h2 class="text-xl font-semibold text-orange-700 mb-6 text-center">🧾 Hacer Pedido</h2>
  <form action="confirmar_pedido.php" method="POST" class="space-y-6">
    <input type="text" name="nombre" placeholder="Nombre" required class="input">
    <input type="date" name="fecha" required class="input">
    <input type="time" name="hora" required class="input">


    <select name="entrega" id="entrega" onchange="mostrarDireccion()" required class="input">
      <option value="">Tipo de entrega</option>
      <option value="fisica">Recoger en restaurante</option>
      <option value="domicilio">Entrega a domicilio</option>
    </select>

    <div id="direccionCampo" style="display:none;">
      <input type="text" name="direccion" placeholder="Dirección" class="input">
    </div>

    <select name="pago" id="pago" onchange="mostrarPago()" required class="input">
      <option value="">Método de pago</option>
      <option value="fisico">Pago físico</option>
      <option value="digital">Pago con tarjeta</option>
    </select>

    <div id="tarjetaCampo" style="display:none;">
      <input type="text" name="tarjeta" maxlength="16" placeholder="Número de tarjeta" class="input">
      <input type="text" id="cvv" maxlength="4" placeholder="CVV" class="input">
      <input type="text" id="vigencia" maxlength="5" placeholder="Vigencia (MM/AA)" class="input">
    </div>

    <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 px-6 rounded shadow transition duration-300">
  Confirmar pedido
</button>

  </form>

  <script>
    function mostrarDireccion() {
      document.getElementById("direccionCampo").style.display =
        document.getElementById("entrega").value === "domicilio" ? "block" : "none";
    }
    function mostrarPago() {
      document.getElementById("tarjetaCampo").style.display =
        document.getElementById("pago").value === "digital" ? "block" : "none";
    }
  </script>
  </section>

  <!-- Botones de navegación -->
  <div class="relative z-10 flex justify-center space-x-4">
    <a href="index.php" class="bg-orange-600 text-white px-4 py-2 rounded shadow hover:bg-orange-700"><i class="fas fa-home"></i> Principal</a>
    <a href="menu.php" class="bg-orange-600 text-white px-4 py-2 rounded shadow hover:bg-orange-700"><i class="fas fa-utensils"></i> Menú</a>
    <a href="pedidos.php" class="bg-orange-600 text-white px-4 py-2 rounded shadow hover:bg-orange-700"><i class="fas fa-receipt"></i> Pedidos</a>
  </div>
</main>

<footer class="footer text-center py-4 text-gray-600">&copy; Restaurante Delicias</footer>
</body>
</html>