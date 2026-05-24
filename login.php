<?php
// ============================================
//  XOCHIQUE — login.php
//  Login con sesiones PHP y bcrypt
// ============================================

session_start();
require_once 'db.php';

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario_id'])) {
    header('Location: coleccion.html');
    exit;
}

$errores = [];
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var(trim($_POST['email']    ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $email_val = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

    // Validar campos
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Ingresa un correo válido.';
    }
    if (empty($password)) {
        $errores['password'] = 'Ingresa tu contraseña.';
    }

    if (empty($errores)) {
        try {
            $pdo  = conectarDB();
            $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($password, $usuario['password'])) {
                // Login exitoso
                session_regenerate_id(true);
                $_SESSION['usuario_id']  = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol']    = $usuario['rol'];

                if ($usuario['rol'] === 'admin') {
                    header('Location: admin.php');
                } else {
                    header('Location: coleccion.html');
                }
                exit;
            } else {
                $errores['general'] = 'Correo o contraseña incorrectos.';
            }
        } catch (PDOException $e) {
            error_log('Error login: ' . $e->getMessage());
            $errores['general'] = 'Error del servidor. Intenta de nuevo.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar sesión — XOCHIQUE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500;1,700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="auth.css">
</head>
<body>

  <div class="page-transition" id="pageTransition"></div>

  <header class="navbar dark-nav">
    <a href="index.html" class="navbar-logo">XOCHIQUE</a>
    <nav>
      <a href="index.html">Inicio</a>
      <a href="coleccion.html">Colección</a>
      <a href="contacto.php">Contacto</a>
    </nav>
  </header>

  <div class="auth-wrapper">

    <!-- Panel decorativo -->
    <div class="auth-panel">
      <div class="auth-panel-content">
        <div class="auth-brand">XOCHIQUE</div>
        <p class="auth-panel-tagline">Memoria · Raíz · Florecimiento</p>
        <div class="auth-flor" aria-hidden="true">
          <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g opacity="0.25">
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(0 60 60)"/>
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(45 60 60)"/>
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(90 60 60)"/>
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(135 60 60)"/>
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(180 60 60)"/>
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(225 60 60)"/>
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(270 60 60)"/>
              <ellipse cx="60" cy="30" rx="8" ry="22" fill="white" transform="rotate(315 60 60)"/>
              <circle cx="60" cy="60" r="10" fill="white"/>
            </g>
          </svg>
        </div>
      </div>
    </div>

    <!-- Formulario -->
    <div class="auth-form-wrap">
      <div class="auth-form">
        <span class="section-label">Bienvenida de vuelta</span>
        <h1>Iniciar sesión</h1>
        <p class="auth-sub">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>

        <?php if (!empty($errores['general'])): ?>
          <div class="auth-error"><?= $errores['general'] ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>

          <div class="form-group <?= isset($errores['email']) ? 'has-error' : '' ?>">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email"
              placeholder="tu@correo.com"
              value="<?= htmlspecialchars($email_val) ?>"
              required autocomplete="email">
            <div class="form-line"></div>
            <?php if (isset($errores['email'])): ?>
              <span class="form-error-msg"><?= $errores['email'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errores['password']) ? 'has-error' : '' ?>">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password"
              placeholder="••••••••"
              required autocomplete="current-password">
            <div class="form-line"></div>
            <?php if (isset($errores['password'])): ?>
              <span class="form-error-msg"><?= $errores['password'] ?></span>
            <?php endif; ?>
          </div>

          <button type="submit" class="form-submit magnetic-btn">Entrar</button>

        </form>
      </div>
    </div>

  </div>

  <script src="auth.js"></script>
</body>
</html>
