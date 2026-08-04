<?php

/**
 * Class DashboardModel
 * Model ini bertanggung jawab untuk mengambil data-data statistik dan ringkasan 
 * dari berbagai tabel di database untuk ditampilkan di halaman Dashboard.
 */
class DashboardModel extends BaseModel
{
    /**
     * Mengambil total judul buku yang tersedia (tidak termasuk yang di-soft delete)
     *
     * @return int Total buku
     */
    public function getTotalBuku(): int
    {
        $this->query("SELECT COUNT(id) as total FROM buku WHERE deleted_at IS NULL");
        $result = $this->single();
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Mengambil total anggota yang terdaftar (tidak termasuk yang di-soft delete)
     *
     * @return int Total anggota
     */
    public function getTotalAnggota(): int
    {
        $this->query("SELECT COUNT(id) as total FROM anggota WHERE deleted_at IS NULL");
        $result = $this->single();
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Mengambil total seluruh transaksi peminjaman
     *
     * @return int Total peminjaman
     */
    public function getTotalPeminjaman(): int
    {
        $this->query("SELECT COUNT(id) as total FROM peminjaman WHERE deleted_at IS NULL");
        $result = $this->single();
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Mengambil total transaksi pengembalian buku
     *
     * @return int Total pengembalian
     */
    public function getTotalPengembalian(): int
    {
        $this->query("SELECT COUNT(id) as total FROM pengembalian WHERE deleted_at IS NULL");
        $result = $this->single();
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Mengambil total transaksi peminjaman yang berstatus 'Terlambat'
     *
     * @return int Total peminjaman terlambat
     */
    public function getTotalTerlambat(): int
    {
        $this->query("SELECT COUNT(id) as total FROM peminjaman WHERE status = 'Terlambat' AND deleted_at IS NULL");
        $result = $this->single();
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Mengambil daftar transaksi peminjaman terbaru
     *
     * @param int $limit Jumlah data maksimal yang ingin diambil
     * @return array Daftar peminjaman terbaru
     */
    public function getPeminjamanTerbaru(int $limit = 5): array
    {
        // Mengambil data peminjaman beserta nama anggota, diurutkan dari yang paling baru (DESC)
        $query = "SELECT p.kode_transaksi, p.tanggal_pinjam, p.batas_kembali, p.status, a.nama_lengkap as nama_anggota 
                  FROM peminjaman p 
                  JOIN anggota a ON p.anggota_id = a.id 
                  WHERE p.deleted_at IS NULL 
                  ORDER BY p.created_at DESC 
                  LIMIT :limit";
                  
        $this->query($query);
        // Penting: Limit harus dibinding sebagai tipe integer agar tidak terjadi error SQL syntax
        $this->bind(':limit', $limit, PDO::PARAM_INT);
        
        return $this->resultSet();
    }

    /**
     * Mengambil daftar log aktivitas terbaru dari seluruh pengguna
     *
     * @param int $limit Jumlah data maksimal yang ingin diambil
     * @return array Daftar log aktivitas terbaru
     */
    public function getAktivitasTerbaru(int $limit = 5): array
    {
        // Menggunakan LEFT JOIN karena ada kemungkinan log aktivitas dibuat oleh sistem 
        // atau user yang sudah dihapus secara permanen.
        $query = "SELECT l.aktivitas, l.modul, l.created_at, u.nama_lengkap, u.foto 
                  FROM log_aktivitas l 
                  LEFT JOIN users u ON l.user_id = u.id 
                  ORDER BY l.created_at DESC 
                  LIMIT :limit";
                  
        $this->query($query);
        $this->bind(':limit', $limit, PDO::PARAM_INT);
        
        return $this->resultSet();
    }
}