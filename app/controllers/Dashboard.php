<?php

/**
 * Class Dashboard
 * Controller untuk halaman utama (Dashboard) setelah user berhasil login.
 * Menampilkan ringkasan statistik, aktivitas terbaru, dan informasi sistem lainnya.
 */
class Dashboard extends Controller
{
    private object $dashboardModel;

    public function __construct()
    {
        // Middleware: Memastikan hanya pengguna yang sudah login yang bisa mengakses halaman ini
        AuthMiddleware::check();

        // Menginstansiasi DashboardModel untuk mengambil data statistik dari database
        $this->dashboardModel = $this->model('DashboardModel');
    }

    /**
     * Menampilkan halaman dashboard utama.
     * URL: http://domain.com/dashboard atau http://domain.com/dashboard/index
     *
     * @return void
     */
    public function index(): void
    {
        // Mengumpulkan seluruh data yang dibutuhkan oleh tampilan (View) Dashboard
        $data = [
            'judul'              => 'Dashboard | Sistem Informasi Perpustakaan',
            'menu_aktif'         => 'dashboard', // Untuk memberikan class 'active' pada menu sidebar
            
            // Mengambil data statistik (Card Metrics)
            'total_buku'         => $this->dashboardModel->getTotalBuku(),
            'total_anggota'      => $this->dashboardModel->getTotalAnggota(),
            'total_peminjaman'   => $this->dashboardModel->getTotalPeminjaman(),
            'total_pengembalian' => $this->dashboardModel->getTotalPengembalian(),
            'total_terlambat'    => $this->dashboardModel->getTotalTerlambat(),
            
            // Mengambil data tabel (List/Daftar Terbaru) - Limit 5 baris
            'peminjaman_terbaru' => $this->dashboardModel->getPeminjamanTerbaru(5),
            'aktivitas_terbaru'  => $this->dashboardModel->getAktivitasTerbaru(5)
        ];

        // Memuat komponen antarmuka (UI) secara terstruktur (Layouting)
        // Memecah view agar header, sidebar, dan footer dapat digunakan berulang di halaman lain
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('dashboard/index', $data);
        $this->view('layouts/footer', $data);
    }
}