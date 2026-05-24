<?php
// ============================================
//  XOCHIQUE — db.php
//  Conexión a la base de datos
//  Incluir con: require_once 'db.php';
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Usuario de XAMPP por defecto
define('DB_PASS', '');           // Contraseña vacía en XAMPP por defecto
define('DB_NAME', 'xochique_db');
define('DB_CHARSET', 'utf8mb4');

function conectarDB(): PDO {
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
    } catch (PDOException $e) {
        // En producción nunca mostrar el error real
        error_log('Error de conexión DB: ' . $e->getMessage());
        die(json_encode(['error' => 'Error de conexión con la base de datos.']));
    }

    return $pdo;
}
