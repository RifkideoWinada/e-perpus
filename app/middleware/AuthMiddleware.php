<?php

/**
 * Class AuthMiddleware
 * Bertugas sebagai Middleware untuk memfilter request sebelum diproses oleh Controller.
 * Mengatur hak akses pengguna berdasarkan status login dan role (Peran).
 */
class AuthMiddleware
{
    /**
     * Memastikan pengguna sudah login.
     * Jika belum login, arahkan pengguna kembali ke halaman login dengan pesan error.
     * Fungsi ini dipanggil di awal constructor Controller yang membutuhkan proteksi.
     *
     * @return void
     */
    public static function check(): void
    {
        // Pastikan session sudah berjalan
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Cek apakah session 'user_id' tidak ada (berarti belum login)
        if (!isset($_SESSION['user_id'])) {
            // Set notifikasi menggunakan Flasher
            Flasher::setFlash('Silakan login terlebih dahulu untuk mengakses halaman tersebut.', 'Gagal', 'error', 'Akses Ditolak');
            
            // Redirect ke halaman login
            header('Location: ' . BASEURL . '/auth/index');
            exit;
        }
    }

    /**
     * Memastikan pengguna belum login (sebagai Guest).
     * Biasanya digunakan untuk melindungi halaman Login (Auth/index), 
     * agar user yang sudah dalam keadaan login tidak bisa kembali ke halaman login 
     * tanpa melakukan logout terlebih dahulu.
     *
     * @return void
     */
    public static function guest(): void
    {
        // Pastikan session sudah berjalan
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Cek apakah session 'user_id' sudah ada (berarti sedang login)
        if (isset($_SESSION['user_id'])) {
            // Redirect langsung ke dashboard tanpa pesan
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }
    }

    /**
     * Memastikan pengguna yang login memiliki Role (hak akses) tertentu.
     * Digunakan untuk membatasi akses pada modul-modul spesifik.
     * 
     * @param array $allowedRoles Array yang berisi daftar nama role yang diizinkan (contoh: ['Super Admin', 'Admin'])
     * @return void
     */
    public static function role(array $allowedRoles): void
    {
        // Pertama, pastikan user sudah login
        self::check();

        // Ambil data role user dari session (pastikan sudah diset saat proses login)
        $userRole = $_SESSION['user_role'] ?? '';

        // Jika role user saat ini TIDAK ADA di dalam daftar role yang diizinkan
        if (!in_array($userRole, $allowedRoles, true)) {
            // Set notifikasi peringatan
            Flasher::setFlash('Anda tidak memiliki hak akses (role) untuk masuk ke halaman tersebut.', 'Dilarang', 'warning', 'Akses Terbatas');
            
            // Redirect ke halaman sebelumnya (HTTP_REFERER) jika ada, jika tidak kembalikan ke dashboard
            if (isset($_SERVER['HTTP_REFERER'])) {
                header('Location: ' . $_SERVER['HTTP_REFERER']);
            } else {
                header('Location: ' . BASEURL . '/dashboard');
            }
            exit;
        }
    }
}