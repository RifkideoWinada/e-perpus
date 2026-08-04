<?php

/**
 * Class Buku
 * Controller untuk mengelola Data Master Buku.
 * Menangani form relasional, upload gambar cover, dan CRUD data buku.
 */
class Buku extends Controller
{
    private object $bukuModel;
    private object $authModel;

    public function __construct()
    {
        AuthMiddleware::check();
        AuthMiddleware::role(['Super Admin', 'Admin', 'Petugas']);

        $this->bukuModel = $this->model('BukuModel');
        $this->authModel = $this->model('AuthModel');
    }

    /**
     * Menampilkan daftar buku.
     */
    public function index(): void
    {
        $data = [
            'judul'      => 'Katalog Buku | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'buku',
            'buku'       => $this->bukuModel->getAllBuku()
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('buku/index', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Menampilkan Form Tambah Buku (View terpisah karena kompleks).
     */
    public function tambah(): void
    {
        // Perlu mengambil data master untuk dropdown form
        $data = [
            'judul'      => 'Tambah Buku | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'buku',
            'kategori'   => $this->model('KategoriModel')->getAllKategori(),
            'rak'        => $this->model('RakModel')->getAllRak(),
            'penulis'    => $this->model('PenulisModel')->getAllPenulis(),
            'penerbit'   => $this->model('PenerbitModel')->getAllPenerbit()
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('buku/tambah', $data); // Halaman form tambah buku
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses data form tambah buku (POST).
     */
    public function simpan(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('buku');
            }

            // Sanitasi Input Umum
            $data = [
                'judul'        => Security::sanitizeInput($_POST['judul'] ?? ''),
                'isbn'         => Security::sanitizeInput($_POST['isbn'] ?? ''),
                'kategori_id'  => (int) ($_POST['kategori_id'] ?? 0),
                'rak_id'       => (int) ($_POST['rak_id'] ?? 0),
                'penulis_id'   => (int) ($_POST['penulis_id'] ?? 0),
                'penerbit_id'  => (int) ($_POST['penerbit_id'] ?? 0),
                'tahun_terbit' => (int) ($_POST['tahun_terbit'] ?? 0),
                'jumlah_stok'  => (int) ($_POST['jumlah_stok'] ?? 0),
                'deskripsi'    => Security::sanitizeInput($_POST['deskripsi'] ?? ''),
                'cover'        => 'default_book.jpg' // Nilai default jika tidak upload
            ];

            // Validasi Input Wajib
            if (empty($data['judul']) || $data['kategori_id'] === 0 || $data['rak_id'] === 0) {
                Flasher::setFlash('Judul, Kategori, dan Rak wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('buku/tambah');
            }

            // Validasi ISBN Duplikat (jika diisi)
            if (!empty($data['isbn']) && $this->bukuModel->isIsbnExist($data['isbn'])) {
                Flasher::setFlash('ISBN <b>' . $data['isbn'] . '</b> sudah terdaftar.', 'Gagal', 'error', 'Duplikasi');
                $this->redirect('buku/tambah');
            }

            // Proses Upload Cover Buku (opsional)
            if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== 4) {
                $uploadResult = Security::uploadImage($_FILES['cover'], 'books');
                if (isset($uploadResult['error'])) {
                    Flasher::setFlash($uploadResult['error'], 'Gagal', 'error', 'Upload Gagal');
                    $this->redirect('buku/tambah');
                }
                $data['cover'] = $uploadResult['filename'];
            }

            // Simpan ke Database
            if ($this->bukuModel->tambahDataBuku($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menambahkan buku baru: ' . $data['judul'], 'Katalog Buku');
                Flasher::setFlash('Data buku berhasil', 'ditambahkan.', 'success', 'Berhasil');
                $this->redirect('buku');
            } else {
                Flasher::setFlash('Data buku gagal', 'ditambahkan.', 'error', 'Gagal');
                $this->redirect('buku/tambah');
            }
        } else {
            $this->redirect('buku');
        }
    }

    /**
     * Menampilkan Form Ubah Buku (View).
     * @param int|string $id
     */
    public function edit($id = null): void
    {
        if ($id === null) $this->redirect('buku');
        
        $id = (int) Security::sanitizeInput((string)$id);
        $buku = $this->bukuModel->getBukuById($id);

        if (!$buku) {
            Flasher::setFlash('Data buku tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('buku');
        }

        $data = [
            'judul'      => 'Ubah Buku | Sistem Informasi Perpustakaan',
            'menu_aktif' => 'buku',
            'buku'       => $buku,
            'kategori'   => $this->model('KategoriModel')->getAllKategori(),
            'rak'        => $this->model('RakModel')->getAllRak(),
            'penulis'    => $this->model('PenulisModel')->getAllPenulis(),
            'penerbit'   => $this->model('PenerbitModel')->getAllPenerbit()
        ];

        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('buku/edit', $data);
        $this->view('layouts/footer', $data);
    }

    /**
     * Memproses pembaruan data buku (POST).
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                Flasher::setFlash('Token keamanan tidak valid.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('buku');
            }

            $data = [
                'id'           => (int) ($_POST['id'] ?? 0),
                'judul'        => Security::sanitizeInput($_POST['judul'] ?? ''),
                'isbn'         => Security::sanitizeInput($_POST['isbn'] ?? ''),
                'kategori_id'  => (int) ($_POST['kategori_id'] ?? 0),
                'rak_id'       => (int) ($_POST['rak_id'] ?? 0),
                'penulis_id'   => (int) ($_POST['penulis_id'] ?? 0),
                'penerbit_id'  => (int) ($_POST['penerbit_id'] ?? 0),
                'tahun_terbit' => (int) ($_POST['tahun_terbit'] ?? 0),
                'jumlah_stok'  => (int) ($_POST['jumlah_stok'] ?? 0),
                'deskripsi'    => Security::sanitizeInput($_POST['deskripsi'] ?? ''),
                'cover_lama'   => $_POST['cover_lama'] ?? 'default_book.jpg'
            ];

            if ($data['id'] === 0 || empty($data['judul'])) {
                Flasher::setFlash('Data tidak lengkap.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('buku');
            }

            // Validasi ISBN
            if (!empty($data['isbn']) && $this->bukuModel->isIsbnExist($data['isbn'], $data['id'])) {
                Flasher::setFlash('ISBN <b>' . $data['isbn'] . '</b> sudah terdaftar pada buku lain.', 'Gagal', 'error', 'Duplikasi');
                $this->redirect('buku/edit/' . $data['id']);
            }

            // Proses Upload Cover (Jika user mengunggah file baru)
            if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== 4) {
                $uploadResult = Security::uploadImage($_FILES['cover'], 'books');
                if (isset($uploadResult['error'])) {
                    Flasher::setFlash($uploadResult['error'], 'Gagal', 'error', 'Upload Gagal');
                    $this->redirect('buku/edit/' . $data['id']);
                }
                
                $data['cover'] = $uploadResult['filename'];

                // Hapus cover lama dari server jika bukan cover default
                if ($data['cover_lama'] !== 'default_book.jpg' && file_exists('uploads/books/' . $data['cover_lama'])) {
                    unlink('uploads/books/' . $data['cover_lama']);
                }
            }

            if ($this->bukuModel->ubahDataBuku($data) > 0) {
                $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Memperbarui data buku: ' . $data['judul'], 'Katalog Buku');
                Flasher::setFlash('Data buku berhasil', 'diperbarui.', 'success', 'Berhasil');
            } else {
                Flasher::setFlash('Tidak ada data buku yang', 'diperbarui.', 'info', 'Informasi');
            }

            $this->redirect('buku');
        } else {
            $this->redirect('buku');
        }
    }

    /**
     * Memproses penghapusan data buku (Soft Delete).
     */
    public function hapus($id = null): void
    {
        if ($id === null) $this->redirect('buku');

        $id = (int) Security::sanitizeInput((string)$id);
        $buku = $this->bukuModel->getBukuById($id);

        if (!$buku) {
            Flasher::setFlash('Data buku tidak ditemukan.', 'Gagal', 'error', 'Error');
            $this->redirect('buku');
        }

        // Cek apakah buku sedang dipinjam
        if ($this->bukuModel->isBukuTerpakai($id)) {
            Flasher::setFlash('Buku <b>' . $buku['judul'] . '</b> tidak bisa dihapus karena masih dipinjam (belum dikembalikan).', 'Ditolak', 'warning', 'Peringatan');
            $this->redirect('buku');
        }

        if ($this->bukuModel->hapusDataBuku($id) > 0) {
            $this->authModel->catatLogAktivitas($_SESSION['user_id'], 'Menghapus buku: ' . $buku['judul'], 'Katalog Buku');
            Flasher::setFlash('Data buku berhasil', 'dihapus.', 'success', 'Berhasil');
        } else {
            Flasher::setFlash('Data buku gagal', 'dihapus.', 'error', 'Gagal');
        }

        $this->redirect('buku');
    }
}