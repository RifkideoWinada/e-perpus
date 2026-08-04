<?php

/**
 * Class Formatter
 * Kumpulan fungsi statis pembantu (Helper) untuk memformat data tampilan,
 * seperti format tanggal Indonesia, format mata uang (Rupiah), dan pembuatan kode unik.
 */
class Formatter
{
    /**
     * Memformat angka menjadi format mata uang Rupiah
     * Contoh: 15000 -> Rp 15.000
     *
     * @param int|float $angka Nominal angka
     * @param bool $dengan_rp Menambahkan 'Rp' di awal (default true)
     * @return string String format mata uang
     */
    public static function formatRupiah($angka, bool $dengan_rp = true): string
    {
        $hasil = number_format((float)$angka, 0, ',', '.');
        return $dengan_rp ? "Rp " . $hasil : $hasil;
    }

    /**
     * Memformat format tanggal SQL (Y-m-d) menjadi format tanggal standar Indonesia
     * Contoh: 2026-08-17 -> 17 Agustus 2026
     *
     * @param string $tanggal String tanggal format Y-m-d
     * @param bool $dengan_hari Menampilkan nama hari (default false)
     * @return string String tanggal Indonesia
     */
    public static function formatTanggalIndo(string $tanggal, bool $dengan_hari = false): string
    {
        $bulan = [
            1 =>   'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];
        
        // Memecah format Y-m-d berdasarkan tanda "-"
        $pecahkan = explode('-', $tanggal);

        // Jika array tidak memiliki 3 elemen (tidak sesuai format Y-m-d), kembalikan string kosong atau error
        if (count($pecahkan) !== 3) {
            return "-";
        }

        $tanggalIndo = $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
        
        if ($dengan_hari) {
            $hari = date('D', strtotime($tanggal));
            $hariIndo = [
                'Sun' => 'Minggu',
                'Mon' => 'Senin',
                'Tue' => 'Selasa',
                'Wed' => 'Rabu',
                'Thu' => 'Kamis',
                'Fri' => 'Jumat',
                'Sat' => 'Sabtu'
            ];
            
            return $hariIndo[$hari] . ', ' . $tanggalIndo;
        }

        return $tanggalIndo;
    }
    
    /**
     * Memformat format tanggal SQL (Y-m-d H:i:s) menjadi format tanggal dan waktu standar Indonesia
     * Contoh: 2026-08-17 14:30:00 -> 17 Agustus 2026, 14:30
     *
     * @param string $datetime String datetime format Y-m-d H:i:s
     * @return string String datetime Indonesia
     */
    public static function formatDateTimeIndo(string $datetime): string
    {
        $dt = new DateTime($datetime);
        $tanggal = $dt->format('Y-m-d');
        $waktu = $dt->format('H:i');
        
        return self::formatTanggalIndo($tanggal) . ', ' . $waktu;
    }

    /**
     * Membuat string acak dengan panjang tertentu untuk kode transaksi atau referensi.
     * Menggunakan karakter alphanumeric huruf besar (A-Z, 0-9).
     *
     * @param int $panjang Panjang string yang diinginkan (default 8)
     * @param string $prefix String awalan (contoh: 'TRX-')
     * @return string Kode acak yang di-generate
     */
    public static function generateKodeUnik(int $panjang = 8, string $prefix = ''): string
    {
        // Kumpulan karakter yang diizinkan (hilangkan karakter yang membingungkan seperti O, 0, I, 1)
        $karakter = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $kode = '';
        
        $maks = strlen($karakter) - 1;
        for ($i = 0; $i < $panjang; $i++) {
            $kode .= $karakter[random_int(0, $maks)];
        }

        return $prefix . $kode;
    }
    
    /**
     * Mendapatkan inisial nama lengkap (maksimal 2 huruf)
     * Contoh: "Budi Santoso" -> "BS"
     * 
     * @param string $nama Nama lengkap
     * @return string Inisial
     */
    public static function getInisial(string $nama): string
    {
        $words = explode(' ', trim($nama));
        $inisial = '';
        
        if (count($words) >= 2) {
            $inisial = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        } elseif (count($words) == 1) {
            $inisial = strtoupper(substr($words[0], 0, 2));
        }
        
        return $inisial;
    }
}