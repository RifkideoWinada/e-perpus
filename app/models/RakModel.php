<?php

/**
 * Class RakModel
 * Menangani semua operasi database (CRUD) yang berkaitan dengan tabel 'rak'.
 * Digunakan sebagai master data lokasi penyimpanan fisik buku di perpustakaan.
 */
class RakModel extends BaseModel
{
    private string $table = 'rak';

    /**
     * Mengambil seluruh data rak yang aktif (tidak di-soft delete).
     * Diurutkan berdasarkan nama rak secara Ascending (A-Z).
     *
     * @return array Daftar rak
     */
    public function getAllRak(): array
    {
        $query = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY nama_rak ASC";
        $this->query($query);
        return $this->resultSet();
    }

    /**
     * Mengambil satu data rak berdasarkan ID.
     *
     * @param int $id ID rak
     * @return mixed Array data rak atau false jika tidak ditemukan
     */
    public function getRakById(int $id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id AND deleted_at IS NULL";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    /**
     * Menambahkan data rak baru ke dalam database.
     *
     * @param array $data Data dari form POST
     * @return int Jumlah baris yang terpengaruh (1 jika sukses, 0 jika gagal)
     */
    public function tambahDataRak(array $data): int
    {
        $query = "INSERT INTO {$this->table} (nama_rak, lokasi) 
                  VALUES (:nama_rak, :lokasi)";
        
        $this->query($query);
        $this->bind(':nama_rak', $data['nama_rak']);
        $this->bind(':lokasi', $data['lokasi']);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengubah data rak yang sudah ada di database.
     *
     * @param array $data Data dari form POST beserta ID
     * @return int Jumlah baris yang terpengaruh
     */
    public function ubahDataRak(array $data): int
    {
        $query = "UPDATE {$this->table} 
                  SET nama_rak = :nama_rak, 
                      lokasi = :lokasi 
                  WHERE id = :id";
        
        $this->query($query);
        $this->bind(':nama_rak', $data['nama_rak']);
        $this->bind(':lokasi', $data['lokasi']);
        $this->bind(':id', $data['id'], PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Menghapus data rak menggunakan metode Soft Delete.
     * Data tidak benar-benar dihapus dari tabel, hanya diisi timestamp pada deleted_at.
     * Mencegah error constraint pada tabel buku.
     *
     * @param int $id ID rak yang akan dihapus
     * @return int Jumlah baris yang terpengaruh
     */
    public function hapusDataRak(int $id): int
    {
        $query = "UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id";
        
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengecek apakah rak ini sedang digunakan oleh tabel buku.
     * Mencegah penghapusan rak jika masih ada buku yang ditempatkan di rak tersebut.
     *
     * @param int $id ID Rak
     * @return bool True jika sedang dipakai, False jika aman dihapus
     */
    public function isRakTerpakai(int $id): bool
    {
        $query = "SELECT id FROM buku WHERE rak_id = :id AND deleted_at IS NULL LIMIT 1";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        
        return $this->rowCount() > 0;
    }
}