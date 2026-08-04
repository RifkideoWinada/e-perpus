<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Jika mengakses file fisik (css, js, gambar), biarkan diload langsung
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// --- KUNCI PENYELESAIAN (Simulasi .htaccess) ---
// Memasukkan path URL ke dalam $_GET['url'] agar terbaca oleh App.php MVC
if ($uri !== '/') {
    $_GET['url'] = ltrim($uri, '/');
}
// ------------------------------------------------

// Muat file inisialisasi aplikasi
require_once __DIR__ . '/../app/init.php';

$app = new App();