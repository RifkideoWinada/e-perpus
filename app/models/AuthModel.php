<?php

/**
 * Class AuthModel
 * Model ini bertanggung jawab untuk menangani interaksi dengan database 
 * yang berkaitan dengan proses Autentikasi (Login) dan pencatatan log.
 */
class AuthModel extends BaseModel
{
    /**
     * Mengambil data pengguna berdasarkan username.
     * Query ini juga melakukan JOIN dengan tabel roles untuk mendapatkan nama role.
     * Hanya mengambil pengguna dengan status 'Aktif' dan belum dihapus (Soft Delete).
     *
     * @param string $username Username yang diinputkan pengguna
     * @return mixed Array data pengguna jika ditemukan, False jika tidak ditemukan
     */
    public function getUserByUsername(string $username)
    {
        $query = "SELECT users.*, roles.nama_role 
                  FROM users 
                  JOIN roles ON users.role_id = roles.id 
                  WHERE users.username = :username 
                  AND users.status = 'Aktif' 
                  AND users.deleted_at IS NULL";
                  
        $this->query($query);
        $this->bind(':username', $username);
        
        return $this->single();
    }

    /**
     * Mencatat aktivitas pengguna ke dalam tabel log_aktivitas.
     * Sangat berguna untuk audit trail (rekam jejak) keamanan sistem.
     *
     * @param int|null $user_id ID pengguna yang melakukan aktivitas
     * @param string $aktivitas Deskripsi aktivitas (contoh: 'Berhasil login')
     * @param string $modul Nama modul tempat aktivitas terjadi (contoh: 'Autentikasi')
     * @return bool True jika berhasil disimpan, False jika gagal
     */
    public function catatLogAktivitas(?int $user_id, string $aktivitas, string $modul): bool
    {
        // Mendapatkan alamat IP dan jenis browser pengguna dengan aman
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? '-';
        $browser = $_SERVER['HTTP_USER_AGENT'] ?? '-';

        $query = "INSERT INTO log_aktivitas (user_id, aktivitas, modul, ip_address, browser) 
                  VALUES (:user_id, :aktivitas, :modul, :ip_address, :browser)";
                  
        $this->query($query);
        $this->bind(':user_id', $user_id);
        $this->bind(':aktivitas', $aktivitas);
        $this->bind(':modul', $modul);
        $this->bind(':ip_address', $ip_address);
        $this->bind(':browser', $browser);
        
        return $this->execute();
    }
}