<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul; ?></title>
    
    <!-- Bootstrap CSS (Diperlukan untuk styling tabel yang rapi) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Styling khusus untuk mode cetak (Kertas A4/Landscape) */
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000;
            background-color: #fff;
        }
        
        .cetak-header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .cetak-header h2 {
            font-size: 18pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        
        .cetak-header p {
            margin: 5px 0 0 0;
            font-size: 12pt;
        }

        .laporan-info {
            margin-bottom: 20px;
            font-size: 12pt;
        }

        .table-laporan {
            width: 100%;
            border-collapse: collapse;
        }

        .table-laporan th, .table-laporan td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: middle;
        }

        .table-laporan th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            -webkit-print-color-adjust: exact; /* Memaksa warna background tercetak */
        }

        .ttd-container {
            margin-top: 50px;
            width: 300px;
            float: right;
            text-align: center;
        }

        /* Menyembunyikan elemen yang tidak perlu saat di-print */
        @media print {
            .no-print {
                display: none !important;
            }
            @page {
                size: landscape; /* Orientasi kertas lanskap untuk tabel lebar */
                margin: 2cm;
            }
        }
    </style>
</head>
<body onload="window.print()"> <!-- Script onload akan otomatis memunculkan dialog print -->

    <div class="container-fluid mt-4">
        
        <!-- Tombol Bantuan Print (Tidak akan ikut tercetak berkat class no-print) -->
        <div class="no-print mb-4 text-center">
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Dokumen</button>
            <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
            <div class="text-muted small mt-2">Tekan <strong>Ctrl + P</strong> untuk mencetak. Pastikan opsi <em>Background graphics</em> aktif.</div>
        </div>

        <!-- Header Kop Laporan -->
        <div class="cetak-header">
            <h2><?= APP_NAME; ?></h2>
            <p>Sistem Informasi Manajemen Perpustakaan Terpadu</p>
            <p>Jalan Contoh Alamat No. 123, Kota, Provinsi, Kode Pos 12345</p>
        </div>

        <!-- Judul dan Meta Informasi Laporan -->
        <h4 class="text-center fw-bold mb-4" style="text-decoration: underline;">LAPORAN SIRKULASI PEMINJAMAN</h4>
        
        <div class="row laporan-info">
            <div class="col-6">
                <table class="table-borderless">
                    <tr>
                        <td width="130"><strong>Periode Tanggal</strong></td>
                        <td width="10">:</td>
                        <td><?= Formatter::formatTanggalIndo($tgl_awal); ?> s.d <?= Formatter::formatTanggalIndo($tgl_akhir); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status Transaksi</strong></td>
                        <td>:</td>
                        <td><?= Security::escape($status); ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-6 text-end">
                <table class="table-borderless float-end">
                    <tr>
                        <td width="130"><strong>Tanggal Cetak</strong></td>
                        <td width="10">:</td>
                        <td><?= Formatter::formatTanggalIndo(date('Y-m-d')); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Dicetak Oleh</strong></td>
                        <td>:</td>
                        <td><?= Security::escape($petugas); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Tabel Data Laporan -->
        <table class="table-laporan">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="12%">Kode Transaksi</th>
                    <th width="15%">Peminjam (NIM)</th>
                    <th width="20%">Judul Buku</th>
                    <th width="12%">Tgl Pinjam</th>
                    <th width="12%">Batas Kembali</th>
                    <th width="12%">Tgl Kembali</th>
                    <th width="6%">Status</th>
                    <th width="6%">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($laporan)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">Tidak ada data transaksi pada periode dan status tersebut.</td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $no = 1;
                    $total_denda = 0;
                    foreach ($laporan as $row): 
                        $total_denda += $row['denda'];
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= Security::escape($row['kode_transaksi']); ?></td>
                            <td><?= Security::escape($row['nama_anggota']); ?><br><small>(<?= Security::escape($row['nim']); ?>)</small></td>
                            <td><?= Security::escape($row['judul_buku']); ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($row['batas_kembali'])); ?></td>
                            <td class="text-center">
                                <?= $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-'; ?>
                            </td>
                            <td class="text-center"><?= Security::escape($row['status']); ?></td>
                            <td class="text-end text-nowrap">Rp <?= number_format($row['denda'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <!-- Baris Total -->
                    <tr>
                        <td colspan="8" class="text-end fw-bold">TOTAL DENDA :</td>
                        <td class="text-end fw-bold text-nowrap">Rp <?= number_format($total_denda, 0, ',', '.'); ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Tempat Tanda Tangan -->
        <div class="ttd-container">
            <p style="margin-bottom: 70px;">Mengetahui,<br>Kepala Perpustakaan</p>
            <p class="fw-bold" style="text-decoration: underline; margin-bottom: 0;">_______________________</p>
            <p>NIP. ..................................</p>
        </div>

    </div>
</body>
</html>