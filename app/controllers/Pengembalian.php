<?php

/**
 * Class Pengembalian
 * Controller untuk mengelola modul Pengembalian Buku (Sirkulasi Masuk).
 */
class Pengembalian extends Controller
{
    private object $peminjamanModel;
    private object $bukuModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware Proteksi
        AuthMiddleware::check();
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        // Instansiasi model
        $this->peminjamanModel = $this->model('PeminjamanModel');
        $this->bukuModel = $this->model('BukuModel');
        $this->authModel = $this->model('AuthModel');

        // Update status terlambat secara otomatis saat menu ini diakses
        $this->peminjamanModel->updateStatusTerlambatOtomatis();
    }

    /**
     * Menampilkan daftar transaksi yang masih aktif (belum dikembalikan).
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Transaksi Pengembalian | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'pengembalian',
            // Hanya mengambil transaksi dengan status 'Dipinjam' atau 'Terlambat'
            'peminjaman' => $this->peminjamanModel->getPeminjamanAktif() 
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('pengembalian/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Menampilkan form proses pengembalian buku (kalkulasi denda dll).
     *
     * @param string|int|null $id ID Transaksi
     */
    public function proses($id = null): void
    {
        if ($id === null) {
            $this->redirect('pengembalian');
        }

        $id = (int) Security::sanitizeInput((string)$id);
        $transaksi = $this->peminjamanModel->getPeminjamanById($id);

        // Jika transaksi tidak ditemukan atau sudah dikembalikan
        if (!$transaksi || $transaksi['status'] === 'Dikembalikan') {
            Flasher::setFlash('Data transaksi tidak valid atau buku sudah dikembalikan.', 'Gagal', 'error', 'Error');
            $this->redirect('pengembalian');
        }

        $data = [
            'judul'      => 'Proses Pengembalian | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'pengembalian',
            'transaksi'  => $transaksi,
            // Tarif denda per hari (Bisa diambil dari database pengaturan sistem jika ada)
            'tarif_denda'=> 1000 
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('pengembalian/proses', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses data pengembalian dari form.
     */
    public function simpan(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('pengembalian');
            }

            $id_transaksi = (int) ($_POST['id'] ?? 0);
            $buku_id      = (int) ($_POST['buku_id'] ?? 0);
            
            $data = [
                'id'                   => $id_transaksi,
                'tanggal_kembali'      => Security::sanitizeInput($_POST['tanggal_kembali'] ?? date('Y-m-d')),
                'denda'                => (int) str_replace(['Rp', '.', ' '], '', $_POST['denda'] ?? '0'),
                'kondisi_buku_kembali' => Security::sanitizeInput($_POST['kondisi_buku_kembali'] ?? 'Baik')
            ];

            if ($data['id'] === 0 || $buku_id === 0) {
                Flasher::setFlash('Data transaksi tidak valid.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('pengembalian');
            }

            // Proses Update ke Database
            if ($this->peminjamanModel->prosesPengembalian($data) > 0) {
                
                // Kembalikan Stok Buku (tambah 1)
                $this->bukuModel->updateStok($buku_id, 1, 'tambah');
                
                // Catat Log
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Memproses pengembalian buku (Trx: ' . $_POST['kode_transaksi'] . ')', 'Sirkulasi');
                
                Flasher::setFlash('Pengembalian buku berhasil', 'diproses.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Pengembalian buku gagal', 'diproses.', 'error', 'Gagal');
            }

            $this->redirect('pengembalian');
        } else {
            $this->redirect('pengembalian');
        }
    }
}