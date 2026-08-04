<?php

/**
 * Class Database
 * Menangani koneksi ke database menggunakan PDO
 */
class Database
{
    // Konfigurasi Database
    private string $host = 'localhost';
    private string $db_name = 'db_perpustakaan';
    private string $username = 'root';
    private string $password = '';
    
    // Properti untuk menyimpan instance koneksi PDO
    private ?PDO $conn = null;

    /**
     * Membuat dan mengembalikan koneksi database PDO
     *
     * @return PDO
     */
    public function getConnection(): PDO
    {
        // Jika koneksi sudah ada, kembalikan koneksi tersebut (Singleton pattern logic)
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            // Data Source Name
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            // Konfigurasi PDO untuk keamanan dan performa
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Melemparkan exception jika terjadi error SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Mengembalikan data sebagai array asosiatif
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Menonaktifkan emulasi prepared statement (Penting untuk mencegah SQL Injection)
                PDO::ATTR_PERSISTENT         => true                    // Menggunakan persistent connection untuk performa yang lebih baik
            ];

            // Membuat instance PDO baru
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $exception) {
            // Menangkap dan menampilkan pesan error jika koneksi gagal
            // Dalam environment production, sebaiknya error ini dicatat di file log, bukan ditampilkan ke layar
            die("Koneksi Database Gagal: " . $exception->getMessage());
        }

        return $this->conn;
    }
}