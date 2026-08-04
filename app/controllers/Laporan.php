<?php

/**
 * Class Laporan
 * Controller untuk mengelola modul Laporan / Rekapitulasi Perpustakaan.
 * Digunakan untuk memfilter dan mencetak data ke format yang siap di-print/PDF.
 */
class Laporan extends Controller
{
    private object $laporanModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware Proteksi
        AuthMiddleware::check();
        // Laporan biasanya hanya bisa diakses oleh Admin atau Super Admin, tapi Petugas juga bisa melihat
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        $this->laporanModel = $this->model('LaporanModel');
        $this->authModel = $this->model('AuthModel');
    }

    /**
     * Menampilkan halaman filter laporan.
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Rekap Laporan | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'laporan'
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('laporan/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses data filter dan menampilkannya pada halaman cetak khusus (tanpa sidebar/navbar).
     * Biasanya diakses via form method POST dengan target="_blank"
     */
    public function cetak(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Keamanan CSRF
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                die('Token keamanan tidak valid. Silakan tutup tab ini dan ulangi proses.');
            }

            // Sanitasi Input
            $jenis_laporan = Security::sanitizeInput($_POST['jenis_laporan'] ?? 'sirkulasi');
            $tgl_awal      = Security::sanitizeInput($_POST['tgl_awal'] ?? date('Y-m-01'));
            $tgl_akhir     = Security::sanitizeInput($_POST['tgl_akhir'] ?? date('Y-m-d'));
            $status        = Security::sanitizeInput($_POST['status'] ?? 'Semua');

            // Validasi tanggal
            if (strtotime($tgl_awal) > strtotime($tgl_akhir)) {
                Flasher::setFlash('Tanggal awal tidak boleh lebih besar dari tanggal akhir.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('laporan');
            }

            // Catat log
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Mencetak laporan sirkulasi periode ' . $tgl_awal . ' s/d ' . $tgl_akhir, 'Laporan');

            $data = [
                'judul'     => 'Cetak Laporan Sirkulasi',
                'tgl_awal'  => $tgl_awal,
                'tgl_akhir' => $tgl_akhir,
                'status'    => $status,
                'laporan'   => $this->laporanModel->getLaporanSirkulasi($tgl_awal, $tgl_akhir, $status),
                'petugas'   => $_SESSION['nama_lengkap']
            ];

            // Menampilkan view cetak (HTML polosan tanpa layout utama)
            $this->view('laporan/cetak', $data);

        } else {
            // Jika diakses langsung dari URL tanpa POST
            $this->redirect('laporan');
        }
    }
}