<?php

/**
 * Class Flasher
 * Helper class untuk menangani sistem "Flash Message" menggunakan Session.
 * Flash message adalah notifikasi sementara (seperti alert sukses, gagal, peringatan) 
 * yang hanya ditampilkan sekali kepada pengguna setelah sebuah aksi dilakukan, 
 * kemudian langsung dihapus (dihancurkan) saat halaman di-refresh.
 * 
 * Class ini sangat cocok digabungkan dengan SweetAlert2 untuk tampilan modern.
 */
class Flasher
{
    /**
     * Menyimpan (Set) pesan flash ke dalam session
     *
     * @param string $pesan   Isi teks pesan (contoh: "Data berhasil ditambahkan")
     * @param string $aksi    Aksi yang dilakukan (contoh: "ditambahkan", "diubah", "dihapus")
     * @param string $tipe    Tipe notifikasi (success, error, warning, info)
     * @param string $title   (Opsional) Judul notifikasi untuk SweetAlert
     * @return void
     */
    public static function setFlash(string $pesan, string $aksi, string $tipe, string $title = 'Informasi'): void
    {
        // Memulai session jika belum dimulai (untuk keamanan dan mencegah error session not started)
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Menyimpan data ke dalam $_SESSION dengan key 'flash' berupa array
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi'  => $aksi,
            'tipe'  => $tipe,
            'title' => $title
        ];
    }

    /**
     * Menampilkan dan merender pesan flash yang tersimpan di session, 
     * kemudian langsung menghapus session tersebut (Flash effect).
     *
     * @return void Menghasilkan output script SweetAlert2 secara langsung ke browser
     */
    public static function flash(): void
    {
        // Memulai session jika belum dimulai
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Cek apakah ada session 'flash' yang sudah di-set sebelumnya
        if (isset($_SESSION['flash'])) {
            
            // Mengambil data dari session
            $tipe = $_SESSION['flash']['tipe'];
            $title = $_SESSION['flash']['title'];
            $pesan = $_SESSION['flash']['pesan'] . ' ' . $_SESSION['flash']['aksi'];

            // Render script SweetAlert2
            // Perhatikan penggunaan htmlspecialchars untuk mencegah XSS jika pesan berasal dari input user
            echo "
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: '" . htmlspecialchars($tipe, ENT_QUOTES, 'UTF-8') . "',
                        title: '" . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "',
                        text: '" . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') . "',
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        timer: 3000,
                        timerProgressBar: true
                    });
                });
            </script>
            ";

            // Menghancurkan/menghapus session flash agar pesan tidak muncul berulang saat refresh
            unset($_SESSION['flash']);
        }
    }
}
