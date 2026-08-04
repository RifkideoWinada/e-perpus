<?php

/**
 * Class Kategori
 * Controller untuk mengelola modul Master Data Kategori Buku.
 * Menangani proses CRUD (Create, Read, Update, Delete) kategori.
 */
class Kategori extends Controller
{
    private object $kategoriModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware: Pastikan hanya user yang sudah login yang bisa mengakses modul ini
        AuthMiddleware::check();

        // Middleware: Batasi hak akses, hanya Super Admin, Admin, dan Petugas yang boleh mengelola referensi buku
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        // Instansiasi model yang dibutuhkan
        $this->kategoriModel = $this->model('KategoriModel');
        $this->authModel = $this->model('AuthModel'); // Untuk mencatat log aktivitas
    }

    /**
     * Menampilkan halaman utama daftar kategori
     * URL: http://domain.com/kategori
     *
     * @return void
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Master Kategori Buku | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'kategori',
            'kategori'   => $this->kategoriModel->getAllKategori()
        ];

        // Memuat komponen UI
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('kategori/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses penambahan data kategori baru
     * URL: http://domain.com/kategori/tambah
     *
     * @return void
     */
    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('kategori');
            }

            // 2. Sanitasi Input
            $data = [
                'nama_kategori' => Security::sanitizeInput($_POST['nama_kategori'] ?? ''),
                'kode_kategori' => strtoupper(Security::sanitizeInput($_POST['kode_kategori'] ?? ''))
            ];

            // 3. Validasi Form Kosong
            if (empty($data['nama_kategori']) || empty($data['kode_kategori'])) {
                Flasher::setFlash('Semua kolom wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('kategori');
            }

            // 4. Cek Duplikasi Kode Kategori
            if ($this->kategoriModel->isKodeExist($data['kode_kategori'])) {
                Flasher::setFlash('Kode Kategori <b>' . $data['kode_kategori'] . '</b> sudah digunakan.', 'Gagal', 'error', 'Duplikasi Data');
                $this->redirect('kategori');
            }

            // 5. Proses Insert ke Database
            if ($this->kategoriModel->tambahDataKategori($data) > 0) {
                // Catat log aktivitas
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menambahkan kategori baru: ' . $data['nama_kategori'], 'Master Kategori');
                
                Flasher::setFlash('Data kategori berhasil', 'ditambahkan.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Data kategori gagal', 'ditambahkan.', 'error', 'Gagal');
            }

            $this->redirect('kategori');
        } else {
            // Jika bukan request POST (misal akses langsung via URL), kembalikan ke index
            $this->redirect('kategori');
        }
    }

    /**
     * Memproses pembaruan data kategori
     * URL: http://domain.com/kategori/ubah
     *
     * @return void
     */
    public function ubah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('kategori');
            }

            // 2. Sanitasi Input
            $data = [
                'id'            => (int) Security::sanitizeInput($_POST['id'] ?? 0),
                'nama_kategori' => Security::sanitizeInput($_POST['nama_kategori'] ?? ''),
                'kode_kategori' => strtoupper(Security::sanitizeInput($_POST['kode_kategori'] ?? ''))
            ];

            // 3. Validasi ID dan Form Kosong
            if ($data['id'] === 0 || empty($data['nama_kategori']) || empty($data['kode_kategori'])) {
                Flasher::setFlash('Data tidak lengkap atau tidak valid.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('kategori');
            }

            // 4. Cek Duplikasi Kode Kategori (abaikan ID yang sedang diubah)
            if ($this->kategoriModel->isKodeExist($data['kode_kategori'], $data['id'])) {
                Flasher::setFlash('Kode Kategori <b>' . $data['kode_kategori'] . '</b> sudah digunakan oleh kategori lain.', 'Gagal', 'error', 'Duplikasi Data');
                $this->redirect('kategori');
            }

            // 5. Proses Update ke Database
            if ($this->kategoriModel->ubahDataKategori($data) > 0) {
                // Catat log aktivitas
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Mengubah data kategori: ' . $data['nama_kategori'], 'Master Kategori');
                
                Flasher::setFlash('Data kategori berhasil', 'diubah.', 'success', 'Berhasil');
            } else {
                // Jika tidak ada data yang diubah (misal user menekan simpan tanpa mengubah apapun)
                Flasher::setFlash('Tidak ada data kategori yang', 'diubah.', 'info', 'Informasi');
            }

            $this->redirect('kategori');
        } else {
            $this->redirect('kategori');
        }
    }

    /**
     * Memproses penghapusan data kategori (Soft Delete)
     * URL: http://domain.com/kategori/hapus/1
     *
     * @param string|int $id ID kategori yang akan dihapus (dikirim via URL)
     * @return void
     */
    public function hapus($id = null): void
    {
        if ($id === null) {
            $this->redirect('kategori');
        }

        $id = (int) Security::sanitizeInput((string)$id);

        // 1. Cek apakah kategori ada di database
        $kategori = $this->kategoriModel->getKategoriById($id);
        if (!$kategori) {
            Flasher::setFlash('Data kategori tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('kategori');
        }

        // 2. Proteksi: Cek apakah kategori sedang digunakan oleh data Buku
        if ($this->kategoriModel->isKategoriTerpakai($id)) {
            Flasher::setFlash('Kategori <b>' . $kategori['nama_kategori'] . '</b> tidak bisa dihapus karena masih digunakan pada data Buku.', 'Ditolak', 'warning', 'Peringatan');
            $this->redirect('kategori');
        }

        // 3. Proses Delete (Soft Delete)
        if ($this->kategoriModel->hapusDataKategori($id) > 0) {
            // Catat log aktivitas
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus kategori: ' . $kategori['nama_kategori'], 'Master Kategori');
            
            Flasher::setFlash('Data kategori berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data kategori gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('kategori');
    }
}