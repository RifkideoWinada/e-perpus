<?php
// Memulai Session
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// Mendefinisikan APP_PATH
define('APP_PATH', __DIR__);

// --- PASTIKAN BARIS INI ADA UNTUK MEMUAT CONFIG ---
require_once __DIR__ . '/config/Config.php';

// Memuat Helpers
require_once __DIR__ . '/helpers/Flasher.php';
require_once __DIR__ . '/helpers/Security.php';
require_once __DIR__ . '/helpers/Formatter.php';

// Autoloader untuk Core dan Middleware
spl_autoload_register(function ($className) {
    $coreFile = __DIR__ . '/core/' . $className . '.php';
    $middlewareFile = __DIR__ . '/middleware/' . $className . '.php';
    
    if (file_exists($coreFile)) {
        require_once $coreFile;
    } elseif (file_exists($middlewareFile)) {
        require_once $middlewareFile;
    }
});