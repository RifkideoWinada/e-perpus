<?php

/**
 * Class AnggotaModel
 * Menangani operasi database untuk tabel 'anggota' (Manajemen Anggota Perpustakaan).
 */
class AnggotaModel extends BaseModel
{
    private string $table = 'anggota';

    /**
     * Mengambil seluruh data anggota yang aktif.
     */
    public function getAllAnggota(): array
    {
        $query = "SELECT *, 
                         nomor_anggota AS nim, 
                         nomor_anggota AS nomor_anggota,
                         nama_lengkap AS nama_lengkap
                  FROM {$this->table} 
                  WHERE deleted_at IS NULL 
                  ORDER BY id DESC";
                  
        $this->query($query);
        return $this->resultSet();
    }

    /**
     * Mengambil satu data anggota berdasarkan ID.
     */
    public function getAnggotaById(int $id)
    {
        $query = "SELECT *, 
                         nomor_anggota AS nim, 
                         nomor_anggota AS nomor_anggota,
                         nama_lengkap AS nama_lengkap
                  FROM {$this->table} 
                  WHERE id = :id AND deleted_at IS NULL";
                  
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    /**
     * Mengecek apakah nomor_anggota / NIM sudah terdaftar (mencegah duplikasi).
     */
    public function isNimExist(string $nomor_anggota, ?int $id_pengecualian = null): bool
    {
        if ($id_pengecualian) {
            $this->query("SELECT id FROM {$this->table} WHERE nomor_anggota = :nomor_anggota AND id != :id AND deleted_at IS NULL");
            $this->bind(':nomor_anggota', $nomor_anggota);
            $this->bind(':id', $id_pengecualian, PDO::PARAM_INT);
        } else {
            $this->query("SELECT id FROM {$this->table} WHERE nomor_anggota = :nomor_anggota AND deleted_at IS NULL");
            $this->bind(':nomor_anggota', $nomor_anggota);
        }
        $this->execute();
        return $this->rowCount() > 0;
    }

    /**
     * Mengecek apakah anggota masih memiliki pinjaman buku aktif (belum dikembalikan).
     */
    public function isAnggotaMemilikiTanggungan(int $anggota_id): bool
    {
        $this->query("SELECT id FROM peminjaman WHERE anggota_id = :anggota_id AND status != 'Dikembalikan' AND deleted_at IS NULL");
        $this->bind(':anggota_id', $anggota_id, PDO::PARAM_INT);
        $this->execute();
        return $this->rowCount() > 0;
    }

    /**
     * Menambahkan data anggota baru.
     */
    public function tambahDataAnggota(array $data): int
    {
        $query = "INSERT INTO {$this->table} (nomor_anggota, nama_lengkap) 
                  VALUES (:nomor_anggota, :nama_lengkap)";
        
        $this->query($query);
        $this->bind(':nomor_anggota', $data['nim'] ?? $data['nomor_anggota']);
        $this->bind(':nama_lengkap', $data['nama_lengkap']);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Memperbarui data anggota.
     */
    public function ubahDataAnggota(array $data): int
    {
        $query = "UPDATE {$this->table} 
                  SET nomor_anggota = :nomor_anggota,
                      nama_lengkap = :nama_lengkap
                  WHERE id = :id";
                  
        $this->query($query);
        $this->bind(':nomor_anggota', $data['nim'] ?? $data['nomor_anggota']);
        $this->bind(':nama_lengkap', $data['nama_lengkap']);
        $this->bind(':id', $data['id'], PDO::PARAM_INT);
        
        $this->execute();
        return $this->rowCount();
    }

    /**
     * Menghapus anggota (Soft Delete).
     */
    public function hapusDataAnggota(int $id): int
    {
        $this->query("UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id");
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        return $this->rowCount();
    }
}