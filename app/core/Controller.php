<?php

/**
 * Class Controller (Base Controller)
 * Kelas inti yang akan di-extends oleh seluruh controller lainnya di dalam aplikasi.
 * Menyediakan method utama untuk memanggil file View, menginstansiasi Model, dan fungsi pembantu lainnya.
 */
class Controller
{
    /**
     * Memanggil dan menginstansiasi class Model
     *
     * @param string $model Nama class/file model (tanpa ekstensi .php)
     * @return object Instance dari class model yang dipanggil
     */
    public function model(string $model): object
    {
        // Memastikan file model ada sebelum dipanggil
        if (file_exists(APP_PATH . '/models/' . $model . '.php')) {
            require_once APP_PATH . '/models/' . $model . '.php';
            return new $model;
        }
        
        die("Model [" . $model . "] tidak ditemukan!");
    }

    /**
     * Memanggil file View dan mengirimkan data agar dapat ditampilkan
     *
     * @param string $view Path direktori view di dalam folder views (contoh: 'auth/login')
     * @param array $data Data dinamis berbentuk array asosiatif yang akan diteruskan ke view
     * @return void
     */
    public function view(string $view, array $data = []): void
    {
        // Mengecek apakah file view yang diminta tersedia
        if (file_exists(APP_PATH . '/views/' . $view . '.php')) {
            
            // Fungsi extract() akan mengubah kunci array asosiatif menjadi nama variabel
            // Contoh: ['judul' => 'Dashboard'] akan menjadi variabel $judul yang berisi 'Dashboard'
            if (!empty($data)) {
                extract($data);
            }
            
            // Memuat file view
            require_once APP_PATH . '/views/' . $view . '.php';
            
        } else {
            // Menghentikan eksekusi dan menampilkan pesan error jika view tidak ada
            die("View [" . $view . "] tidak ditemukan di folder app/views!");
        }
    }

    /**
     * Fungsi Helper untuk melakukan HTTP Redirect dengan aman
     *
     * @param string $path Path relatif setelah BASEURL (contoh: 'dashboard' atau 'buku/tambah')
     * @return void
     */
    public function redirect(string $path): void
    {
        // Mengarahkan pengguna ke URL baru
        header('Location: ' . BASEURL . '/' . ltrim($path, '/'));
        exit; // Menghentikan eksekusi script setelah redirect
    }
}