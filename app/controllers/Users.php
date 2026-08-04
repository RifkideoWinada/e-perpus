<?php

/**
 * Class Users
 * Controller untuk mengelola Manajemen Pengguna Sistem (Admin & Super Admin).
 */
class Users extends Controller
{
    private object $userModel;
    private object $authModel;

    public function __construct()
    {
        AuthMiddleware::check();
        // Hanya Super Admin dan Admin yang diizinkan mengelola user
        AuthMiddleware::role(['Super Admin', 'Admin']);

        $this->userModel = $this->model('UserModel');
        $this->authModel = $this->model('AuthModel');
    }

    /**
     * Menampilkan daftar pengguna sistem.
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Manajemen User | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'users',
            'users'      => $this->userModel->getAllUsers()
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('users/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses penambahan user baru (POST).
     */
    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('users');
            }

            $data = [
                'username'     => Security::sanitizeInput($_POST['username'] ?? ''),
                'password'     => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
                'nama_lengkap' => Security::sanitizeInput($_POST['nama_lengkap'] ?? ''),
                'email'        => Security::sanitizeInput($_POST['email'] ?? ''),
                'role'         => Security::sanitizeInput($_POST['role'] ?? 'Petugas'),
                'foto'         => 'default.jpg'
            ];

            if (empty($data['username']) || empty($_POST['password']) || empty($data['nama_lengkap'])) {
                Flasher::setFlash('Username, Password, dan Nama Lengkap wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('users');
            }

            if ($this->userModel->isUsernameExist($data['username'])) {
                Flasher::setFlash('Username <b>' . $data['username'] . '</b> sudah digunakan.', 'Gagal', 'error', 'Duplikasi');
                $this->redirect('users');
            }

            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4) {
                $uploadResult = Security::uploadImage($_FILES['foto'], 'users');
                if (isset($uploadResult['error'])) {
                    Flasher::setFlash($uploadResult['error'], 'Gagal', 'error', 'Upload Gagal');
                    $this->redirect('users');
                }
                $data['foto'] = $uploadResult['filename'];
            }

            if ($this->userModel->tambahDataUser($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menambahkan user baru: ' . $data['username'], 'Manajemen User');
                Flasher::setFlash('Data user berhasil', 'ditambahkan.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Data user gagal', 'ditambahkan.', 'error', 'Gagal');
            }

            $this->redirect('users');
        } else {
            $this->redirect('users');
        }
    }

    /**
     * Memproses pembaruan data user (POST).
     */
    public function ubah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('users');
            }

            $id = (int) ($_POST['id'] ?? 0);
            $userLama = $this->userModel->getUserById($id);

            if (!$userLama) {
                Flasher::setFlash('Data user tidak ditemukan.', 'Gagal', 'error', 'Error');
                $this->redirect('users');
            }

            $data = [
                'id'           => $id,
                'nama_lengkap' => Security::sanitizeInput($_POST['nama_lengkap'] ?? ''),
                'email'        => Security::sanitizeInput($_POST['email'] ?? ''),
                'role'         => Security::sanitizeInput($_POST['role'] ?? 'Petugas'),
                'foto_lama'    => $userLama['foto']
            ];

            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4) {
                $uploadResult = Security::uploadImage($_FILES['foto'], 'users');
                if (isset($uploadResult['error'])) {
                    Flasher::setFlash($uploadResult['error'], 'Gagal', 'error', 'Upload Gagal');
                    $this->redirect('users');
                }
                $data['foto'] = $uploadResult['filename'];

                if ($data['foto_lama'] !== 'default.jpg' && file_exists('uploads/users/' . $data['foto_lama'])) {
                    unlink('uploads/users/' . $data['foto_lama']);
                }
            }

            if ($this->userModel->ubahDataUser($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Memperbarui data user ID: ' . $id, 'Manajemen User');
                Flasher::setFlash('Data user berhasil', 'diperbarui.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Tidak ada data user yang', 'diperbarui.', 'info', 'Informasi');
            }

            $this->redirect('users');
        } else {
            $this->redirect('users');
        }
    }

    /**
     * Menghapus user (Soft Delete).
     *
     * @param int|string $id
     */
    public function hapus($id = null): void
    {
        if ($id === null) $this->redirect('users');
        $id = (int) Security::sanitizeInput((string)$id);

        if ($id === (int)$_SESSION['user_id']) {
            Flasher::setFlash('Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.', 'Ditolak', 'warning', 'Peringatan');
            $this->redirect('users');
        }

        $user = $this->userModel->getUserById($id);
        if (!$user) {
            Flasher::setFlash('Data user tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('users');
        }

        if ($this->userModel->hapusDataUser($id) > 0) {
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus user: ' . $user['username'], 'Manajemen User');
            Flasher::setFlash('Data user berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data user gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('users');
    }
}