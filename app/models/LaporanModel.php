<?php

/**
 * Class LaporanModel
 * Menangani query database khusus untuk kebutuhan rekapitulasi dan pembuatan laporan.
 * Memisahkan logika query kompleks dari model transaksional biasa.
 */
class LaporanModel extends BaseModel
{
    /**
     * Mengambil data rekapitulasi peminjaman berdasarkan rentang tanggal dan status.
     *
     * @param string $tgl_awal Tanggal awal periode (Format: Y-m-d)
     * @param string $tgl_akhir Tanggal akhir periode (Format: Y-m-d)
     * @param string $status Filter status ('Semua', 'Dipinjam', 'Dikembalikan', 'Terlambat')
     * @return array Data laporan sirkulasi
     */
    public function getLaporanSirkulasi(string $tgl_awal, string $tgl_akhir, string $status = 'Semua'): array
    {
        $query = "SELECT p.*, 
                         a.nama_lengkap as nama_anggota, 
                         a.nomor_anggota as nim, 
                         b.judul as judul_buku, 
                         b.isbn,
                         u.nama_lengkap as nama_petugas
                  FROM peminjaman p
                  JOIN anggota a ON p.anggota_id = a.id
                  JOIN buku b ON p.buku_id = b.id
                  JOIN users u ON p.user_id = u.id
                  WHERE DATE(p.tanggal_pinjam) BETWEEN :tgl_awal AND :tgl_akhir 
                  AND p.deleted_at IS NULL";

        // Tambahkan filter status jika bukan 'Semua'
        if ($status !== 'Semua') {
            $query .= " AND p.status = :status";
        }

        $query .= " ORDER BY p.tanggal_pinjam ASC, p.id ASC";

        $this->query($query);
        $this->bind(':tgl_awal', $tgl_awal);
        $this->bind(':tgl_akhir', $tgl_akhir);
        
        if ($status !== 'Semua') {
            $this->bind(':status', $status);
        }

        return $this->resultSet();
    }
}