<?php

/**
 * Class PenerbitModel
 * Menangani semua operasi database (CRUD) yang berkaitan dengan tabel 'penerbit'.
 * Digunakan sebagai master data penerbit buku di perpustakaan.
 */
class PenerbitModel extends BaseModel
{
    private string $table = 'penerbit';

    /**
     * Mengambil seluruh data penerbit yang aktif (tidak di-soft delete).
     * Diurutkan berdasarkan nama penerbit secara Ascending (A-Z).
     *
     * @return array Daftar penerbit
     */
    public function getAllPenerbit(): array
    {
        $query = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY nama_penerbit ASC";
        $this->query($query);
        return $this->resultSet();
    }

    /**
     * Mengambil satu data penerbit berdasarkan ID.
     *
     * @param int $id ID penerbit
     * @return mixed Array data penerbit atau false jika tidak ditemukan
     */
    public function getPenerbitById(int $id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id AND deleted_at IS NULL";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    /**
     * Menambahkan data penerbit baru ke dalam database.
     *
     * @param array $data Data dari form POST
     * @return int Jumlah baris yang terpengaruh
     */
    public function tambahDataPenerbit(array $data): int
    {
        $query = "INSERT INTO {$this->table} (nama_penerbit, alamat, telepon, email) 
                  VALUES (:nama_penerbit, :alamat, :telepon, :email)";
        
        $this->query($query);
        $this->bind(':nama_penerbit', $data['nama_penerbit']);
        $this->bind(':alamat', $data['alamat'] !== '' ? $data['alamat'] : null);
        $this->bind(':telepon', $data['telepon'] !== '' ? $data['telepon'] : null);
        $this->bind(':email', $data['email'] !== '' ? $data['email'] : null);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengubah data penerbit yang sudah ada di database.
     *
     * @param array $data Data dari form POST beserta ID
     * @return int Jumlah baris yang terpengaruh
     */
    public function ubahDataPenerbit(array $data): int
    {
        $query = "UPDATE {$this->table} 
                  SET nama_penerbit = :nama_penerbit, 
                      alamat = :alamat,
                      telepon = :telepon,
                      email = :email
                  WHERE id = :id";
        
        $this->query($query);
        $this->bind(':nama_penerbit', $data['nama_penerbit']);
        $this->bind(':alamat', $data['alamat'] !== '' ? $data['alamat'] : null);
        $this->bind(':telepon', $data['telepon'] !== '' ? $data['telepon'] : null);
        $this->bind(':email', $data['email'] !== '' ? $data['email'] : null);
        $this->bind(':id', $data['id'], PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Menghapus data penerbit menggunakan metode Soft Delete.
     *
     * @param int $id ID penerbit yang akan dihapus
     * @return int Jumlah baris yang terpengaruh
     */
    public function hapusDataPenerbit(int $id): int
    {
        $query = "UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id";
        
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengecek apakah penerbit ini sedang digunakan oleh tabel buku.
     *
     * @param int $id ID Penerbit
     * @return bool True jika sedang dipakai, False jika aman dihapus
     */
    public function isPenerbitTerpakai(int $id): bool
    {
        $query = "SELECT id FROM buku WHERE penerbit_id = :id AND deleted_at IS NULL LIMIT 1";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        
        return $this->rowCount() > 0;
    }
}