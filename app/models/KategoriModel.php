<?php

/**
 * Class KategoriModel
 * Menangani semua operasi database (CRUD) yang berkaitan dengan tabel 'kategori'.
 * Digunakan sebagai master data klasifikasi buku.
 */
class KategoriModel extends BaseModel
{
    private string $table = 'kategori';

    /**
     * Mengambil seluruh data kategori yang aktif (tidak dihapus/soft delete)
     * Diurutkan berdasarkan nama kategori secara Ascending (A-Z)
     *
     * @return array Daftar kategori
     */
    public function getAllKategori(): array
    {
        $query = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY nama_kategori ASC";
        $this->query($query);
        return $this->resultSet();
    }

    /**
     * Mengambil satu data kategori berdasarkan ID
     *
     * @param int $id ID kategori
     * @return mixed Array data kategori atau false jika tidak ditemukan
     */
    public function getKategoriById(int $id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id AND deleted_at IS NULL";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    /**
     * Mengecek apakah kode kategori sudah digunakan.
     * Mencegah duplikasi kode kategori (Unique Constraint).
     *
     * @param string $kode_kategori Kode yang akan dicek
     * @param int|null $id_pengecualian ID yang diabaikan (digunakan saat proses Edit)
     * @return bool True jika sudah ada, False jika belum ada (Aman)
     */
    public function isKodeExist(string $kode_kategori, ?int $id_pengecualian = null): bool
    {
        if ($id_pengecualian) {
            $query = "SELECT id FROM {$this->table} WHERE kode_kategori = :kode_kategori AND id != :id AND deleted_at IS NULL";
            $this->query($query);
            $this->bind(':kode_kategori', $kode_kategori);
            $this->bind(':id', $id_pengecualian, PDO::PARAM_INT);
        } else {
            $query = "SELECT id FROM {$this->table} WHERE kode_kategori = :kode_kategori AND deleted_at IS NULL";
            $this->query($query);
            $this->bind(':kode_kategori', $kode_kategori);
        }

        $this->execute();
        return $this->rowCount() > 0;
    }

    /**
     * Menambahkan data kategori baru ke dalam database
     *
     * @param array $data Data dari form POST
     * @return int Jumlah baris yang terpengaruh (1 jika sukses, 0 jika gagal)
     */
    public function tambahDataKategori(array $data): int
    {
        $query = "INSERT INTO {$this->table} (nama_kategori, kode_kategori) 
                  VALUES (:nama_kategori, :kode_kategori)";
        
        $this->query($query);
        $this->bind(':nama_kategori', $data['nama_kategori']);
        $this->bind(':kode_kategori', $data['kode_kategori']);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengubah data kategori yang sudah ada
     *
     * @param array $data Data dari form POST beserta ID
     * @return int Jumlah baris yang terpengaruh
     */
    public function ubahDataKategori(array $data): int
    {
        $query = "UPDATE {$this->table} 
                  SET nama_kategori = :nama_kategori, 
                      kode_kategori = :kode_kategori 
                  WHERE id = :id";
        
        $this->query($query);
        $this->bind(':nama_kategori', $data['nama_kategori']);
        $this->bind(':kode_kategori', $data['kode_kategori']);
        $this->bind(':id', $data['id'], PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Menghapus data kategori menggunakan metode Soft Delete.
     * Data tidak benar-benar dihapus dari tabel, hanya kolom deleted_at yang diisi timestamp.
     * Mencegah error foreign key pada tabel buku.
     *
     * @param int $id ID kategori yang akan dihapus
     * @return int Jumlah baris yang terpengaruh
     */
    public function hapusDataKategori(int $id): int
    {
        $query = "UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id";
        
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Mengecek apakah kategori ini sedang digunakan oleh tabel buku.
     * Digunakan sebelum melakukan penghapusan untuk memberikan peringatan.
     *
     * @param int $id ID Kategori
     * @return bool True jika sedang dipakai, False jika aman dihapus
     */
    public function isKategoriTerpakai(int $id): bool
    {
        $query = "SELECT id FROM buku WHERE kategori_id = :id AND deleted_at IS NULL LIMIT 1";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        
        return $this->rowCount() > 0;
    }
}