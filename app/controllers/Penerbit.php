<?php

/**
 * Class Penerbit
 * Controller untuk mengelola modul Master Data Penerbit Buku.
 * Menangani proses CRUD (Create, Read, Update, Delete) penerbit.
 */
class Penerbit extends Controller
{
    private object $penerbitModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware: Proteksi login
        AuthMiddleware::check();

        // Middleware: Batasi hak akses
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        // Instansiasi model
        $this->penerbitModel = $this->model('PenerbitModel');
        $this->authModel = $this->model('AuthModel');
    }

    /**
     * Menampilkan halaman utama daftar penerbit
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Master Penerbit | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'penerbit',
            'penerbit'   => $this->penerbitModel->getAllPenerbit()
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('penerbit/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses penambahan data penerbit baru
     */
    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('penerbit');
            }

            // Sanitasi Input
            $data = [
                'nama_penerbit' => Security::sanitizeInput($_POST['nama_penerbit'] ?? ''),
                'alamat'        => Security::sanitizeInput($_POST['alamat'] ?? ''),
                'telepon'       => Security::sanitizeInput($_POST['telepon'] ?? ''),
                'email'         => Security::sanitizeInput($_POST['email'] ?? '')
            ];

            // Validasi Form Kosong (Hanya nama yang wajib)
            if (empty($data['nama_penerbit'])) {
                Flasher::setFlash('Nama penerbit wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('penerbit');
            }

            // Proses Insert
            if ($this->penerbitModel->tambahDataPenerbit($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menambahkan penerbit: ' . $data['nama_penerbit'], 'Master Penerbit');
                Flasher::setFlash('Data penerbit berhasil', 'ditambahkan.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Data penerbit gagal', 'ditambahkan.', 'error', 'Gagal');
            }

            $this->redirect('penerbit');
        } else {
            $this->redirect('penerbit');
        }
    }

    /**
     * Memproses pembaruan data penerbit
     */
    public function ubah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Verifikasi CSRF Token
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('penerbit');
            }

            // Sanitasi Input
            $data = [
                'id'            => (int) Security::sanitizeInput($_POST['id'] ?? 0),
                'nama_penerbit' => Security::sanitizeInput($_POST['nama_penerbit'] ?? ''),
                'alamat'        => Security::sanitizeInput($_POST['alamat'] ?? ''),
                'telepon'       => Security::sanitizeInput($_POST['telepon'] ?? ''),
                'email'         => Security::sanitizeInput($_POST['email'] ?? '')
            ];

            // Validasi
            if ($data['id'] === 0 || empty($data['nama_penerbit'])) {
                Flasher::setFlash('Data tidak lengkap atau tidak valid.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('penerbit');
            }

            // Proses Update
            if ($this->penerbitModel->ubahDataPenerbit($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Mengubah data penerbit: ' . $data['nama_penerbit'], 'Master Penerbit');
                Flasher::setFlash('Data penerbit berhasil', 'diubah.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Tidak ada data penerbit yang', 'diubah.', 'info', 'Informasi');
            }

            $this->redirect('penerbit');
        } else {
            $this->redirect('penerbit');
        }
    }

    /**
     * Memproses penghapusan data penerbit (Soft Delete)
     */
    public function hapus($id = null): void
    {
        if ($id === null) $this->redirect('penerbit');

        $id = (int) Security::sanitizeInput((string)$id);
        $penerbit = $this->penerbitModel->getPenerbitById($id);
        
        if (!$penerbit) {
            Flasher::setFlash('Data penerbit tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('penerbit');
        }

        // Proteksi Constraint Relasi
        if ($this->penerbitModel->isPenerbitTerpakai($id)) {
            Flasher::setFlash('Penerbit <b>' . $penerbit['nama_penerbit'] . '</b> tidak bisa dihapus karena masih terkait dengan data Buku.', 'Ditolak', 'warning', 'Peringatan');
            $this->redirect('penerbit');
        }

        // Proses Delete
        if ($this->penerbitModel->hapusDataPenerbit($id) > 0) {
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus penerbit: ' . $penerbit['nama_penerbit'], 'Master Penerbit');
            Flasher::setFlash('Data penerbit berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data penerbit gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('penerbit');
    }
}