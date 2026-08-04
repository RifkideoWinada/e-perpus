<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Dashboard</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </nav>
    </div>
    <div>
        <span class="text-muted" style="font-size: 0.9rem;">
            <i class="bi bi-calendar-check me-1"></i> <?= Formatter::formatTanggalIndo(date('Y-m-d'), true); ?>
        </span>
    </div>
</div>

<!-- Welcome Banner -->
<div class="card bg-primary text-white mb-4 border-0 shadow-sm" style="background: linear-gradient(45deg, #0d6efd, #0dcaf0);">
    <div class="card-body p-4 d-flex align-items-center">
        <div class="me-4 d-none d-md-block">
            <i class="bi bi-person-workspace" style="font-size: 4rem; opacity: 0.8;"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1">Selamat Datang, <?= Security::escape($_SESSION['nama_lengkap']); ?>!</h4>
            <p class="mb-0" style="opacity: 0.9;">Anda login sebagai <strong><?= Security::escape($_SESSION['user_role']); ?></strong>. Berikut adalah ringkasan data perpustakaan hari ini.</p>
        </div>
    </div>
</div>

<!-- Statistik Cards Row -->
<div class="row g-4 mb-4">
    <!-- Total Buku -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1 text-uppercase" style="font-size: 0.8rem;">Total Buku</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= number_format($total_buku, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-journal-bookmark fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0">
                <a href="<?= BASEURL; ?>/buku" class="text-decoration-none small text-primary fw-semibold">Lihat Detail <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Total Anggota -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1 text-uppercase" style="font-size: 0.8rem;">Total Anggota</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= number_format($total_anggota, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0">
                <a href="<?= BASEURL; ?>/anggota" class="text-decoration-none small text-success fw-semibold">Lihat Detail <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1 text-uppercase" style="font-size: 0.8rem;">Peminjaman</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= number_format($total_peminjaman, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-arrow-up-circle fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0">
                <a href="<?= BASEURL; ?>/peminjaman" class="text-decoration-none small text-warning fw-semibold">Lihat Detail <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Peminjaman Terlambat -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1 text-uppercase" style="font-size: 0.8rem;">Terlambat</h6>
                        <h3 class="fw-bold mb-0 text-danger"><?= number_format($total_terlambat, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0">
                <a href="<?= BASEURL; ?>/pengembalian" class="text-decoration-none small text-danger fw-semibold">Tangani <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Data Row (Tabel & List) -->
<div class="row g-4">
    
    <!-- Peminjaman Terbaru -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Peminjaman Terbaru</h6>
                <a href="<?= BASEURL; ?>/peminjaman" class="btn btn-sm btn-outline-primary" style="font-size: 0.8rem;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3" style="font-size: 0.85rem;">Kode TRX</th>
                                <th style="font-size: 0.85rem;">Anggota</th>
                                <th style="font-size: 0.85rem;">Tgl Pinjam</th>
                                <th style="font-size: 0.85rem;">Tgl Kembali</th>
                                <th style="font-size: 0.85rem;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($peminjaman_terbaru)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data transaksi peminjaman.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($peminjaman_terbaru as $pinjam) : ?>
                                    <tr>
                                        <td class="px-3"><span class="badge bg-light text-dark border fw-normal"><?= Security::escape($pinjam['kode_transaksi']); ?></span></td>
                                        <td class="fw-semibold" style="font-size: 0.9rem;"><?= Security::escape($pinjam['nama_anggota']); ?></td>
                                        <td style="font-size: 0.9rem;"><?= Formatter::formatTanggalIndo($pinjam['tanggal_pinjam']); ?></td>
                                        <td style="font-size: 0.9rem;"><?= Formatter::formatTanggalIndo($pinjam['batas_kembali']); ?></td>
                                        <td>
                                            <?php 
                                                $badgeClass = 'bg-secondary';
                                                if($pinjam['status'] === 'Dipinjam') $badgeClass = 'bg-warning text-dark';
                                                elseif($pinjam['status'] === 'Dikembalikan') $badgeClass = 'bg-success';
                                                elseif($pinjam['status'] === 'Terlambat') $badgeClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?= $badgeClass; ?>"><?= Security::escape($pinjam['status']); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-activity me-2 text-success"></i>Aktivitas Sistem</h6>
            </div>
            <div class="card-body">
                <?php if (empty($aktivitas_terbaru)) : ?>
                    <div class="text-center text-muted my-4">Belum ada aktivitas tercatat.</div>
                <?php else : ?>
                    <div class="position-relative" style="border-left: 2px solid #e9ecef; margin-left: 10px; padding-left: 20px;">
                        <?php foreach ($aktivitas_terbaru as $log) : ?>
                            <div class="mb-4 position-relative">
                                <!-- Dot Timeline -->
                                <span class="position-absolute bg-primary rounded-circle" style="width: 12px; height: 12px; left: -27px; top: 4px; border: 2px solid #fff;"></span>
                                
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold text-dark" style="font-size: 0.9rem;">
                                        <?= Security::escape($log['nama_lengkap'] ?? 'Sistem'); ?>
                                    </span>
                                    <span class="text-muted" style="font-size: 0.75rem;">
                                        <?php 
                                            // Menghitung selisih waktu sederhana (time ago)
                                            $waktu_log = strtotime($log['created_at']);
                                            $sekarang = time();
                                            $selisih = $sekarang - $waktu_log;
                                            
                                            if ($selisih < 60) echo "Baru saja";
                                            elseif ($selisih < 3600) echo floor($selisih / 60) . " mnt lalu";
                                            elseif ($selisih < 86400) echo floor($selisih / 3600) . " jam lalu";
                                            else echo floor($selisih / 86400) . " hr lalu";
                                        ?>
                                    </span>
                                </div>
                                <p class="mb-1 text-muted" style="font-size: 0.85rem; line-height: 1.4;">
                                    <?= Security::escape($log['aktivitas']); ?>
                                </p>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">
                                    Modul: <?= Security::escape($log['modul']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>