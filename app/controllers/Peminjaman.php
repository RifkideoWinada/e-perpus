<?php

/**
 * Class Peminjaman
 * Controller untuk mengelola modul Peminjaman Buku (Sirkulasi Keluar).
 */
class Peminjaman extends Controller
{
    private object $peminjamanModel;
    private object $bukuModel;
    private object $anggotaModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware Proteksi
        AuthMiddleware::check();
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        // Instansiasi model yang dibutuhkan untuk transaksi
        $this->peminjamanModel = $this->model('PeminjamanModel');
        $this->bukuModel = $this->model('BukuModel');
        $this->anggotaModel = $this->model('AnggotaModel');
        $this->authModel = $this->model('AuthModel');
        
        // Memastikan status keterlambatan selalu ter-update setiap kali modul ini diakses
        $this->peminjamanModel->updateStatusTerlambatOtomatis();
    }

    /**
     * Menampilkan riwayat transaksi peminjaman
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Data Peminjaman | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'peminjaman',
            'peminjaman' => $this->peminjamanModel->getAllPeminjaman()
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('peminjaman/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Menampilkan form tambah peminjaman baru
     */
    public function tambah(): void
    {
        $data = [
            'judul'      => 'Transaksi Peminjaman | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'peminjaman',
            'buku'       => $this->bukuModel->getAllBuku(),     // Ambil semua buku
            'anggota'    => $this->anggotaModel->getAllAnggota() // Ambil semua anggota
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('peminjaman/tambah', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses penyimpanan transaksi peminjaman (POST)
     */
    public function simpan(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('peminjaman');
            }

            $data = [
                'kode_transaksi' => $this->peminjamanModel->generateKodeTransaksi(),
                'anggota_id'     => (int) ($_POST['anggota_id'] ?? 0),
                'buku_id'        => (int) ($_POST['buku_id'] ?? 0),
                'user_id'        => $_SESSION['user_id'], // Petugas yang melayani
                'tanggal_pinjam' => Security::sanitizeInput($_POST['tanggal_pinjam'] ?? date('Y-m-d')),
                'batas_kembali'  => Security::sanitizeInput($_POST['batas_kembali'] ?? ''),
                'keterangan'     => Security::sanitizeInput($_POST['keterangan'] ?? '')
            ];

            // Validasi Input Wajib
            if ($data['anggota_id'] === 0 || $data['buku_id'] === 0 || empty($data['batas_kembali'])) {
                Flasher::setFlash('Anggota, Buku, dan Batas Kembali wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('peminjaman/tambah');
            }

            // Validasi Stok Buku
            $buku = $this->bukuModel->getBukuById($data['buku_id']);
            
            // PERBAIKAN: Mengganti jumlah_stok menjadi stok
            if (!$buku || $buku['stok'] <= 0) {
                Flasher::setFlash('Stok buku tidak tersedia / habis.', 'Gagal', 'error', 'Stok Habis');
                $this->redirect('peminjaman/tambah');
            }

            // Memulai Transaksi (Bisa menggunakan PDO transaction jika mau lebih robust, 
            // disini disederhanakan dengan logika sequensial)
            if ($this->peminjamanModel->tambahDataPeminjaman($data) > 0) {
                // Kurangi stok buku
                $this->bukuModel->updateStok($data['buku_id'], 1, 'kurang');
                
                // Catat Log
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Memproses peminjaman buku: ' . $buku['judul'] . ' (Trx: ' . $data['kode_transaksi'] . ')', 'Sirkulasi');
                
                Flasher::setFlash('Transaksi peminjaman berhasil', 'disimpan.', 'success', 'Berhasil');
                $this->redirect('peminjaman');
            } else {
                Flasher::setFlash('Transaksi peminjaman gagal', 'disimpan.', 'error', 'Gagal');
                $this->redirect('peminjaman/tambah');
            }
        } else {
            $this->redirect('peminjaman');
        }
    }

    /**
     * Memproses penghapusan data transaksi (Opsional/Jarang digunakan)
     */
    public function hapus($id = null): void
    {
        if ($id === null) $this->redirect('peminjaman');
        $id = (int) Security::sanitizeInput((string)$id);
        
        $peminjaman = $this->peminjamanModel->getPeminjamanById($id);
        if (!$peminjaman) {
            Flasher::setFlash('Data transaksi tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('peminjaman');
        }

        // Jika buku masih dipinjam, kembalikan stoknya karena transaksi dibatalkan/dihapus
        if ($peminjaman['status'] !== 'Dikembalikan') {
            $this->bukuModel->updateStok($peminjaman['buku_id'], 1, 'tambah');
        }

        if ($this->peminjamanModel->hapusDataPeminjaman($id) > 0) {
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus data transaksi: ' . $peminjaman['kode_transaksi'], 'Sirkulasi');
            Flasher::setFlash('Data transaksi berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data transaksi gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('peminjaman');
    }
}