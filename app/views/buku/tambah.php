<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Data Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/buku" class="text-decoration-none">Katalog Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Buku</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="<?= BASEURL; ?>/buku" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Formulir Tambah Buku Baru</h6>
    </div>
    <div class="card-body">
        <!-- PENTING: enctype multipart/form-data wajib untuk upload file gambar -->
        <form action="<?= BASEURL; ?>/buku/simpan" method="POST" enctype="multipart/form-data">
            <?= Security::csrfField(); ?>

            <div class="row">
                <!-- Kolom Kiri: Data Utama Buku -->
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul buku lengkap" required autocomplete="off" maxlength="255">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori_id" name="kategori_id" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $kat) : ?>
                                    <option value="<?= $kat['id']; ?>"><?= Security::escape($kat['kode_kategori'] . ' - ' . $kat['nama_kategori']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="rak_id" class="form-label fw-semibold">Lokasi Rak <span class="text-danger">*</span></label>
                            <select class="form-select" id="rak_id" name="rak_id" required>
                                <option value="" selected disabled>-- Pilih Rak --</option>
                                <?php foreach ($rak as $r) : ?>
                                    <option value="<?= $r['id']; ?>"><?= Security::escape($r['nama_rak'] . ' (' . $r['lokasi'] . ')'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="penulis_id" class="form-label fw-semibold">Penulis</label>
                            <select class="form-select" id="penulis_id" name="penulis_id">
                                <option value="">-- Pilih Penulis (Opsional) --</option>
                                <?php foreach ($penulis as $p) : ?>
                                    <option value="<?= $p['id']; ?>"><?= Security::escape($p['nama_penulis']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="penerbit_id" class="form-label fw-semibold">Penerbit</label>
                            <select class="form-select" id="penerbit_id" name="penerbit_id">
                                <option value="">-- Pilih Penerbit (Opsional) --</option>
                                <?php foreach ($penerbit as $pn) : ?>
                                    <option value="<?= $pn['id']; ?>"><?= Security::escape($pn['nama_penerbit']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Sinopsis</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Tuliskan sinopsis atau deskripsi buku..."></textarea>
                    </div>
                </div>

                <!-- Kolom Kanan: Meta Data & Cover -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="isbn" class="form-label fw-semibold">Kode ISBN</label>
                        <input type="text" class="form-control" id="isbn" name="isbn" placeholder="Contoh: 978-602-1234-56-7" autocomplete="off" maxlength="50">
                        <div class="form-text">Biarkan kosong jika tidak ada.</div>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="tahun_terbit" class="form-label fw-semibold">Tahun Terbit</label>
                            <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" placeholder="<?= date('Y'); ?>" min="1000" max="<?= date('Y'); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="jumlah_stok" class="form-label fw-semibold">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="jumlah_stok" name="jumlah_stok" value="1" min="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="cover" class="form-label fw-semibold">Cover Buku</label>
                        <div class="card border border-light">
                            <div class="card-body text-center p-2 bg-light rounded mb-2">
                                <img id="previewCover" src="<?= BASEURL; ?>/uploads/books/default_book.jpg" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                            </div>
                        </div>
                        <input class="form-control" type="file" id="cover" name="cover" accept="image/jpeg, image/png, image/webp" onchange="previewImage(this)">
                        <div class="form-text">Format: JPG, PNG, WEBP. Maks 2MB.</div>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <button type="reset" class="btn btn-secondary me-2"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Buku</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Fungsi untuk menampilkan preview gambar saat file dipilih
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewCover').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>