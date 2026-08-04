<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-bar-graph-fill me-2 text-primary"></i>Rekapitulasi Laporan</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Laporan</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <!-- Form Filter Cetak Laporan -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-printer me-2"></i>Filter Laporan Sirkulasi</h6>
            </div>
            <div class="card-body p-4">
                <!-- target="_blank" digunakan agar laporan terbuka di tab baru -->
                <form action="<?= BASEURL; ?>/laporan/cetak" method="POST" target="_blank" id="formLaporan">
                    <?= Security::csrfField(); ?>
                    
                    <input type="hidden" name="jenis_laporan" value="sirkulasi">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="tgl_awal" class="form-label fw-semibold">Dari Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tgl_awal" name="tgl_awal" value="<?= date('Y-m-01'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tgl_akhir" class="form-label fw-semibold">Sampai Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status Transaksi</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Semua" selected>Semua Status Transaksi</option>
                            <option value="Dipinjam">Sedang Dipinjam</option>
                            <option value="Dikembalikan">Sudah Dikembalikan</option>
                            <option value="Terlambat">Terlambat (Belum Kembali)</option>
                        </select>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold shadow-sm" onclick="showLoadingToast()">
                        <i class="bi bi-printer-fill me-2"></i> Cetak Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Panel Informasi / Bantuan -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm bg-primary text-white" style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle-fill me-2"></i>Petunjuk Pencetakan</h5>
                <ul class="mb-0" style="line-height: 1.8;">
                    <li>Pilih rentang <strong>Tanggal Awal</strong> dan <strong>Tanggal Akhir</strong> untuk membatasi data yang ingin dicetak. Data diambil berdasarkan <em>Tanggal Pinjam</em>.</li>
                    <li>Gunakan filter <strong>Status Transaksi</strong> untuk menampilkan transaksi spesifik (contoh: Hanya yang terlambat).</li>
                    <li>Setelah tombol cetak ditekan, laporan akan terbuka di <strong>tab/jendela baru</strong>.</li>
                    <li>Pada halaman laporan, kotak dialog <em>Print</em> akan muncul otomatis. Anda bisa menyimpannya sebagai format <strong>PDF</strong> melalui opsi <em>Destination: Save as PDF</em> di browser Anda.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Memberikan feedback visual bahwa laporan sedang diproses
    function showLoadingToast() {
        // Menggunakan SweetAlert Toast (opsional karena form membuka tab baru)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        Toast.fire({
            icon: 'info',
            title: 'Mempersiapkan laporan di tab baru...'
        });
    }
</script>