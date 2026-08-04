<?php

/**
 * Class PenulisModel
 * Menangani semua operasi database (CRUD) yang berkaitan dengan tabel 'penulis'.
 * Digunakan sebagai master data penulis buku di perpustakaan.
 */
class PenulisModel extends BaseModel
{
    private string $table = 'penulis';

    /**
     * Mengambil seluruh data penulis yang aktif (tidak di-soft delete).
     * Diurutkan berdasarkan nama penulis secara Ascending (A-Z).
     *
     * @return array Daftar penulis
     */
    public function getAllPenulis(): array
    {
        $query = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY nama_penulis ASC";
        $this->query($query);
        return $this->resultSet();
    }

    /**
     * Mengambil satu data penulis berdasarkan ID.
     *
     * @param int $id ID penulis
     * @return mixed Array data penulis atau false jika tidak ditemukan
     */
    public function getPenulisById(int $id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id AND deleted_at IS NULL";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    /**
     * Menambahkan data penulis baru ke dalam database.
     *
     * @param array $data Data dari form POST
     * @return int Jumlah baris yang terpengaruh (1 jika sukses, 0 jika gagal)
     */
    public function tambahDataPenulis(array $data): int
    {
        $query = "INSERT INTO {$this->table} (nama_penulis, email, biografi) 
                  VALUES (:nama_penulis, :email, :biografi)";
        
        $this->query($query);
        $this->bind(':nama_penulis', $data['nama_penulis']);
        $this->bind(':email', $data['email'] !== '' ? $data['email'] : null);
        $this->bind(':biografi', $data['biografi'] !== '' ? $data['biografi'] : null);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengubah data penulis yang sudah ada di database.
     *
     * @param array $data Data dari form POST beserta ID
     * @return int Jumlah baris yang terpengaruh
     */
    public function ubahDataPenulis(array $data): int
    {
        $query = "UPDATE {$this->table} 
                  SET nama_penulis = :nama_penulis, 
                      email = :email,
                      biografi = :biografi
                  WHERE id = :id";
        
        $this->query($query);
        $this->bind(':nama_penulis', $data['nama_penulis']);
        $this->bind(':email', $data['email'] !== '' ? $data['email'] : null);
        $this->bind(':biografi', $data['biografi'] !== '' ? $data['biografi'] : null);
        $this->bind(':id', $data['id'], PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Menghapus data penulis menggunakan metode Soft Delete.
     *
     * @param int $id ID penulis yang akan dihapus
     * @return int Jumlah baris yang terpengaruh
     */
    public function hapusDataPenulis(int $id): int
    {
        $query = "UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id";
        
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengecek apakah penulis ini sedang digunakan oleh tabel buku.
     *
     * @param int $id ID Penulis
     * @return bool True jika sedang dipakai, False jika aman dihapus
     */
    public function isPenulisTerpakai(int $id): bool
    {
        $query = "SELECT id FROM buku WHERE penulis_id = :id AND deleted_at IS NULL LIMIT 1";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        
        return $this->rowCount() > 0;
    }
}