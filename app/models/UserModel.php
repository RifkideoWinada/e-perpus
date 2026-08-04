<?php

/**
 * Class UserModel
 * Menangani operasi database untuk tabel 'users' (Manajemen Pengguna Sistem).
 */
class UserModel extends BaseModel
{
    private string $table = 'users';

    public function getAllUsers(): array
    {
        // Trik SQL: Mengubah role_id menjadi teks agar tidak error di View HTML
        $query = "SELECT *, 
                         CASE 
                            WHEN role_id = 1 THEN 'Administrator'
                            WHEN role_id = 2 THEN 'Petugas'
                            ELSE 'Member'
                         END AS role
                  FROM {$this->table} 
                  WHERE deleted_at IS NULL 
                  ORDER BY created_at DESC";
        $this->query($query);
        return $this->resultSet();
    }

    public function getUserById(int $id)
    {
        // Trik SQL yang sama untuk mengambil satu user
        $query = "SELECT *,
                         CASE 
                            WHEN role_id = 1 THEN 'Administrator'
                            WHEN role_id = 2 THEN 'Petugas'
                            ELSE 'Member'
                         END AS role 
                  FROM {$this->table} 
                  WHERE id = :id AND deleted_at IS NULL";
        $this->query($query);
        $this->bind(':id', $id, PDO::PARAM_INT);
        return $this->single();
    }

    public function isUsernameExist(string $username, ?int $id_pengecualian = null): bool
    {
        if ($id_pengecualian) {
            $this->query("SELECT id FROM {$this->table} WHERE username = :username AND id != :id AND deleted_at IS NULL");
            $this->bind(':username', $username);
            $this->bind(':id', $id_pengecualian, PDO::PARAM_INT);
        } else {
            $this->query("SELECT id FROM {$this->table} WHERE username = :username AND deleted_at IS NULL");
            $this->bind(':username', $username);
        }
        $this->execute();
        return $this->rowCount() > 0;
    }

    public function tambahDataUser(array $data): int
    {
        // PERBAIKAN: role diganti menjadi role_id
        $query = "INSERT INTO {$this->table} (username, password, nama_lengkap, email, role_id, foto) 
                  VALUES (:username, :password, :nama_lengkap, :email, :role_id, :foto)";
        
        $this->query($query);
        $this->bind(':username', $data['username']);
        $this->bind(':password', $data['password']);
        $this->bind(':nama_lengkap', $data['nama_lengkap']);
        $this->bind(':email', $data['email'] !== '' ? $data['email'] : null);
        
        // Memastikan yang masuk ke database adalah angka, bukan teks
        $role_id = 2; // Default Petugas
        if (isset($data['role_id'])) {
            $role_id = $data['role_id'];
        } elseif (isset($data['role'])) {
            $role_id = ($data['role'] === 'Administrator' || $data['role'] === 'Super Admin') ? 1 : 2;
        }
        $this->bind(':role_id', $role_id);
        
        $this->bind(':foto', $data['foto']);
        
        $this->execute();
        return $this->rowCount();
    }

    public function ubahDataUser(array $data): int
    {
        // PERBAIKAN UTAMA: Update `role` dihapus. 
        // Pengguna tidak boleh (dan tidak butuh) mengubah hak akses dari profil!
        $query = "UPDATE {$this->table} 
                  SET nama_lengkap = :nama_lengkap, 
                      email = :email";
        
        if (!empty($data['password'])) {
            $query .= ", password = :password";
        }
        if (isset($data['foto'])) {
            $query .= ", foto = :foto";
        }
        
        // Untuk fitur Manajemen User (hanya Admin yang bisa mengirim role_id)
        if (isset($data['role_id'])) {
            $query .= ", role_id = :role_id";
        }

        $query .= " WHERE id = :id";

        $this->query($query);
        $this->bind(':nama_lengkap', $data['nama_lengkap']);
        
        // Pastikan null aman tersimpan jika email dikosongkan
        $this->bind(':email', $data['email'] !== '' ? $data['email'] : null); 
        $this->bind(':id', $data['id'], PDO::PARAM_INT);

        if (!empty($data['password'])) {
            $this->bind(':password', $data['password']);
        }
        if (isset($data['foto'])) {
            $this->bind(':foto', $data['foto']);
        }
        if (isset($data['role_id'])) {
            $this->bind(':role_id', $data['role_id']);
        }

        $this->execute();
        return $this->rowCount();
    }

    public function hapusDataUser(int $id): int
    {
        $this->query("UPDATE {$this->table} SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id");
        $this->bind(':id', $id, PDO::PARAM_INT);
        $this->execute();
        return $this->rowCount();
    }
}