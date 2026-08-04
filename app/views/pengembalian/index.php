<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-arrow-down-circle-fill me-2 text-success"></i>Transaksi Pengembalian</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Sirkulasi</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pengembalian</li>
            </ol>
        </nav>
    </div>
</div>

<div class="alert alert-success bg-opacity-10 border-success border-start border-4 mb-4" role="alert">
    <i class="bi bi-info-circle-fill text-success me-2"></i>
    Tabel di bawah ini hanya menampilkan daftar peminjaman yang <strong>belum dikembalikan</strong>. Klik tombol <strong>Proses Kembali</strong> untuk menyelesaikan transaksi.
</div>

<div class="card border-0 shadow-sm border-top border-success border-3">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Daftar Peminjaman Aktif</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="12%">Kode Trx</th>
                        <th width="20%">Peminjam</th>
                        <th width="25%">Buku</th>
                        <th width="15%">Batas Kembali</th>
                        <th width="10%">Status</th>
                        <th class="text-center" width="13%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($peminjaman as $p) : 
                        $isTerlambat = ($p['status'] === 'Terlambat');
                        $badgeClass = $isTerlambat ? 'bg-danger' : 'bg-warning text-dark';
                    ?>
                        <tr class="<?= $isTerlambat ? 'table-danger border-bottom border-danger' : ''; ?>">
                            <td class="text-center"><?= $no++; ?></td>
                            <td><span class="badge bg-light text-dark border fw-normal" style="font-size: 0.8rem;"><?= Security::escape($p['kode_transaksi']); ?></span></td>
                            <td>
                                <div class="fw-semibold text-dark"><?= Security::escape($p['nama_anggota']); ?></div>
                                <div class="text-muted" style="font-size: 0.8rem;">NIM: <?= Security::escape($p['nim']); ?></div>
                            </td>
                            <td>
                                <div class="text-dark" style="font-size: 0.9rem;"><?= Security::escape($p['judul_buku']); ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold <?= $isTerlambat ? 'text-danger' : ''; ?>" style="font-size: 0.9rem;">
                                    <?= Formatter::formatTanggalIndo($p['batas_kembali']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $badgeClass; ?>"><?= Security::escape($p['status']); ?></span>
                            </td>
                            <td class="text-center">
                                <a href="<?= BASEURL; ?>/pengembalian/proses/<?= $p['id']; ?>" class="btn btn-sm btn-success fw-semibold shadow-sm">
                                    <i class="bi bi-box-arrow-in-down"></i> Proses
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($peminjaman)) : ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada transaksi peminjaman yang sedang berlangsung.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>