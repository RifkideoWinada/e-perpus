<?php

/**
 * Class Rak
 * Controller untuk mengelola modul Master Data Lokasi Rak Buku.
 * Menangani proses CRUD (Create, Read, Update, Delete) lokasi rak.
 */
class Rak extends Controller
{
    private object $rakModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware: Pastikan hanya user yang sudah login yang bisa mengakses modul ini
        AuthMiddleware::check();

        // Middleware: Batasi hak akses, hanya Super Admin, Admin, dan Petugas yang boleh mengelola referensi buku
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        // Instansiasi model yang dibutuhkan
        $this->rakModel = $this->model('RakModel');
        $this->authModel = $this->model('AuthModel'); // Untuk mencatat log aktivitas
    }

    /**
     * Menampilkan halaman utama daftar rak
     * URL: http://domain.com/rak
     *
     * @return void
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Master Lokasi Rak | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'rak',
            'rak'        => $this->rakModel->getAllRak()
        ];

        // Memuat komponen UI
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('rak/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses penambahan data rak baru
     * URL: http://domain.com/rak/tambah
     *
     * @return void
     */
    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('rak');
            }

            // 2. Sanitasi Input
            $data = [
                'nama_rak' => Security::sanitizeInput($_POST['nama_rak'] ?? ''),
                'lokasi'   => Security::sanitizeInput($_POST['lokasi'] ?? '')
            ];

            // 3. Validasi Form Kosong
            if (empty($data['nama_rak']) || empty($data['lokasi'])) {
                Flasher::setFlash('Semua kolom wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('rak');
            }

            // 4. Proses Insert ke Database
            if ($this->rakModel->tambahDataRak($data) > 0) {
                // Catat log aktivitas
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menambahkan rak baru: ' . $data['nama_rak'], 'Master Rak');
                
                Flasher::setFlash('Data rak berhasil', 'ditambahkan.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Data rak gagal', 'ditambahkan.', 'error', 'Gagal');
            }

            $this->redirect('rak');
        } else {
            // Jika bukan request POST, kembalikan ke halaman index
            $this->redirect('rak');
        }
    }

    /**
     * Memproses pembaruan data rak
     * URL: http://domain.com/rak/ubah
     *
     * @return void
     */
    public function ubah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('rak');
            }

            // 2. Sanitasi Input
            $data = [
                'id'       => (int) Security::sanitizeInput($_POST['id'] ?? 0),
                'nama_rak' => Security::sanitizeInput($_POST['nama_rak'] ?? ''),
                'lokasi'   => Security::sanitizeInput($_POST['lokasi'] ?? '')
            ];

            // 3. Validasi ID dan Form Kosong
            if ($data['id'] === 0 || empty($data['nama_rak']) || empty($data['lokasi'])) {
                Flasher::setFlash('Data tidak lengkap atau tidak valid.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('rak');
            }

            // 4. Proses Update ke Database
            if ($this->rakModel->ubahDataRak($data) > 0) {
                // Catat log aktivitas
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Mengubah data rak: ' . $data['nama_rak'], 'Master Rak');
                
                Flasher::setFlash('Data rak berhasil', 'diubah.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Tidak ada data rak yang', 'diubah.', 'info', 'Informasi');
            }

            $this->redirect('rak');
        } else {
            $this->redirect('rak');
        }
    }

    /**
     * Memproses penghapusan data rak (Soft Delete)
     * URL: http://domain.com/rak/hapus/1
     *
     * @param string|int $id ID rak yang akan dihapus
     * @return void
     */
    public function hapus($id = null): void
    {
        if ($id === null) {
            $this->redirect('rak');
        }

        $id = (int) Security::sanitizeInput((string)$id);

        // 1. Cek apakah rak ada di database
        $rak = $this->rakModel->getRakById($id);
        if (!$rak) {
            Flasher::setFlash('Data rak tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('rak');
        }

        // 2. Proteksi: Cek apakah rak sedang digunakan oleh data Buku
        if ($this->rakModel->isRakTerpakai($id)) {
            Flasher::setFlash('Rak <b>' . $rak['nama_rak'] . '</b> tidak bisa dihapus karena masih ada buku yang ditempatkan di rak tersebut.', 'Ditolak', 'warning', 'Peringatan');
            $this->redirect('rak');
        }

        // 3. Proses Delete (Soft Delete)
        if ($this->rakModel->hapusDataRak($id) > 0) {
            // Catat log aktivitas
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus rak: ' . $rak['nama_rak'], 'Master Rak');
            
            Flasher::setFlash('Data rak berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data rak gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('rak');
    }
}