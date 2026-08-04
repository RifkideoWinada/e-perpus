<?php

/**
 * Class Auth
 * Controller ini menangani proses autentikasi (Login dan Logout).
 * Mengatur verifikasi kredensial pengguna, pembuatan session, dan pencatatan log.
 */
class Auth extends Controller
{
    private object $authModel;

    public function __construct()
    {
        // Instansiasi model AuthModel
        $this->authModel = $this->model('AuthModel');
    }

    /**
     * Menampilkan halaman form login.
     * URL: http://domain.com/auth atau http://domain.com/auth/index
     *
     * @return void
     */
    public function index(): void
    {
        // Middleware: Pastikan yang mengakses halaman ini adalah guest (belum login).
        // Jika sudah login, akan otomatis diarahkan ke Dashboard.
        AuthMiddleware::guest();

        $data = [
            'judul' => 'Login | Sistem Informasi Perpustakaan'
        ];

        // Memanggil view untuk halaman login. 
        // View login biasanya berdiri sendiri (tidak menggunakan layout utama dashboard).
        $this->view('auth/login', $data);
    }

    /**
     * Memproses data form login yang dikirim dengan metode POST.
     * URL: http://domain.com/auth/login
     *
     * @return void
     */
    public function login(): void
    {

    // ... (kode lama Anda di bawahnya biarkan saja) ...
    
    // Middleware: Pastikan hanya guest yang bisa melakukan aksi login
        AuthMiddleware::guest();

        // Cek apakah request yang masuk adalah POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Verifikasi CSRF Token untuk mencegah serangan CSRF
            $csrf_token = $_POST['csrf_token'] ?? '';
            if (!Security::verifyCSRFToken($csrf_token)) {
                Flasher::setFlash('Token keamanan tidak valid atau kedaluwarsa. Silakan muat ulang halaman.', 'Gagal', 'error', 'Keamanan');
                $this->redirect('auth');
            }

            // 2. Sanitasi Input (Membersihkan karakter tak diizinkan)
            $username = Security::sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? ''; // Password tidak di-sanitize secara berlebihan agar karakter khusus tidak hilang

            // 3. Validasi form kosong
            if (empty($username) || empty($password)) {
                Flasher::setFlash('Username dan Password wajib diisi.', 'Gagal', 'warning', 'Peringatan');
                $this->redirect('auth');
            }

            // 4. Cari data pengguna di database berdasarkan username
            $user = $this->authModel->getUserByUsername($username);

            // Jika pengguna ditemukan
            if ($user) {
                // 5. Verifikasi kecocokan password hash
                if (password_verify($password, $user['password'])) {
                    
                    // Memastikan session aman untuk menyimpan kredensial
                    session_regenerate_id(true);

                    // 6. Set Session untuk pengguna yang berhasil login
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                    $_SESSION['user_role'] = $user['nama_role'];
                    $_SESSION['foto'] = $user['foto'];
                    
                    // 7. Catat aktivitas login ke log_aktivitas
                    $this->authModel->catatLogAktivitas($user['id'], 'Berhasil login ke dalam sistem', 'Autentikasi');

                    // 8. Redirect ke Dashboard dengan notifikasi sukses
                    Flasher::setFlash('Selamat datang, ' . $user['nama_lengkap'] . '!', 'Berhasil', 'success', 'Login Berhasil');
                    $this->redirect('dashboard');

                } else {
                    // Password salah
                    Flasher::setFlash('Password yang Anda masukkan salah.', 'Gagal', 'error', 'Login Gagal');
                    $this->redirect('auth');
                }
            } else {
                // Username tidak ditemukan atau akun dinonaktifkan
                Flasher::setFlash('Username tidak ditemukan atau akun Anda tidak aktif.', 'Gagal', 'error', 'Login Gagal');
                $this->redirect('auth');
            }
        } else {
            // Jika bukan request POST, kembalikan ke form login
            $this->redirect('auth');
        }
    }

    /**
     * Memproses permintaan logout.
     * URL: http://domain.com/auth/logout
     *
     * @return void
     */
    public function logout(): void
    {
        // Middleware: Pastikan yang bisa logout hanya user yang sudah login
        AuthMiddleware::check();

        $user_id = $_SESSION['user_id'] ?? null;
        $nama = $_SESSION['nama_lengkap'] ?? '';

        // Catat aktivitas logout jika user_id ada
        if ($user_id) {
            $this->authModel->catatLogAktivitas($user_id, 'Keluar dari sistem (Logout)', 'Autentikasi');
        }

        // Hapus semua data di dalam session
        $_SESSION = [];

        // Hancurkan (hapus) file session di server
        session_destroy();

        // Mulai session baru agar bisa mengirimkan pesan flash
        session_start();
        session_regenerate_id(true);
        
        Flasher::setFlash('Anda telah berhasil keluar dari sistem. Sampai jumpa kembali, ' . $nama . '.', 'Berhasil', 'success', 'Logout Berhasil');
        
        // Arahkan kembali ke halaman login
        $this->redirect('auth');
    }
}