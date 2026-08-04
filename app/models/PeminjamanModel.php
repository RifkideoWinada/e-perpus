<?php

/**
 * Class PeminjamanModel
 * Menangani semua operasi database (CRUD) yang berkaitan dengan transaksi sirkulasi.
 * Termasuk peminjaman, pengembalian, dan riwayat transaksi.
 */
class PeminjamanModel extends BaseModel
{
    private string $table = 'peminjaman';

    /**
     * Membuat kode transaksi unik otomatis.
     * Format: TRX-Ymd-His
     *
     * @return string Kode Transaksi
     */
    public function generateKodeTransaksi(): string
    {
        return 'TRX-' . date('Ymd-His');
    }

    /**
     * Mengambil seluruh data peminjaman beserta relasinya (Anggota, Buku, User/Petugas).
     *
     * @return array Daftar peminjaman
     */
    public function getAllPeminjaman(): array
    {
        $query = "SELECT p.*, 
                         a.nama_lengkap as nama_anggota, 
                         a.nomor_anggota,
                         a.nomor_anggota as nim,
                         b.judul as judul_buku,
                         b.isbn,
                         u.nama_lengkap as nama_petugas
                  FROM {$this->table} p
                  JOIN anggota a ON p.anggota_id = a.id
                  JOIN buku b ON p.buku_id = b.id
                  JOIN users u ON p.user_id = u.id
                  WHERE p.deleted_at IS NULL 
                  ORDER BY p.created_at DESC";
                  
        $this->query($query);
        return $this->resultSet();
    }
    
    /**
     * Mengambil data peminjaman yang masih aktif (belum dikembalikan).
     *
     * @return array Daftar peminjaman aktif
     */
    public function getPeminjamanAktif(): array
    {
        $query = "SELECT p.*, 
                         a.nama_lengkap as nama_anggota, 
                         a.nomor_anggota,
                         a.nomor_anggota as nim,
                         b.judul as judul_buku
                  FROM {$this->table} p
                  JOIN anggota a ON p.anggota_id = a.id
                  JOIN buku b ON p.buku_id = b.id
                  WHERE p.deleted_at IS NULL AND p.status IN ('Dipinjam', 'Terlambat')
                  ORDER BY p.tanggal_pinjam ASC";
                  
        $this->query($query);
        return $this->resultSet();
    }

    /**
     * Mengambil satu data peminjaman berdasarkan ID.
     *
     * @param int $id ID Transaksi
     * @return mixed Array data transaksi atau false
     */
    public function getPeminjamanById(int $id)
    {
        $query = "SELECT p.*, 
                         a.nama_lengkap as nama_anggota,
                         a.nomor_anggota,
                         a.nomor_anggota as nim,
                         b.judul as judul_buku
                  FROM {$this->table} p
                  JOIN anggota a ON p.anggota_id = a.id
                  JOIN buku b ON p.buku_id = b.id
                  WHERE p.id = :id AND p.deleted_at IS NULL";
                  
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    /**
     * Menyimpan transaksi peminjaman baru ke database.
     *
     * @param array $data Data transaksi
     * @return int Jumlah baris yang terpengaruh
     */
    public function tambahDataPeminjaman(array $data): int
    {
        $query = "INSERT INTO {$this->table} 
                  (kode_transaksi, anggota_id, buku_id, user_id, tanggal_pinjam, batas_kembali, status, catatan) 
                  VALUES 
                  (:kode_transaksi, :anggota_id, :buku_id, :user_id, :tanggal_pinjam, :batas_kembali, :status, :catatan)";
        
        $this->query($query);
        $this->bind(':kode_transaksi', $data['kode_transaksi']);
        $this->bind(':anggota_id', $data['anggota_id']);
        $this->bind(':buku_id', $data['buku_id']);
        $this->bind(':user_id', $data['user_id']);
        $this->bind(':tanggal_pinjam', $data['tanggal_pinjam']);
        $this->bind(':batas_kembali', $data['batas_kembali']);
        $this->bind(':status', 'Dipinjam');
        $this->bind(':catatan', isset($data['keterangan']) && $data['keterangan'] !== '' ? $data['keterangan'] : null);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Memproses pengembalian buku dan denda (jika ada).
     *
     * @param array $data Data pengembalian
     * @return int Jumlah baris yang terpengaruh
     */
    public function prosesPengembalian(array $data): int
    {
        $query = "UPDATE {$this->table} 
                  SET status = 'Dikembalikan',
                      catatan = CONCAT(IFNULL(catatan, ''), ' | Tgl Kembali: ', :tanggal_kembali, ' | Denda: ', :denda, ' | Kondisi: ', :kondisi_buku_kembali)
                  WHERE id = :id";
                  
        $this->query($query);
        $this->bind(':tanggal_kembali', $data['tanggal_kembali']);
        $this->bind(':denda', $data['denda']);
        $this->bind(':kondisi_buku_kembali', $data['kondisi_buku_kembali']);
        $this->bind(':id', $data['id'], PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Memperbarui status peminjaman menjadi 'Terlambat' secara massal.
     * Biasanya dipanggil saat cronjob atau ketika halaman dashboard dimuat.
     *
     * @return void
     */
    public function updateStatusTerlambatOtomatis(): void
    {
        $query = "UPDATE {$this->table} 
                  SET status = 'Terlambat' 
                  WHERE status = 'Dipinjam' 
                  AND batas_kembali < CURRENT_DATE 
                  AND deleted_at IS NULL";
        
        $this->query($query);
        $this->execute();
    }

    /**
     * Menghapus riwayat transaksi (Soft Delete).
     *
     * @param int $id ID Transaksi
     * @return int
     */
    public function hapusDataPeminjaman(int $id): int
    {
        $this->query("UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id");
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        return $this->rowCount();
    }
}