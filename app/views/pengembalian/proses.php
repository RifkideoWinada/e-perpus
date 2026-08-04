<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Proses Pengembalian</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/pengembalian" class="text-decoration-none">Pengembalian</a></li>
                <li class="breadcrumb-item active" aria-current="page">Proses</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="<?= BASEURL; ?>/pengembalian" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <!-- Kolom Kiri: Detail Peminjaman (Read Only) -->
    <div class="col-lg-5 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light py-3">
                <h6 class="mb-0 fw-bold text-dark">Informasi Transaksi</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td width="40%" class="text-muted fw-semibold">Kode Transaksi</td>
                        <td width="5%">:</td>
                        <td class="fw-bold text-dark"><?= Security::escape($transaksi['kode_transaksi']); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Peminjam</td>
                        <td>:</td>
                        <td class="text-dark"><?= Security::escape($transaksi['nama_anggota']); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Buku</td>
                        <td>:</td>
                        <td class="text-dark"><?= Security::escape($transaksi['judul_buku']); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Tanggal Pinjam</td>
                        <td>:</td>
                        <td class="text-dark"><?= Formatter::formatTanggalIndo($transaksi['tanggal_pinjam']); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Batas Kembali</td>
                        <td>:</td>
                        <td class="text-dark fw-bold text-primary"><?= Formatter::formatTanggalIndo($transaksi['batas_kembali']); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Status Saat Ini</td>
                        <td>:</td>
                        <td>
                            <?php if ($transaksi['status'] === 'Terlambat'): ?>
                                <span class="badge bg-danger">Terlambat</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Pengembalian -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm border-top border-success border-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark">Formulir Penyelesaian Transaksi</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASEURL; ?>/pengembalian/simpan" method="POST" id="formPengembalian">
                    <?= Security::csrfField(); ?>
                    <input type="hidden" name="id" value="<?= $transaksi['id']; ?>">
                    <input type="hidden" name="buku_id" value="<?= $transaksi['buku_id']; ?>">
                    <input type="hidden" name="kode_transaksi" value="<?= Security::escape($transaksi['kode_transaksi']); ?>">
                    
                    <!-- Simpan data batas kembali untuk keperluan perhitungan JS -->
                    <input type="hidden" id="js_batas_kembali" value="<?= $transaksi['batas_kembali']; ?>">
                    <input type="hidden" id="js_tarif_denda" value="<?= $tarif_denda; ?>">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="tanggal_kembali" class="form-label fw-semibold">Tanggal Dikembalikan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" value="<?= date('Y-m-d'); ?>" required onchange="hitungDenda()">
                        </div>
                        <div class="col-md-6">
                            <label for="kondisi_buku_kembali" class="form-label fw-semibold">Kondisi Buku <span class="text-danger">*</span></label>
                            <select class="form-select" id="kondisi_buku_kembali" name="kondisi_buku_kembali" required>
                                <option value="Baik" selected>Baik (Sesuai saat dipinjam)</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                                <option value="Hilang">Hilang</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4 bg-light p-3 rounded border">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                                <h6 class="text-muted mb-1">Keterlambatan:</h6>
                                <h4 class="fw-bold text-dark mb-0" id="teks_terlambat">0 Hari</h4>
                            </div>
                            <div class="col-md-6">
                                <label for="denda" class="form-label fw-semibold text-danger">Total Denda (Rp)</label>
                                <!-- Field ini readonly tapi dikirim ke server. Nilai default 0 -->
                                <input type="text" class="form-control form-control-lg text-danger fw-bold bg-white" id="denda" name="denda" value="0" readonly>
                                <div class="form-text mt-1 text-muted"><small>*Tarif denda: Rp <?= number_format($tarif_denda, 0, ',', '.'); ?> / hari</small></div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success fw-semibold shadow-sm" id="btnSubmit">
                            <i class="bi bi-check-circle me-1"></i> Selesaikan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk menghitung denda keterlambatan secara otomatis di sisi klien (frontend)
    function hitungDenda() {
        const batasKembali = new Date(document.getElementById('js_batas_kembali').value);
        const tanggalKembali = new Date(document.getElementById('tanggal_kembali').value);
        const tarifDenda = parseInt(document.getElementById('js_tarif_denda').value);
        
        // Reset jam agar perhitungan hanya fokus pada tanggal
        batasKembali.setHours(0,0,0,0);
        tanggalKembali.setHours(0,0,0,0);

        let denda = 0;
        let hariTerlambat = 0;

        // Jika tanggal kembali lebih besar (setelah) batas kembali
        if (tanggalKembali > batasKembali) {
            const selisihWaktu = Math.abs(tanggalKembali - batasKembali);
            hariTerlambat = Math.ceil(selisihWaktu / (1000 * 60 * 60 * 24)); 
            denda = hariTerlambat * tarifDenda;
        }

        // Tampilkan ke UI
        document.getElementById('teks_terlambat').innerText = hariTerlambat + ' Hari';
        
        if (hariTerlambat > 0) {
            document.getElementById('teks_terlambat').classList.add('text-danger');
        } else {
            document.getElementById('teks_terlambat').classList.remove('text-danger');
        }

        // Format angka ke format Rupiah
        let formatDenda = new Intl.NumberFormat('id-ID').format(denda);
        document.getElementById('denda').value = formatDenda;
    }

    // Jalankan kalkulasi saat halaman pertama kali dimuat
    document.addEventListener('DOMContentLoaded', function() {
        hitungDenda();
        
        // Konfirmasi tambahan sebelum submit
        document.getElementById('formPengembalian').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const nominalDenda = document.getElementById('denda').value;
            let pesan = "Pastikan buku yang dikembalikan telah diperiksa fisiknya.";
            
            if (nominalDenda !== '0' && nominalDenda !== '') {
                pesan = "Transaksi ini memiliki <b>Denda Keterlambatan Rp " + nominalDenda + "</b>.<br>Pastikan anggota telah melunasi denda sebelum memproses.";
            }

            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                html: pesan,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Proses Sekarang!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading screen
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Menyimpan data pengembalian dan mengupdate stok buku.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    form.submit();
                }
            });
        });
    });
</script>