<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-pencil-square me-2 text-warning"></i>Ubah Data Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/buku" class="text-decoration-none">Katalog Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ubah Buku</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="<?= BASEURL; ?>/buku" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm border-top border-warning border-3">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Formulir Perubahan Data Buku</h6>
    </div>
    <div class="card-body">
        <form action="<?= BASEURL; ?>/buku/update" method="POST" enctype="multipart/form-data">
            <?= Security::csrfField(); ?>
            <!-- Hidden inputs -->
            <input type="hidden" name="id" value="<?= $buku['id']; ?>">
            <input type="hidden" name="cover_lama" value="<?= Security::escape($buku['cover']); ?>">

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="judul" name="judul" value="<?= Security::escape($buku['judul']); ?>" required autocomplete="off" maxlength="255">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori_id" name="kategori_id" required>
                                <option value="" disabled>-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $kat) : ?>
                                    <option value="<?= $kat['id']; ?>" <?= ($buku['kategori_id'] == $kat['id']) ? 'selected' : ''; ?>>
                                        <?= Security::escape($kat['kode_kategori'] . ' - ' . $kat['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="rak_id" class="form-label fw-semibold">Lokasi Rak <span class="text-danger">*</span></label>
                            <select class="form-select" id="rak_id" name="rak_id" required>
                                <option value="" disabled>-- Pilih Rak --</option>
                                <?php foreach ($rak as $r) : ?>
                                    <option value="<?= $r['id']; ?>" <?= ($buku['rak_id'] == $r['id']) ? 'selected' : ''; ?>>
                                        <?= Security::escape($r['nama_rak'] . ' (' . $r['lokasi'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="penulis_id" class="form-label fw-semibold">Penulis</label>
                            <select class="form-select" id="penulis_id" name="penulis_id">
                                <option value="">-- Pilih Penulis --</option>
                                <?php foreach ($penulis as $p) : ?>
                                    <option value="<?= $p['id']; ?>" <?= ($buku['penulis_id'] == $p['id']) ? 'selected' : ''; ?>>
                                        <?= Security::escape($p['nama_penulis']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="penerbit_id" class="form-label fw-semibold">Penerbit</label>
                            <select class="form-select" id="penerbit_id" name="penerbit_id">
                                <option value="">-- Pilih Penerbit --</option>
                                <?php foreach ($penerbit as $pn) : ?>
                                    <option value="<?= $pn['id']; ?>" <?= ($buku['penerbit_id'] == $pn['id']) ? 'selected' : ''; ?>>
                                        <?= Security::escape($pn['nama_penerbit']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Sinopsis</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5"><?= Security::escape($buku['deskripsi'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="isbn" class="form-label fw-semibold">Kode ISBN</label>
                        <input type="text" class="form-control" id="isbn" name="isbn" value="<?= Security::escape($buku['isbn'] ?? ''); ?>" autocomplete="off" maxlength="50">
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="tahun_terbit" class="form-label fw-semibold">Tahun Terbit</label>
                            <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" value="<?= Security::escape($buku['tahun_terbit'] ?? ''); ?>" min="1000" max="<?= date('Y'); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="jumlah_stok" class="form-label fw-semibold">Stok Buku <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="jumlah_stok" name="jumlah_stok" value="<?= (int)$buku['jumlah_stok']; ?>" min="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="cover" class="form-label fw-semibold">Cover Buku Baru</label>
                        <div class="card border border-light">
                            <div class="card-body text-center p-2 bg-light rounded mb-2">
                                <img id="previewCover" src="<?= BASEURL; ?>/uploads/books/<?= Security::escape($buku['cover']); ?>" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                            </div>
                        </div>
                        <input class="form-control" type="file" id="cover" name="cover" accept="image/jpeg, image/png, image/webp" onchange="previewImage(this)">
                        <div class="form-text">Biarkan kosong jika tidak ingin mengubah cover. Format: JPG, PNG, WEBP. Maks 2MB.</div>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-warning fw-semibold text-dark"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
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