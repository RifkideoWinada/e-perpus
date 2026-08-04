<?php
// Tampilkan error ke layar browser agar tidak blank putih
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/config/Config.php';

echo "Mencoba koneksi ke database: " . DB_NAME . "...<br>";

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    echo "Koneksi database BERHASIL!<br><br>";
} catch (Exception $e) {
    die("<b>KONEKSI GAGAL:</b> " . $e->getMessage() . "<br>Pastikan MySQL menyala dan password root benar.");
}

// Data akun
$username = 'admin';
$password_mentah = 'admin123';
$nama = 'Administrator';
$role = 'Super Admin';
$hash = password_hash($password_mentah, PASSWORD_DEFAULT);

// Sesuaikan nama tabel jika bukan 'users' (misal: 'tb_users' atau 'pengguna')
$nama_tabel = 'users'; 

try {
    $cek = $conn->query("SELECT * FROM $nama_tabel WHERE username = '$username'");
    
    if ($cek->num_rows > 0) {
        echo "Akun 'admin' sudah ada! <a href='" . BASEURL . "'>Klik di sini untuk Login</a>";
    } else {
        $sql = "INSERT INTO $nama_tabel (username, password, nama_lengkap, role) VALUES ('$username', '$hash', '$nama', '$role')";
        if ($conn->query($sql) === TRUE) {
            echo "<b>SUKSES!</b> Akun berhasil dibuat.<br>";
            echo "Username: <b>admin</b><br>";
            echo "Password: <b>admin123</b><br>";
            echo "<a href='" . BASEURL . "'>Klik di sini untuk Login</a>";
        }
    }
} catch (Exception $e) {
    echo "<b>ERROR DATABASE:</b> " . $e->getMessage() . "<br>Cek apakah nama tabel 'users' dan nama kolomnya sudah benar di database.";
}