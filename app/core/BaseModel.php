<?php

require_once APP_PATH . '/config/Database.php';

/**
 * Class BaseModel
 * Kelas dasar (Base Model) yang akan di-extends oleh semua model spesifik.
 * Bertugas sebagai Database Wrapper untuk menyederhanakan eksekusi query 
 * dengan menggunakan PDO dan Prepared Statements untuk mencegah SQL Injection.
 */
class BaseModel
{
    protected PDO $db;
    protected PDOStatement $stmt;

    public function __construct()
    {
        // Instansiasi class Database dan dapatkan koneksinya
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Mempersiapkan query SQL (Prepared Statement)
     *
     * @param string $query String query SQL
     * @return void
     */
    public function query(string $query): void
    {
        $this->stmt = $this->db->prepare($query);
    }

    /**
     * Mengikat (binding) nilai ke parameter di dalam query secara aman
     *
     * @param string|int $param Nama parameter (contoh: ':id' atau ':nama')
     * @param mixed $value Nilai yang akan diikatkan
     * @param int|null $type Tipe data PDO (opsional, akan dideteksi otomatis jika null)
     * @return void
     */
    public function bind($param, $value, $type = null): void
    {
        // Deteksi tipe data secara otomatis jika tidak didefinisikan
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        
        // Bind value ke statement
        $this->stmt->bindValue($param, $value, $type);
    }

    /**
     * Mengeksekusi prepared statement
     *
     * @return bool Status keberhasilan eksekusi
     */
    public function execute(): bool
    {
        return $this->stmt->execute();
    }

    /**
     * Mengambil banyak baris data (kumpulan hasil)
     *
     * @return array Array of associative arrays
     */
    public function resultSet(): array
    {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil satu baris data tunggal
     *
     * @return mixed Associative array dari satu baris atau false jika tidak ada
     */
    public function single()
    {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Menghitung jumlah baris yang terpengaruh oleh operasi INSERT, UPDATE, atau DELETE
     *
     * @return int Jumlah baris
     */
    public function rowCount(): int
    {
        return $this->stmt->rowCount();
    }

    /**
     * Mendapatkan ID dari data yang baru saja di-insert (Auto Increment ID)
     *
     * @return string|false ID terakhir atau false jika gagal
     */
    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }

    /**
     * Memulai transaksi database (untuk operasi berantai yang butuh rollback jika gagal)
     *
     * @return bool
     */
    public function beginTransaction(): bool
    {
        return $this->db->beginTransaction();
    }

    /**
     * Menyimpan perubahan transaksi secara permanen
     *
     * @return bool
     */
    public function commit(): bool
    {
        return $this->db->commit();
    }

    /**
     * Membatalkan seluruh perubahan dalam transaksi jika terjadi kesalahan
     *
     * @return bool
     */
    public function rollBack(): bool
    {
        return $this->db->rollBack();
    }
}