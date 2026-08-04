<?php

/**
 * Class Anggota
 * Controller untuk mengelola modul Master Data Anggota Perpustakaan.
 * Menangani proses CRUD (Create, Read, Update, Delete) anggota.
 */
class Anggota extends Controller
{
    private object $anggotaModel;
    private object $authModel;

    public function __construct()
    {
        // Middleware: Pastikan user sudah login
        AuthMiddleware::check();

        // Middleware: Batasi hak akses (Petugas, Admin, Super Admin)
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        // Instansiasi model
        $this->anggotaModel = $this->model('AnggotaModel');
        $this->authModel = $this->model('AuthModel');
    }

    /**
     * Menampilkan halaman utama daftar anggota
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Master Anggota | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'anggota',
            'anggota'    => $this->anggotaModel->getAllAnggota()
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('anggota/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses penambahan data anggota baru
     */
    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Verifikasi CSRF
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('anggota');
            }

            // Sanitasi Input
            $data = [
                'nim'           => Security::sanitizeInput($_POST['nim'] ?? ''),
                'nama_lengkap'  => Security::sanitizeInput($_POST['nama_lengkap'] ?? ''),
                'jenis_kelamin' => Security::sanitizeInput($_POST['jenis_kelamin'] ?? ''),
                'program_studi' => Security::sanitizeInput($_POST['program_studi'] ?? ''),
                'no_telp'       => Security::sanitizeInput($_POST['no_telp'] ?? ''),
                'email'         => Security::sanitizeInput($_POST['email'] ?? ''),
                'alamat'        => Security::sanitizeInput($_POST['alamat'] ?? '')
            ];

            // Validasi Input Wajib
            if (empty($data['nim']) || empty($data['nama_lengkap']) || empty($data['jenis_kelamin'])) {
                Flasher::setFlash('NIM, Nama Lengkap, dan Jenis Kelamin wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('anggota');
            }

            // Validasi Format NIM/NIS (Mencegah karakter aneh, opsional disesuaikan kebutuhan)
            if (!preg_match('/^[a-zA-Z0-9.\-]+$/', $data['nim'])) {
                Flasher::setFlash('Format NIM/NIS tidak valid.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('anggota');
            }

            // Cek Duplikasi NIM
            if ($this->anggotaModel->isNimExist($data['nim'])) {
                Flasher::setFlash('NIM/NIS <b>' . $data['nim'] . '</b> sudah terdaftar.', 'Gagal', 'error', 'Duplikasi');
                $this->redirect('anggota');
            }

            // Simpan Data
            if ($this->anggotaModel->tambahDataAnggota($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menambahkan anggota baru: ' . $data['nama_lengkap'], 'Master Anggota');
                Flasher::setFlash('Data anggota berhasil', 'ditambahkan.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Data anggota gagal', 'ditambahkan.', 'error', 'Gagal');
            }

            $this->redirect('anggota');
        } else {
            $this->redirect('anggota');
        }
    }

    /**
     * Memproses pembaruan data anggota
     */
    public function ubah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Verifikasi CSRF
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('anggota');
            }

            // Sanitasi Input
            $data = [
                'id'            => (int) Security::sanitizeInput($_POST['id'] ?? 0),
                'nim'           => Security::sanitizeInput($_POST['nim'] ?? ''),
                'nama_lengkap'  => Security::sanitizeInput($_POST['nama_lengkap'] ?? ''),
                'jenis_kelamin' => Security::sanitizeInput($_POST['jenis_kelamin'] ?? ''),
                'program_studi' => Security::sanitizeInput($_POST['program_studi'] ?? ''),
                'no_telp'       => Security::sanitizeInput($_POST['no_telp'] ?? ''),
                'email'         => Security::sanitizeInput($_POST['email'] ?? ''),
                'alamat'        => Security::sanitizeInput($_POST['alamat'] ?? '')
            ];

            // Validasi Wajib
            if ($data['id'] === 0 || empty($data['nim']) || empty($data['nama_lengkap'])) {
                Flasher::setFlash('Data tidak lengkap atau tidak valid.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('anggota');
            }

            // Cek Duplikasi NIM untuk ID lain
            if ($this->anggotaModel->isNimExist($data['nim'], $data['id'])) {
                Flasher::setFlash('NIM/NIS <b>' . $data['nim'] . '</b> sudah digunakan oleh anggota lain.', 'Gagal', 'error', 'Duplikasi');
                $this->redirect('anggota');
            }

            // Update Data
            if ($this->anggotaModel->ubahDataAnggota($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Mengubah data anggota: ' . $data['nama_lengkap'], 'Master Anggota');
                Flasher::setFlash('Data anggota berhasil', 'diperbarui.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Tidak ada data anggota yang', 'diubah.', 'info', 'Informasi');
            }

            $this->redirect('anggota');
        } else {
            $this->redirect('anggota');
        }
    }

    /**
     * Memproses penghapusan data anggota (Soft Delete)
     */
    public function hapus($id = null): void
    {
        if ($id === null) $this->redirect('anggota');

        $id = (int) Security::sanitizeInput((string)$id);
        $anggota = $this->anggotaModel->getAnggotaById($id);

        if (!$anggota) {
            Flasher::setFlash('Data anggota tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('anggota');
        }

        // Proteksi: Anggota tidak bisa dihapus jika masih meminjam buku (tanggungan)
        if ($this->anggotaModel->isAnggotaMemilikiTanggungan($id)) {
            Flasher::setFlash('Anggota <b>' . $anggota['nama_lengkap'] . '</b> tidak bisa dihapus karena masih memiliki tanggungan peminjaman buku.', 'Ditolak', 'warning', 'Peringatan');
            $this->redirect('anggota');
        }

        // Hapus Data
        if ($this->anggotaModel->hapusDataAnggota($id) > 0) {
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus anggota: ' . $anggota['nama_lengkap'], 'Master Anggota');
            Flasher::setFlash('Data anggota berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data anggota gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('anggota');
    }
}