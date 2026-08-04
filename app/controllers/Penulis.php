<?php

/**
 * Class Penulis
 * Controller untuk mengelola modul Master Data Penulis Buku.
 * Menangani proses CRUD (Create, Read, Update, Delete) penulis.
 */
class Penulis extends Controller
{
    private object $penulisModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware: Pastikan hanya user yang sudah login yang bisa mengakses modul ini
        AuthMiddleware::check();

        // Middleware: Batasi hak akses, hanya Super Admin, Admin, dan Petugas yang boleh mengelola referensi buku
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        // Instansiasi model yang dibutuhkan
        $this->penulisModel = $this->model('PenulisModel');
        $this->authModel = $this->model('AuthModel'); // Untuk mencatat log aktivitas
    }

    /**
     * Menampilkan halaman utama daftar penulis
     * URL: http://domain.com/penulis
     *
     * @return void
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Master Penulis | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'penulis',
            'penulis'    => $this->penulisModel->getAllPenulis()
        ];

        // Memuat komponen UI
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('penulis/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses penambahan data penulis baru
     * URL: http://domain.com/penulis/tambah
     *
     * @return void
     */
    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('penulis');
            }

            // 2. Sanitasi Input
            $data = [
                'nama_penulis' => Security::sanitizeInput($_POST['nama_penulis'] ?? ''),
                'email'        => Security::sanitizeInput($_POST['email'] ?? ''),
                'biografi'     => Security::sanitizeInput($_POST['biografi'] ?? '')
            ];

            // 3. Validasi Form Kosong (Hanya nama yang wajib, sisanya opsional)
            if (empty($data['nama_penulis'])) {
                Flasher::setFlash('Nama penulis wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('penulis');
            }

            // 4. Proses Insert ke Database
            if ($this->penulisModel->tambahDataPenulis($data) > 0) {
                // Catat log aktivitas
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menambahkan penulis baru: ' . $data['nama_penulis'], 'Master Penulis');
                
                Flasher::setFlash('Data penulis berhasil', 'ditambahkan.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Data penulis gagal', 'ditambahkan.', 'error', 'Gagal');
            }

            $this->redirect('penulis');
        } else {
            // Jika bukan request POST, kembalikan ke halaman index
            $this->redirect('penulis');
        }
    }

    /**
     * Memproses pembaruan data penulis
     * URL: http://domain.com/penulis/ubah
     *
     * @return void
     */
    public function ubah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('penulis');
            }

            // 2. Sanitasi Input
            $data = [
                'id'           => (int) Security::sanitizeInput($_POST['id'] ?? 0),
                'nama_penulis' => Security::sanitizeInput($_POST['nama_penulis'] ?? ''),
                'email'        => Security::sanitizeInput($_POST['email'] ?? ''),
                'biografi'     => Security::sanitizeInput($_POST['biografi'] ?? '')
            ];

            // 3. Validasi ID dan Form Kosong
            if ($data['id'] === 0 || empty($data['nama_penulis'])) {
                Flasher::setFlash('Data tidak lengkap atau tidak valid.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('penulis');
            }

            // 4. Proses Update ke Database
            if ($this->penulisModel->ubahDataPenulis($data) > 0) {
                // Catat log aktivitas
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Mengubah data penulis: ' . $data['nama_penulis'], 'Master Penulis');
                
                Flasher::setFlash('Data penulis berhasil', 'diubah.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Tidak ada data penulis yang', 'diubah.', 'info', 'Informasi');
            }

            $this->redirect('penulis');
        } else {
            $this->redirect('penulis');
        }
    }

    /**
     * Memproses penghapusan data penulis (Soft Delete)
     * URL: http://domain.com/penulis/hapus/1
     *
     * @param string|int $id ID penulis yang akan dihapus
     * @return void
     */
    public function hapus($id = null): void
    {
        if ($id === null) {
            $this->redirect('penulis');
        }

        $id = (int) Security::sanitizeInput((string)$id);

        // 1. Cek apakah penulis ada di database
        $penulis = $this->penulisModel->getPenulisById($id);
        if (!$penulis) {
            Flasher::setFlash('Data penulis tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('penulis');
        }

        // 2. Proteksi: Cek apakah penulis sedang digunakan oleh data Buku
        if ($this->penulisModel->isPenulisTerpakai($id)) {
            Flasher::setFlash('Penulis <b>' . $penulis['nama_penulis'] . '</b> tidak bisa dihapus karena karyanya masih terdaftar pada data Buku.', 'Ditolak', 'warning', 'Peringatan');
            $this->redirect('penulis');
        }

        // 3. Proses Delete (Soft Delete)
        if ($this->penulisModel->hapusDataPenulis($id) > 0) {
            // Catat log aktivitas
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus penulis: ' . $penulis['nama_penulis'], 'Master Penulis');
            
            Flasher::setFlash('Data penulis berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data penulis gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('penulis');
    }
}