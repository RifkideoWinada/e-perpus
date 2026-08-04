<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-cart-plus me-2 text-warning"></i>Transaksi Peminjaman</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/peminjaman" class="text-decoration-none">Peminjaman</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Transaksi</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="<?= BASEURL; ?>/peminjaman" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm border-top border-warning border-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark">Formulir Peminjaman Buku</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASEURL; ?>/peminjaman/simpan" method="POST">
                    <?= Security::csrfField(); ?>
                    
                    <div class="alert alert-info bg-opacity-10 border-info border-start border-4 mb-4" role="alert">
                        <i class="bi bi-info-circle-fill text-info me-2"></i>
                        Pastikan data anggota dan stok buku tersedia sebelum memproses transaksi.
                    </div>

                    <div class="mb-4">
                        <label for="anggota_id" class="form-label fw-semibold">Pilih Anggota (Peminjam) <span class="text-danger">*</span></label>
                        <select class="form-select select2-init" id="anggota_id" name="anggota_id" required>
                            <option value="" selected disabled>-- Ketik NIM atau Nama Anggota --</option>
                            <?php foreach ($anggota as $a) : ?>
                                <option value="<?= $a['id']; ?>"><?= Security::escape($a['nim'] . ' - ' . $a['nama_lengkap']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="buku_id" class="form-label fw-semibold">Pilih Buku <span class="text-danger">*</span></label>
                        <select class="form-select select2-init" id="buku_id" name="buku_id" required>
                            <option value="" selected disabled>-- Ketik ISBN atau Judul Buku --</option>
                            <?php foreach ($buku as $b) : ?>
                                <!-- Hanya tampilkan buku yang stoknya lebih dari 0 -->
                                <?php if($b['stok'] > 0): ?>
                                    <!-- PERBAIKAN: Ubah jumlah_stok menjadi stok di bawah ini -->
                                    <option value="<?= $b['id']; ?>"><?= Security::escape($b['isbn'] . ' - ' . $b['judul'] . ' (Stok: ' . $b['stok'] . ')'); ?></option>
                                <?php else: ?>
                                    <option value="" disabled><?= Security::escape($b['isbn'] . ' - ' . $b['judul']); ?> (Stok Habis)</option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="tanggal_pinjam" class="form-label fw-semibold">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" class="form-control bg-light" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= date('Y-m-d'); ?>" readonly required>
                        </div>
                        <div class="col-md-6">
                            <label for="batas_kembali" class="form-label fw-semibold">Batas Pengembalian <span class="text-danger">*</span></label>
                            <!-- Default batas pengembalian adalah 7 hari dari sekarang -->
                            <input type="date" class="form-control" id="batas_kembali" name="batas_kembali" value="<?= date('Y-m-d', strtotime('+7 days')); ?>" required>
                            <div class="form-text">Default masa pinjam adalah 7 hari.</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-semibold">Catatan / Keterangan Tambahan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Contoh: Buku dipinjam untuk keperluan tugas akhir..."></textarea>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <button type="reset" class="btn btn-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-warning fw-semibold text-dark"><i class="bi bi-save me-1"></i> Proses Peminjaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan library Select2 untuk dropdown yang bisa di-search -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Inisialisasi Select2 pada form ini
    document.addEventListener('DOMContentLoaded', function() {
        $('.select2-init').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: $(this).data('placeholder')
        });
    });
</script>