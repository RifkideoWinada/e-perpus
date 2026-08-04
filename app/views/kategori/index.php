<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-tags-fill me-2 text-primary"></i>Master Kategori</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Referensi Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kategori</li>
            </ol>
        </nav>
    </div>
    <div>
        <!-- Tombol Tambah Data memicu Modal -->
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </button>
    </div>
</div>

<!-- Card Utama -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Daftar Kategori Buku</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <!-- Tabel Data Kategori (class 'datatable' akan diinisialisasi otomatis oleh DataTables di footer.php) -->
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="20%">Kode Kategori</th>
                        <th>Nama Kategori</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($kategori as $kat) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><span class="badge bg-secondary fw-normal"><?= Security::escape($kat['kode_kategori']); ?></span></td>
                            <td class="fw-semibold text-dark"><?= Security::escape($kat['nama_kategori']); ?></td>
                            <td class="text-center">
                                <!-- Tombol Edit (Kirim data ke Modal Edit menggunakan atribut data-*) -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $kat['id']; ?>"
                                        data-kode="<?= Security::escape($kat['kode_kategori']); ?>"
                                        data-nama="<?= Security::escape($kat['nama_kategori']); ?>"
                                        data-bs-toggle="tooltip" 
                                        title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <!-- Tombol Hapus (Memanggil fungsi konfirmasiHapus dari footer.php) -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="konfirmasiHapus('<?= BASEURL; ?>/kategori/hapus/<?= $kat['id']; ?>', '<?= Security::escape($kat['nama_kategori']); ?>')"
                                        data-bs-toggle="tooltip" 
                                        title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==============================================
     MODAL TAMBAH DATA
     ============================================== -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTambahLabel"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Form Action diarahkan ke method tambah di controller Kategori -->
            <form action="<?= BASEURL; ?>/kategori/tambah" method="POST">
                <div class="modal-body">
                    <!-- Keamanan: CSRF Token -->
                    <?= Security::csrfField(); ?>
                    
                    <div class="mb-3">
                        <label for="kode_kategori" class="form-label fw-semibold">Kode Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_kategori" name="kode_kategori" placeholder="Contoh: KOM, NOV, SEJ" required autocomplete="off" maxlength="20" style="text-transform: uppercase;">
                        <div class="form-text">Maksimal 20 karakter. Huruf akan otomatis menjadi kapital.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Komputer, Novel, Sejarah" required autocomplete="off" maxlength="100">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==============================================
     MODAL UBAH (EDIT) DATA
     ============================================== -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Form Action diarahkan ke method ubah di controller Kategori -->
            <form action="<?= BASEURL; ?>/kategori/ubah" method="POST">
                <div class="modal-body">
                    <!-- Keamanan: CSRF Token -->
                    <?= Security::csrfField(); ?>
                    
                    <!-- Hidden Input untuk menyimpan ID Kategori -->
                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit_kode_kategori" class="form-label fw-semibold">Kode Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_kode_kategori" name="kode_kategori" required autocomplete="off" maxlength="20" style="text-transform: uppercase;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_nama_kategori" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" required autocomplete="off" maxlength="100">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script Tambahan Khusus untuk Halaman Kategori -->
<!-- Menangkap event klik pada tombol edit untuk mengisi data ke dalam modal -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Menggunakan event delegation agar tetap bekerja pada data yang dipaginasi DataTables
        document.body.addEventListener('click', function(e) {
            // Mencari elemen terdekat yang memiliki class 'btn-edit'
            const btnEdit = e.target.closest('.btn-edit');
            
            if (btnEdit) {
                // Mengambil data dari atribut data-*
                const id = btnEdit.getAttribute('data-id');
                const kode = btnEdit.getAttribute('data-kode');
                const nama = btnEdit.getAttribute('data-nama');
                
                // Memasukkan data ke dalam form modal edit
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_kode_kategori').value = kode;
                document.getElementById('edit_nama_kategori').value = nama;
            }
        });
    });
</script>