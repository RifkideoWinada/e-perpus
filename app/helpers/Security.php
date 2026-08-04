<?php

/**
 * Class Security
 * Kumpulan fungsi statis pembantu (Helper) untuk menangani masalah keamanan (Security)
 * di seluruh aplikasi, seperti perlindungan XSS, manajemen CSRF Token, sanitasi, dan hashing.
 */
class Security
{
    /**
     * Mencegah serangan Cross-Site Scripting (XSS).
     * Melakukan sanitasi output sebelum ditampilkan ke browser.
     * Harus digunakan SETIAP KALI mencetak data yang berasal dari input pengguna ke dalam view (HTML).
     *
     * @param string $data Data string yang akan dibersihkan.
     * @return string Data yang aman untuk di-echo di dalam HTML.
     */
    public static function escape(string $data): string
    {
        // Mengubah karakter khusus HTML menjadi entitas (contoh: < menjadi &lt; dan " menjadi &quot;)
        // ENT_QUOTES: Mengubah baik kutipan ganda maupun tunggal.
        // 'UTF-8': Memastikan encoding yang aman.
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitasi Input Form dasar (Membersihkan spasi berlebih, tab, dan newline tak terlihat, serta slash).
     * Digunakan sesaat setelah menerima input $_POST / $_GET.
     *
     * @param string $data Input mentah.
     * @return string Input yang sudah dibersihkan.
     */
    public static function sanitizeInput(string $data): string
    {
        $data = trim($data);
        $data = stripslashes($data);
        // Tetap menggunakan htmlspecialchars agar tag HTML bahaya otomatis ter-encode, 
        // tapi ini adalah pertahanan lapis pertama sebelum masuk database.
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Menghasilkan token CSRF (Cross-Site Request Forgery) yang unik per session.
     * Digunakan di dalam form HTML sebagai hidden input.
     *
     * @return string Token CSRF string
     */
    public static function generateCSRFToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Jika belum ada token di session, buat token baru menggunakan random bytes
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        // Bisa juga menggabungkan dengan CSRF_TOKEN_SECRET dari config untuk ekstra keamanan
        return hash_hmac('sha256', $_SESSION['csrf_token'], CSRF_TOKEN_SECRET);
    }

    /**
     * Membuat tag input HTML tersembunyi (hidden input) yang berisi token CSRF.
     * Panggil fungsi ini di dalam tag <form> untuk metode POST.
     *
     * @return string Tag <input type="hidden">
     */
    public static function csrfField(): string
    {
        $token = self::generateCSRFToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Memvalidasi apakah token CSRF yang dikirim dari form (POST) cocok dengan yang ada di server (Session).
     * Panggil fungsi ini di Controller sebelum memproses data insert/update/delete.
     *
     * @param string $token Token yang dikirim dari form ($_POST['csrf_token']).
     * @return bool True jika valid, False jika tidak valid atau tidak cocok.
     */
    public static function verifyCSRFToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            return false;
        }

        // Generate ulang hash berdasarkan token session untuk dibandingkan
        $expectedToken = hash_hmac('sha256', $_SESSION['csrf_token'], CSRF_TOKEN_SECRET);

        // Menggunakan hash_equals untuk mencegah timing attack (pencocokan waktu yang bisa dieksploitasi)
        return hash_equals($expectedToken, $token);
    }

    /**
     * Menangani upload gambar (cover buku, foto profil, dll).
     *
     * @param array $file File dari $_FILES
     * @param string $folder Nama folder tujuan (misal: 'books' atau 'users')
     * @return array
     */
    public static function uploadImage($file, $folder): array
    {
        $fileName = $file['name'];
        $fileSize = $file['size'];
        $error = $file['error'];
        $tmpName = $file['tmp_name'];

        // Cek apakah tidak ada gambar yang diupload
        if ($error === 4) {
            return ['error' => 'Silakan pilih file gambar terlebih dahulu.'];
        }

        // Cek ekstensi gambar yang valid
        $validExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $fileExtension = explode('.', $fileName);
        $fileExtension = strtolower(end($fileExtension));

        if (!in_array($fileExtension, $validExtensions)) {
            return ['error' => 'Format file tidak diizinkan. Hanya JPG, PNG, dan WEBP.'];
        }

        // Cek ukuran gambar (Maksimal 2MB = 2.000.000 byte)
        if ($fileSize > 2000000) {
            return ['error' => 'Ukuran gambar terlalu besar! Maksimal 2MB.'];
        }

        // Generate nama gambar baru (agar nama file unik dan tidak tertimpa)
        $newFileName = uniqid() . '.' . $fileExtension;
        
        // Tentukan path tujuan upload
        $targetDir = __DIR__ . '/../../public/uploads/' . $folder . '/';
        
        // Buat folder jika belum ada
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Pindahkan file ke folder tujuan
        move_uploaded_file($tmpName, $targetDir . $newFileName);

        return ['filename' => $newFileName];
    }
}