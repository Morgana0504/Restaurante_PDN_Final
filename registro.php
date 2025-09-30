<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
include "conexion.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $pass    = trim($_POST['pass'] ?? '');
    $pass2   = trim($_POST['pass2'] ?? '');

    if ($usuario === "" || $correo === "" || $pass === "" || $pass2 === "") {
        $error = "⚠️ Rellena todos los campos.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "⚠️ El correo no es válido.";
    } elseif ($pass !== $pass2) {
        $error = "❌ Las contraseñas no coinciden.";
    } else {
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario=? OR correo=?");
        $stmt->bind_param("ss", $usuario, $correo);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $error = "⚠️ El usuario o correo ya existe.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt2 = $conexion->prepare("INSERT INTO usuarios (usuario, correo, contraseña) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $usuario, $correo, $hash);
            if ($stmt2->execute()) {
                $success = "✅ Registro exitoso. <a href='login.php'>Inicia sesión</a>";
            } else {
                $error = "❌ Error al registrar usuario.";
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro - Restaurante Delicias</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header class="header-bar">
    <img src="Imagenes/logo_restaurante.png" alt="logo" class="logo-small">
    <h1>Restaurante Delicias</h1>
  </header>

  <main class="centered">
    <div class="card">
      <h2>Registro</h2>
      <?php if($error): ?><div class="mensaje"><?=htmlspecialchars($error)?></div><?php endif; ?>
      <?php if($success): ?><div class="success"><?=$success?></div><?php endif; ?>
      <form method="post" action="">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="password" name="pass" placeholder="Contraseña" required>
        <input type="password" name="pass2" placeholder="Repetir Contraseña" required>
        <button type="submit">Registrar</button>
      </form>
      <p><a href="login.php">Volver al inicio de sesión</a></p>
    </div>
  </main>

  <footer class="footer-small">&copy; Restaurante Delicias</footer>
</body>
</html>
