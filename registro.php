<?php
// ============================================
//  XOCHIQUE — registro.php
//  Registro de usuario con validación PHP
// ============================================

session_start();
require_once 'db.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: coleccion.html');
    exit;
}

$errores = [];
$valores = ['nombre' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = htmlspecialchars(trim($_POST['nombre']   ?? ''), ENT_QUOTES, 'UTF-8');
    $email    = filter_var(trim($_POST['email']    ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmar'] ?? '';

    $valores = ['nombre' => $nombre, 'email' => htmlspecialchars($email)];

    // Validaciones
    if (empty($nombre) || strlen($nombre) < 2) {
        $errores['nombre'] = 'Ingresa tu nombre completo.';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Ingresa un correo electrónico válido.';
    }

    if (strlen($password) < 8) {
        $errores['password'] = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errores['password'] = 'Debe incluir al menos una mayúscula y un número.';
    }

    if ($password !== $confirm) {
        $errores['confirmar'] = 'Las contraseñas no coinciden.';
    }

    if (empty($errores)) {
        try {
            $pdo = conectarDB();

            // Verificar si el email ya existe
            $check = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
            $check->execute([':email' => $email]);

            if ($check->fetch()) {
                $errores['email'] = 'Este correo ya está registrado.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $stmt = $pdo->prepare(
                    'INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)'
                );
                $stmt->execute([
                    ':nombre'   => $nombre,
                    ':email'    => $email,
                    ':password' => $hash,
                ]);

                // Auto-login tras registro
                session_regenerate_id(true);
                $_SESSION['usuario_id']     = $pdo->lastInsertId();
                $_SESSION['usuario_nombre'] = $nombre;
                $_SESSION['usuario_rol']    = 'cliente';

                header('Location: coleccion.html');
                exit;
            }
        } catch (PDOException $e) {
            error_log('Error registro: ' . $e->getMessage());
            $errores['general'] = 'Error del servidor. Intenta de nuevo.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear cuenta — XOCHIQUE</title>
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

    <div class="auth-form-wrap">
      <div class="auth-form">
        <span class="section-label">Nueva cuenta</span>
        <h1>Únete</h1>
        <p class="auth-sub">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>

        <?php if (!empty($errores['general'])): ?>
          <div class="auth-error"><?= $errores['general'] ?></div>
        <?php endif; ?>

        <form method="POST" action="registro.php" novalidate>

          <div class="form-group <?= isset($errores['nombre']) ? 'has-error' : '' ?>">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre"
              placeholder="Tu nombre"
              value="<?= htmlspecialchars($valores['nombre']) ?>"
              required maxlength="100" autocomplete="name">
            <div class="form-line"></div>
            <?php if (isset($errores['nombre'])): ?>
              <span class="form-error-msg"><?= $errores['nombre'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errores['email']) ? 'has-error' : '' ?>">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email"
              placeholder="tu@correo.com"
              value="<?= htmlspecialchars($valores['email']) ?>"
              required autocomplete="email">
            <div class="form-line"></div>
            <?php if (isset($errores['email'])): ?>
              <span class="form-error-msg"><?= $errores['email'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errores['password']) ? 'has-error' : '' ?>">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password"
              placeholder="Mínimo 8 caracteres, 1 mayúscula y 1 número"
              required autocomplete="new-password">
            <div class="form-line"></div>
            <div class="password-strength" id="passStrength"></div>
            <?php if (isset($errores['password'])): ?>
              <span class="form-error-msg"><?= $errores['password'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errores['confirmar']) ? 'has-error' : '' ?>">
            <label for="confirmar">Confirmar contraseña</label>
            <input type="password" id="confirmar" name="confirmar"
              placeholder="Repite tu contraseña"
              required autocomplete="new-password">
            <div class="form-line"></div>
            <?php if (isset($errores['confirmar'])): ?>
              <span class="form-error-msg"><?= $errores['confirmar'] ?></span>
            <?php endif; ?>
          </div>

          <button type="submit" class="form-submit magnetic-btn">Crear cuenta</button>

        </form>
      </div>
    </div>

  </div>

  <script src="auth.js"></script>
</body>
</html>
