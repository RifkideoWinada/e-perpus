<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-arrow-up-circle-fill me-2 text-warning"></i>Data Peminjaman</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Sirkulasi</a></li>
                <li class="breadcrumb-item active" aria-current="page">Peminjaman</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="<?= BASEURL; ?>/peminjaman/tambah" class="btn btn-warning shadow-sm fw-semibold text-dark">
            <i class="bi bi-plus-circle me-1"></i> Transaksi Peminjaman
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm border-top border-warning border-3">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Riwayat Sirkulasi Peminjaman</h6>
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
                    <?php if (isset($peminjaman) && is_array($peminjaman) && count($peminjaman) > 0) : ?>
                        
                        <?php 
                        $no = 1;
                        foreach ($peminjaman as $p) : 
                            $badgeClass = 'bg-secondary';
                            if($p['status'] === 'Dipinjam') $badgeClass = 'bg-warning text-dark';
                            elseif($p['status'] === 'Dikembalikan') $badgeClass = 'bg-success';
                            elseif($p['status'] === 'Terlambat') $badgeClass = 'bg-danger';
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><span class="badge bg-light text-dark border fw-normal" style="font-size: 0.8rem;"><?= Security::escape($p['kode_transaksi']); ?></span></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= Security::escape($p['nama_anggota']); ?></div>
                                    <div class="text-muted" style="font-size: 0.8rem;">No. Anggota: <?= Security::escape($p['nomor_anggota']); ?></div>
                                </td>
                                <td>
                                    <div class="text-dark" style="font-size: 0.9rem;"><?= Security::escape($p['judul_buku']); ?></div>
                                    <div class="text-muted" style="font-size: 0.8rem;">ISBN: <?= $p['isbn'] ? Security::escape($p['isbn']) : '-'; ?></div>
                                </td>
                                <td>
                                    <div style="font-size: 0.9rem;"><?= Formatter::formatTanggalIndo($p['batas_kembali']); ?></div>
                                </td>
                                <td>
                                    <span class="badge <?= $badgeClass; ?>"><?= Security::escape($p['status']); ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if($p['status'] !== 'Dikembalikan'): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger" 
                                            onclick="konfirmasiHapus('<?= BASEURL; ?>/peminjaman/hapus/<?= $p['id']; ?>', 'Transaksi <?= Security::escape($p['kode_transaksi']); ?>')"
                                            data-bs-toggle="tooltip" 
                                            title="Batalkan / Hapus Transaksi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <?php else: ?>
                                        <span class="text-success small"><i class="bi bi-check-all fs-5"></i> Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>