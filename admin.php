<?php
// ============================================
//  XOCHIQUE — admin.php
//  Panel de administración
//  Solo accesible con rol 'admin'
// ============================================

session_start();
require_once 'db.php';

// Protección: solo admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Cerrar sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Marcar mensaje como leído
if (isset($_GET['leer']) && is_numeric($_GET['leer'])) {
    $pdo = conectarDB();
    $stmt = $pdo->prepare('UPDATE mensajes_contacto SET leido = 1 WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['leer']]);
    header('Location: admin.php');
    exit;
}

// Eliminar mensaje
if (isset($_GET['eliminar']) && is_numeric($_GET['eliminar'])) {
    $pdo = conectarDB();
    $stmt = $pdo->prepare('DELETE FROM mensajes_contacto WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['eliminar']]);
    header('Location: admin.php');
    exit;
}

$pdo = conectarDB();

// Obtener stats
$totalUsuarios  = $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$totalMensajes  = $pdo->query('SELECT COUNT(*) FROM mensajes_contacto')->fetchColumn();
$mensajesNuevos = $pdo->query('SELECT COUNT(*) FROM mensajes_contacto WHERE leido = 0')->fetchColumn();

// Obtener mensajes
$mensajes = $pdo->query(
    'SELECT * FROM mensajes_contacto ORDER BY leido ASC, creado_en DESC LIMIT 50'
)->fetchAll();

// Obtener usuarios recientes
$usuarios = $pdo->query(
    'SELECT id, nombre, email, rol, creado_en FROM usuarios ORDER BY creado_en DESC LIMIT 20'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Admin — XOCHIQUE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500;1,700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="admin-logo">XOCHIQUE</div>
    <div class="admin-user">
      <div class="admin-user-avatar"><?= strtoupper(substr($_SESSION['usuario_nombre'], 0, 1)) ?></div>
      <div>
        <div class="admin-user-name"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></div>
        <div class="admin-user-role">Administrador</div>
      </div>
    </div>
    <nav class="admin-nav">
      <a href="#mensajes" class="admin-nav-link active">
        <span>✉</span> Mensajes
        <?php if ($mensajesNuevos > 0): ?>
          <span class="admin-badge"><?= $mensajesNuevos ?></span>
        <?php endif; ?>
      </a>
      <a href="#usuarios" class="admin-nav-link">
        <span>◈</span> Usuarios
      </a>
      <a href="index.html" class="admin-nav-link">
        <span>✦</span> Ver sitio
      </a>
      <a href="admin.php?logout=1" class="admin-nav-link admin-logout">
        <span>→</span> Salir
      </a>
    </nav>
  </aside>

  <!-- Main -->
  <main class="admin-main">

    <!-- Header -->
    <div class="admin-header">
      <div>
        <span class="section-label">Panel de control</span>
        <h1>Dashboard</h1>
      </div>
    </div>

    <!-- Stats cards -->
    <div class="admin-stats">
      <div class="admin-stat-card">
        <div class="stat-value"><?= $totalUsuarios ?></div>
        <div class="stat-label">Usuarios registrados</div>
      </div>
      <div class="admin-stat-card">
        <div class="stat-value"><?= $totalMensajes ?></div>
        <div class="stat-label">Mensajes recibidos</div>
      </div>
      <div class="admin-stat-card accent">
        <div class="stat-value"><?= $mensajesNuevos ?></div>
        <div class="stat-label">Mensajes sin leer</div>
      </div>
    </div>

    <!-- Mensajes -->
    <section class="admin-section" id="mensajes">
      <h2>Mensajes de contacto</h2>

      <?php if (empty($mensajes)): ?>
        <p class="admin-empty">No hay mensajes todavía.</p>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Asunto</th>
                <th>Mensaje</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($mensajes as $msg): ?>
                <tr class="<?= $msg['leido'] ? '' : 'row-nuevo' ?>">
                  <td><?= htmlspecialchars($msg['nombre']) ?></td>
                  <td><a href="mailto:<?= htmlspecialchars($msg['email']) ?>"><?= htmlspecialchars($msg['email']) ?></a></td>
                  <td><?= htmlspecialchars($msg['asunto']) ?></td>
                  <td class="msg-preview" title="<?= htmlspecialchars($msg['mensaje']) ?>">
                    <?= htmlspecialchars(mb_substr($msg['mensaje'], 0, 60)) ?>...
                  </td>
                  <td><?= date('d/m/Y H:i', strtotime($msg['creado_en'])) ?></td>
                  <td>
                    <?php if ($msg['leido']): ?>
                      <span class="badge-leido">Leído</span>
                    <?php else: ?>
                      <span class="badge-nuevo">Nuevo</span>
                    <?php endif; ?>
                  </td>
                  <td class="admin-actions">
                    <?php if (!$msg['leido']): ?>
                      <a href="admin.php?leer=<?= $msg['id'] ?>" class="btn-action btn-leer">✓</a>
                    <?php endif; ?>
                    <a href="admin.php?eliminar=<?= $msg['id'] ?>"
                       class="btn-action btn-eliminar"
                       onclick="return confirm('¿Eliminar este mensaje?')">✕</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <!-- Usuarios -->
    <section class="admin-section" id="usuarios">
      <h2>Usuarios registrados</h2>

      <?php if (empty($usuarios)): ?>
        <p class="admin-empty">No hay usuarios todavía.</p>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Registrado</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($usuarios as $u): ?>
                <tr>
                  <td><?= $u['id'] ?></td>
                  <td><?= htmlspecialchars($u['nombre']) ?></td>
                  <td><?= htmlspecialchars($u['email']) ?></td>
                  <td>
                    <?php if ($u['rol'] === 'admin'): ?>
                      <span class="badge-admin">Admin</span>
                    <?php else: ?>
                      <span class="badge-cliente">Cliente</span>
                    <?php endif; ?>
                  </td>
                  <td><?= date('d/m/Y', strtotime($u['creado_en'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

  </main>

</body>
</html>
