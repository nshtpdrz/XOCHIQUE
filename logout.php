<?php
// ============================================
//  XOCHIQUE — logout.php
//  Cerrar sesión de forma segura
// ============================================

session_start();

// 1. Vaciar el arreglo de la sesión
$_SESSION = [];

// 2. Destruir la cookie de la sesión en el navegador (muy importante por seguridad)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destruir la sesión en el servidor
session_destroy();

// 4. Redirigir al usuario al login (o al index)
header('Location: login.php');
exit;
?>