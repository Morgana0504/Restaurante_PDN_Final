<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
include "conexion.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuarioCorreo = trim($_POST['usuarioCorreo'] ?? '');
    $pass = trim($_POST['pass'] ?? '');

    if ($usuarioCorreo === "" || $pass === "") {
        $error = "⚠️ Rellena usuario/correo y contraseña.";
    } else {
        $stmt = $conexion->prepare("SELECT id, usuario, correo, contraseña FROM usuarios WHERE usuario=? OR correo=? LIMIT 1");
        $stmt->bind_param("ss", $usuarioCorreo, $usuarioCorreo);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
            $row = $res->fetch_assoc();
            if (password_verify($pass, $row['contraseña'])) {
                $_SESSION['usuario'] = $row['usuario'];
                $_SESSION['correo']  = $row['correo'];
                $_SESSION['usuario_id'] = $row['id'];
                header("Location: index.php");
                exit;
            } else {
                $error = "❌ Contraseña incorrecta.";
            }
        } else {
            $error = "❌ Usuario o correo no encontrado.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login - Restaurante Delicias</title>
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
      <h2>Iniciar Sesión</h2>
      <?php if($error): ?><div class="mensaje"><?=htmlspecialchars($error)?></div><?php endif; ?>
      <form method="post" action="">
        <input type="text" name="usuarioCorreo" placeholder="Usuario o Correo" required>
        <input type="password" name="pass" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
      </form>
      <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
  </main>

  <footer class="footer-small">&copy; Restaurante Delicias</footer>
</body>
</html>
