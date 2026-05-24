<?php
// ============================================
//  XOCHIQUE — contacto.php
//  Formulario de contacto con validación PHP
// ============================================

session_start();
require_once 'db.php';

$errores  = [];
$exito    = false;
$valores  = ['nombre' => '', 'email' => '', 'asunto' => '', 'mensaje' => ''];

$asuntos_validos = [
    'Pregunta sobre un producto',
    'Pedido personalizado',
    'Colaboración',
    'Prensa',
    'Otro'
];

// ──────────────────────────────
//  PROCESAR FORMULARIO
// ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Sanitización
    $nombre  = htmlspecialchars(trim($_POST['nombre']  ?? ''), ENT_QUOTES, 'UTF-8');
    $email   = filter_var(trim($_POST['email']   ?? ''), FILTER_SANITIZE_EMAIL);
    $asunto  = htmlspecialchars(trim($_POST['asunto']  ?? ''), ENT_QUOTES, 'UTF-8');
    $mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''), ENT_QUOTES, 'UTF-8');

    // 2. Validación
    if (empty($nombre) || strlen($nombre) < 2) {
        $errores['nombre'] = 'Ingresa tu nombre completo.';
    } elseif (strlen($nombre) > 100) {
        $errores['nombre'] = 'El nombre es demasiado largo.';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Ingresa un correo electrónico válido.';
    }

    if (!in_array($asunto, $asuntos_validos)) {
        $errores['asunto'] = 'Selecciona un asunto válido.';
    }

    if (empty($mensaje) || strlen($mensaje) < 10) {
        $errores['mensaje'] = 'El mensaje debe tener al menos 10 caracteres.';
    } elseif (strlen($mensaje) > 2000) {
        $errores['mensaje'] = 'El mensaje no puede superar los 2,000 caracteres.';
    }

    // 3. Guardar si no hay errores
    if (empty($errores)) {
        try {
            $pdo  = conectarDB();
            $stmt = $pdo->prepare(
                'INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje)
                 VALUES (:nombre, :email, :asunto, :mensaje)'
            );
            $stmt->execute([
                ':nombre'  => $nombre,
                ':email'   => $email,
                ':asunto'  => $asunto,
                ':mensaje' => $mensaje,
            ]);
            $exito = true;
        } catch (PDOException $e) {
            error_log('Error al guardar mensaje: ' . $e->getMessage());
            $errores['general'] = 'Hubo un problema al enviar tu mensaje. Intenta de nuevo.';
        }
    } else {
        // Conservar valores para repoblar el formulario
        $valores = compact('nombre', 'email', 'asunto', 'mensaje');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contacto — XOCHIQUE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Escríbenos. Sin bots, sin respuestas automáticas. XOCHIQUE responde en 24-48 horas hábiles.">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500;1,700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="contacto.css">
</head>
<body>

  <div class="page-transition" id="pageTransition"></div>

  <!-- Navbar -->
  <header class="navbar dark-nav">
    <a href="index.html" class="navbar-logo">XOCHIQUE</a>
    <nav>
      <a href="index.html">Inicio</a>
      <a href="historia.html">Historia</a>
      <a href="coleccion.html">Colección</a>
      <a href="contacto.php">Contacto</a>
      <a href="login.php">Mi cuenta</a>
      <a href="#" class="navbar-cart" aria-label="Carrito">✦<span class="cart-count">0</span></a>
    </nav>
  </header>

  <!-- Page Hero -->
  <div class="page-hero" data-title="HOLA">
    <span class="section-label reveal">Estamos aquí</span>
    <h1 class="reveal delay-1">Hablemos</h1>
    <p class="reveal delay-2">Cada mensaje lo leemos nosotros. Sin bots, sin respuestas automáticas.</p>
  </div>

  <!-- Contacto -->
  <section class="contact-section">

    <!-- Info -->
    <div class="contact-info reveal-left">
      <span class="section-label">Encuéntranos</span>
      <h2>¿Tienes una<br>pregunta, idea<br>o propuesta?</h2>
      <p>Nos interesa saber de ti. Tanto si buscas una pieza específica, quieres colaborar o simplemente quieres conocer más sobre el proceso.</p>

      <div class="contact-data">
        <div class="contact-data-item">
          <span class="contact-data-label">Email</span>
          <span class="contact-data-value">hola@xochique.mx</span>
        </div>
        <div class="contact-data-item">
          <span class="contact-data-label">Ubicación</span>
          <span class="contact-data-value">Ciudad de México, México</span>
        </div>
        <div class="contact-data-item">
          <span class="contact-data-label">Respuesta promedio</span>
          <span class="contact-data-value">24 — 48 horas hábiles</span>
        </div>
        <div class="contact-data-item">
          <span class="contact-data-label">Redes sociales</span>
          <span class="contact-data-value">@xochique.mx</span>
        </div>
      </div>
    </div>

    <!-- Formulario -->
    <div class="reveal-right">
      <div class="contact-form">

        <?php if ($exito): ?>
          <!-- ÉXITO -->
          <div class="form-success visible">
            <h3>Mensaje enviado ✦</h3>
            <p>Gracias por escribirnos, <?= htmlspecialchars($nombre) ?>.<br>Te responderemos pronto.</p>
          </div>

        <?php else: ?>
          <!-- FORMULARIO -->
          <?php if (!empty($errores['general'])): ?>
            <div class="form-error-general"><?= $errores['general'] ?></div>
          <?php endif; ?>

          <form method="POST" action="contacto.php" novalidate>

            <div class="form-group <?= isset($errores['nombre']) ? 'has-error' : '' ?>">
              <label for="nombre">Nombre</label>
              <input type="text" id="nombre" name="nombre"
                placeholder="Tu nombre completo"
                value="<?= htmlspecialchars($valores['nombre']) ?>"
                required maxlength="100">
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
                required>
              <div class="form-line"></div>
              <?php if (isset($errores['email'])): ?>
                <span class="form-error-msg"><?= $errores['email'] ?></span>
              <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errores['asunto']) ? 'has-error' : '' ?>">
              <label for="asunto">Asunto</label>
              <select id="asunto" name="asunto" required>
                <option value="" disabled <?= empty($valores['asunto']) ? 'selected' : '' ?>>Selecciona un tema</option>
                <?php foreach ($asuntos_validos as $op): ?>
                  <option value="<?= $op ?>" <?= $valores['asunto'] === $op ? 'selected' : '' ?>>
                    <?= $op ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="form-line"></div>
              <?php if (isset($errores['asunto'])): ?>
                <span class="form-error-msg"><?= $errores['asunto'] ?></span>
              <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errores['mensaje']) ? 'has-error' : '' ?>">
              <label for="mensaje">Mensaje</label>
              <textarea id="mensaje" name="mensaje"
                placeholder="Cuéntanos en qué te podemos ayudar..."
                required maxlength="2000"><?= htmlspecialchars($valores['mensaje']) ?></textarea>
              <div class="form-line"></div>
              <?php if (isset($errores['mensaje'])): ?>
                <span class="form-error-msg"><?= $errores['mensaje'] ?></span>
              <?php endif; ?>
            </div>

            <button type="submit" class="form-submit magnetic-btn">Enviar mensaje</button>

          </form>
        <?php endif; ?>

      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section style="padding: 80px 8%; background: var(--color-surface);">
    <div style="max-width: 780px; margin: 0 auto;">
      <span class="section-label reveal">Preguntas frecuentes</span>
      <h2 class="reveal delay-1" style="font-family: var(--font-display); font-size: clamp(1.8rem, 3vw, 2.5rem); color: var(--color-primary); margin: 12px 0 48px;">Las más comunes</h2>

      <div class="faq-item reveal" style="padding: 28px 0; border-bottom: 1px solid rgba(90,62,43,0.12);">
        <h4 style="font-family: var(--font-display); font-size: 1.1rem; color: var(--color-dark); margin-bottom: 10px;">¿Hacen envíos fuera de México?</h4>
        <p style="font-size: 13px; line-height: 1.9; color: var(--color-muted);">Por el momento solo hacemos envíos dentro de la República Mexicana. Si estás fuera, escríbenos y buscamos una solución.</p>
      </div>

      <div class="faq-item reveal delay-1" style="padding: 28px 0; border-bottom: 1px solid rgba(90,62,43,0.12);">
        <h4 style="font-family: var(--font-display); font-size: 1.1rem; color: var(--color-dark); margin-bottom: 10px;">¿Puedo pedir una pieza personalizada?</h4>
        <p style="font-size: 13px; line-height: 1.9; color: var(--color-muted);">Sí, seleccionamos ciertos proyectos según temporada. El proceso toma entre 3 y 6 semanas.</p>
      </div>

      <div class="faq-item reveal delay-2" style="padding: 28px 0; border-bottom: 1px solid rgba(90,62,43,0.12);">
        <h4 style="font-family: var(--font-display); font-size: 1.1rem; color: var(--color-dark); margin-bottom: 10px;">¿Las tallas son estándar?</h4>
        <p style="font-size: 13px; line-height: 1.9; color: var(--color-muted);">Nuestras piezas tienen cortes amplios. Incluimos una guía de medidas en cada producto.</p>
      </div>

      <div class="faq-item reveal delay-3" style="padding: 28px 0;">
        <h4 style="font-family: var(--font-display); font-size: 1.1rem; color: var(--color-dark); margin-bottom: 10px;">¿Aceptan devoluciones?</h4>
        <p style="font-size: 13px; line-height: 1.9; color: var(--color-muted);">Aceptamos cambios en los primeros 15 días si la prenda no ha sido usada y conserva su etiqueta.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="footer-logo-wrap"><span class="footer-logo-name">XOCHIQUE</span></div>
        <p>Moda contemporánea con alma mexicana.</p>
        <div class="footer-social">
          <a href="#" class="social-btn">ig</a>
          <a href="#" class="social-btn">fb</a>
          <a href="#" class="social-btn">tt</a>
        </div>
      </div>
      <div class="footer-links">
        <h4>Navegación</h4>
        <a href="index.html">Inicio</a>
        <a href="historia.html">Historia</a>
        <a href="coleccion.html">Colección</a>
        <a href="contacto.php">Contacto</a>
      </div>
      <div class="footer-links">
        <h4>Contacto</h4>
        <p>hola@xochique.mx</p>
        <p>Ciudad de México</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 XOCHIQUE — Todos los derechos reservados</p>
      <p>Diseño con raíz</p>
    </div>
  </footer>

  <script src="script.js"></script>
  <script>
    // Page transitions
    (function(){
      const overlay = document.getElementById('pageTransition');
      if (!overlay) return;
      overlay.classList.add('leaving');
      setTimeout(() => overlay.classList.remove('leaving'), 600);
      document.querySelectorAll('a[href]').forEach(link => {
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('http') || href.startsWith('mailto')) return;
        link.addEventListener('click', e => {
          e.preventDefault();
          overlay.classList.add('entering');
          setTimeout(() => { window.location.href = href; }, 500);
        });
      });
    })();

    // Magnetic buttons
    document.querySelectorAll('.magnetic-btn').forEach(btn => {
      btn.addEventListener('mousemove', e => {
        const r = btn.getBoundingClientRect();
        const x = e.clientX - r.left - r.width / 2;
        const y = e.clientY - r.top - r.height / 2;
        btn.style.transform = `translate(${x * 0.18}px, ${y * 0.18}px)`;
      });
      btn.addEventListener('mouseleave', () => { btn.style.transform = ''; });
    });

    // Reveal observer
    const obs = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('active'); obs.unobserve(e.target); } });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => obs.observe(el));

    // Validación JS del cliente (complementa la de PHP)
    const form = document.querySelector('.contact-form form');
    if (form) {
      form.addEventListener('submit', e => {
        let ok = true;
        form.querySelectorAll('[required]').forEach(field => {
          if (!field.value.trim()) {
            field.closest('.form-group')?.classList.add('has-error');
            ok = false;
          } else {
            field.closest('.form-group')?.classList.remove('has-error');
          }
        });
        if (!ok) e.preventDefault();
      });
    }
  </script>
</body>
</html>
