<?php

/**
 * Class BukuModel
 * Menangani operasi database untuk entitas 'buku'.
 */
class BukuModel extends BaseModel
{
    private string $table = 'buku';

    public function getAllBuku(): array
    {
        $query = "SELECT b.*, 
                         k.nama_kategori, 
                         r.nama_rak, 
                         p.nama_penulis, 
                         pn.nama_penerbit 
                  FROM {$this->table} b
                  LEFT JOIN kategori k ON b.kategori_id = k.id
                  LEFT JOIN rak r ON b.rak_id = r.id
                  LEFT JOIN penulis p ON b.penulis_id = p.id
                  LEFT JOIN penerbit pn ON b.penerbit_id = pn.id
                  WHERE b.deleted_at IS NULL 
                  ORDER BY b.created_at DESC";
                  
        $this->query($query);
        return $this->resultSet();
    }

    public function getBukuById(int $id)
    {
        $query = "SELECT b.*, 
                         k.nama_kategori, 
                         r.nama_rak, 
                         p.nama_penulis, 
                         pn.nama_penerbit 
                  FROM {$this->table} b
                  LEFT JOIN kategori k ON b.kategori_id = k.id
                  LEFT JOIN rak r ON b.rak_id = r.id
                  LEFT JOIN penulis p ON b.penulis_id = p.id
                  LEFT JOIN penerbit pn ON b.penerbit_id = pn.id
                  WHERE b.id = :id AND b.deleted_at IS NULL";
                  
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    public function isIsbnExist(string $isbn, ?int $id_pengecualian = null): bool
    {
        if ($id_pengecualian) {
            $this->query("SELECT id FROM {$this->table} WHERE isbn = :isbn AND id != :id AND deleted_at IS NULL");
            $this->bind(':isbn', $isbn);
            $this->bind(':id', $id_pengecualian, PDO::PARAM_INT);
        } else {
            $this->query("SELECT id FROM {$this->table} WHERE isbn = :isbn AND deleted_at IS NULL");
            $this->bind(':isbn', $isbn);
        }
        $this->execute();
        return $this->rowCount() > 0;
    }

    public function tambahDataBuku(array $data): int
    {
        $kode_buku = 'BK-' . date('YmdHis');

        $query = "INSERT INTO {$this->table} 
                  (kode_buku, judul, isbn, kategori_id, rak_id, penulis_id, penerbit_id, tahun_terbit, stok, deskripsi, cover) 
                  VALUES 
                  (:kode_buku, :judul, :isbn, :kategori_id, :rak_id, :penulis_id, :penerbit_id, :tahun_terbit, :stok, :deskripsi, :cover)";
        
        $this->query($query);
        $this->bind(':kode_buku', $kode_buku);
        $this->bind(':judul', $data['judul']);
        $this->bind(':isbn', $data['isbn'] !== '' ? $data['isbn'] : null);
        
        // PERBAIKAN: Mencegah nilai NULL pada kolom yang NOT NULL dengan fallback ke angka 1
        $this->bind(':kategori_id', !empty($data['kategori_id']) ? $data['kategori_id'] : 1, PDO::PARAM_INT);
        $this->bind(':rak_id', !empty($data['rak_id']) ? $data['rak_id'] : 1, PDO::PARAM_INT);
        $this->bind(':penulis_id', !empty($data['penulis_id']) && $data['penulis_id'] > 0 ? $data['penulis_id'] : 1, PDO::PARAM_INT);
        $this->bind(':penerbit_id', !empty($data['penerbit_id']) && $data['penerbit_id'] > 0 ? $data['penerbit_id'] : 1, PDO::PARAM_INT);
        
        $this->bind(':tahun_terbit', $data['tahun_terbit']);
        $this->bind(':stok', $data['jumlah_stok'] ?? 0, PDO::PARAM_INT); 
        $this->bind(':deskripsi', $data['deskripsi'] ?? '');
        $this->bind(':cover', $data['cover'] ?? 'default_book.jpg');
        
        $this->execute();
        return $this->rowCount();
    }

    public function ubahDataBuku(array $data): int
    {
        $query = "UPDATE {$this->table} 
                  SET judul = :judul, 
                      isbn = :isbn,
                      kategori_id = :kategori_id,
                      rak_id = :rak_id,
                      penulis_id = :penulis_id,
                      penerbit_id = :penerbit_id,
                      tahun_terbit = :tahun_terbit,
                      stok = :stok,
                      deskripsi = :deskripsi";

        if (isset($data['cover'])) {
            $query .= ", cover = :cover";
        }

        $query .= " WHERE id = :id";
        
        $this->query($query);
        $this->bind(':judul', $data['judul']);
        $this->bind(':isbn', $data['isbn'] !== '' ? $data['isbn'] : null);
        
        // PERBAIKAN: Mencegah nilai NULL pada update
        $this->bind(':kategori_id', !empty($data['kategori_id']) ? $data['kategori_id'] : 1, PDO::PARAM_INT);
        $this->bind(':rak_id', !empty($data['rak_id']) ? $data['rak_id'] : 1, PDO::PARAM_INT);
        $this->bind(':penulis_id', !empty($data['penulis_id']) && $data['penulis_id'] > 0 ? $data['penulis_id'] : 1, PDO::PARAM_INT);
        $this->bind(':penerbit_id', !empty($data['penerbit_id']) && $data['penerbit_id'] > 0 ? $data['penerbit_id'] : 1, PDO::PARAM_INT);
        
        $this->bind(':tahun_terbit', $data['tahun_terbit']);
        $this->bind(':stok', $data['jumlah_stok'] ?? 0, PDO::PARAM_INT);
        $this->bind(':deskripsi', $data['deskripsi'] ?? '');
        $this->bind(':id', $data['id'], PDO::PARAM_INT);
        
        if (isset($data['cover'])) {
            $this->bind(':cover', $data['cover']);
        }
        
        $this->execute();
        return $this->rowCount();
    }

    public function hapusDataBuku(int $id): int
    {
        $this->query("UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id");
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        return $this->rowCount();
    }

    public function isBukuTerpakai(int $id): bool
    {
        $this->query("SELECT id FROM peminjaman WHERE buku_id = :id AND status = 'Dipinjam' AND deleted_at IS NULL LIMIT 1");
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        return $this->rowCount() > 0;
    }

    public function updateStok(int $id, int $jumlah, string $operasi = 'kurang'): bool
    {
        if ($operasi === 'kurang') {
            $query = "UPDATE {$this->table} SET stok = stok - :jumlah WHERE id = :id AND stok >= :jumlah_cek";
            $this->query($query);
            $this->bind(':jumlah', $jumlah, PDO::PARAM_INT);
            $this->bind(':jumlah_cek', $jumlah, PDO::PARAM_INT);
            $this->bind(':id', $id, PDO::PARAM_INT);
        } else {
            $query = "UPDATE {$this->table} SET stok = stok + :jumlah WHERE id = :id";
            $this->query($query);
            $this->bind(':jumlah', $jumlah, PDO::PARAM_INT);
            $this->bind(':id', $id, PDO::PARAM_INT);
        }
        
        $this->execute();
        return $this->rowCount() > 0;
    }
}