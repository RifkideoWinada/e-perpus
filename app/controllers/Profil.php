<?php

/**
 * Class Profil
 * Controller untuk mengelola profil akun pengguna yang sedang login.
 * Berlaku untuk semua role (Super Admin, Admin, dan Petugas).
 */
class Profil extends Controller
{
    private object $userModel;
    private object $authModel;

    public function __construct()
    {
        // Pastikan user sudah login
        AuthMiddleware::check();
        
        // CATATAN: Kita TIDAK menggunakan AuthMiddleware::role() di sini
        // Karena semua pengguna yang punya akun berhak melihat profilnya sendiri

        $this->userModel = $this->model('UserModel');
        $this->authModel = $this->model('AuthModel');
    }

    /**
     * Menampilkan halaman "Profil Saya"
     * URL: /profil atau /profil/index
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Profil Saya | Sistem Informasi Perpustakaan',
            'menu_aktif' => '', // Kosongkan agar tidak ada menu sidebar yang nyala
            'user'       => $this->userModel->getUserById($_SESSION['user_id'])
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('profil/index', $data); // Pastikan Anda memiliki file view ini
        $this->view('layouts/footer', $data);
    }

    /**
     * Menampilkan halaman "Ubah Password"
     * URL: /profil/password
     */
    public function password(): void
    {
        $data = [
            'judul'      => 'Ubah Password | Sistem Informasi Perpustakaan',
            'menu_aktif' => '',
            'user'       => $this->userModel->getUserById($_SESSION['user_id'])
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('profil/password', $data); // Pastikan Anda memiliki file view ini
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses pembaruan data profil (POST)
     * URL: /profil/update
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('profil');
            }

            // Siapkan data dari form profil
            $data = [
                'id'           => $_SESSION['user_id'],
                'nama_lengkap' => Security::sanitizeInput($_POST['nama_lengkap'] ?? ''),
                'email'        => Security::sanitizeInput($_POST['email'] ?? ''),
                'role'         => $_SESSION['user_role'], // Role tidak boleh diubah dari profil
                'foto_lama'    => $_POST['foto_lama'] ?? 'default.jpg'
            ];

            // Proses Upload Foto Profil Baru
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4) {
                $uploadResult = Security::uploadImage($_FILES['foto'], 'users');
                
                if (isset($uploadResult['error'])) {
                    Flasher::setFlash($uploadResult['error'], 'Gagal', 'error', 'Upload Gagal');
                    $this->redirect('profil');
                }
                
                $data['foto'] = $uploadResult['filename'];

                // Hapus foto lama jika bukan default
                if ($data['foto_lama'] !== 'default.jpg' && file_exists('uploads/users/' . $data['foto_lama'])) {
                    unlink('uploads/users/' . $data['foto_lama']);
                }
            }

            if ($this->userModel->ubahDataUser($data) > 0) {
                // Update session nama jika berubah
                $_SESSION['user_nama'] = $data['nama_lengkap'];
                
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Memperbarui data profil', 'Profil');
                Flasher::setFlash('Profil berhasil', 'diperbarui.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Tidak ada data profil yang', 'diperbarui.', 'info', 'Informasi');
            }

            $this->redirect('profil');
        } else {
            $this->redirect('profil');
        }
    }

    /**
     * Memproses penggantian password (POST)
     * URL: /profil/updatePassword
     */
    public function updatePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('profil/password');
            }

            $password_lama = $_POST['password_lama'] ?? '';
            $password_baru = $_POST['password_baru'] ?? '';
            $konfirmasi    = $_POST['konfirmasi_password'] ?? '';

            // Ambil data user saat ini untuk mengecek password lama
            $user = $this->userModel->getUserById($_SESSION['user_id']);

            // 1. Cek apakah password lama cocok dengan yang ada di database
            if (!password_verify($password_lama, $user['password'])) {
                Flasher::setFlash('Password lama yang Anda masukkan salah.', 'Gagal', 'error', 'Kesalahan');
                $this->redirect('profil/password');
            }

            // 2. Cek apakah password baru dan konfirmasi sama
            if ($password_baru !== $konfirmasi) {
                Flasher::setFlash('Konfirmasi password baru tidak cocok.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('profil/password');
            }

            // 3. Simpan password baru
            $data = [
                'id' => $_SESSION['user_id'],
                'password' => password_hash($password_baru, PASSWORD_DEFAULT),
                // Sertakan data lain agar tidak tertimpa kosong (karena pakai ubahDataUser)
                'nama_lengkap' => $user['nama_lengkap'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            if ($this->userModel->ubahDataUser($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Mengubah password akun', 'Profil');
                Flasher::setFlash('Password berhasil', 'diubah.', 'success', 'Berhasil');
                $this->redirect('profil'); // Arahkan kembali ke profil
            } else {
                Flasher::setFlash('Password gagal', 'diubah.', 'error', 'Gagal');
                $this->redirect('profil/password');
            }
        } else {
            $this->redirect('profil/password');
        }
    }
}