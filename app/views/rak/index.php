<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-bookshelf me-2 text-primary"></i>Master Lokasi Rak</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Referensi Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lokasi Rak</li>
            </ol>
        </nav>
    </div>
    <div>
        <!-- Tombol Tambah Data memicu Modal -->
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah Rak
        </button>
    </div>
</div>

<!-- Card Utama -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Daftar Lokasi Rak Perpustakaan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <!-- Tabel Data Rak -->
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="30%">Nama Rak</th>
                        <th>Lokasi / Posisi</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($rak as $r) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-semibold text-dark"><?= Security::escape($r['nama_rak']); ?></td>
                            <td><?= Security::escape($r['lokasi']); ?></td>
                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $r['id']; ?>"
                                        data-nama="<?= Security::escape($r['nama_rak']); ?>"
                                        data-lokasi="<?= Security::escape($r['lokasi']); ?>"
                                        data-bs-toggle="tooltip" 
                                        title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <!-- Tombol Hapus -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="konfirmasiHapus('<?= BASEURL; ?>/rak/hapus/<?= $r['id']; ?>', '<?= Security::escape($r['nama_rak']); ?>')"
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
                <h5 class="modal-title" id="modalTambahLabel"><i class="bi bi-plus-circle me-2"></i>Tambah Rak Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Form Action diarahkan ke method tambah di controller Rak -->
            <form action="<?= BASEURL; ?>/rak/tambah" method="POST">
                <div class="modal-body">
                    <!-- Keamanan: CSRF Token -->
                    <?= Security::csrfField(); ?>
                    
                    <div class="mb-3">
                        <label for="nama_rak" class="form-label fw-semibold">Nama Rak <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_rak" name="nama_rak" placeholder="Contoh: Rak Fiksi 01" required autocomplete="off" maxlength="50">
                    </div>
                    
                    <div class="mb-3">
                        <label for="lokasi" class="form-label fw-semibold">Lokasi / Posisi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Contoh: Lantai 1, Sayap Kanan" required autocomplete="off" maxlength="100">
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
                <h5 class="modal-title" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Rak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Form Action diarahkan ke method ubah di controller Rak -->
            <form action="<?= BASEURL; ?>/rak/ubah" method="POST">
                <div class="modal-body">
                    <!-- Keamanan: CSRF Token -->
                    <?= Security::csrfField(); ?>
                    
                    <!-- Hidden Input untuk menyimpan ID Rak -->
                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit_nama_rak" class="form-label fw-semibold">Nama Rak <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_rak" name="nama_rak" required autocomplete="off" maxlength="50">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_lokasi" class="form-label fw-semibold">Lokasi / Posisi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_lokasi" name="lokasi" required autocomplete="off" maxlength="100">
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

<!-- Script Tambahan Khusus untuk Halaman Rak -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Event delegation untuk tombol edit
        document.body.addEventListener('click', function(e) {
            const btnEdit = e.target.closest('.btn-edit');
            
            if (btnEdit) {
                // Mengambil data dari atribut data-*
                const id = btnEdit.getAttribute('data-id');
                const nama = btnEdit.getAttribute('data-nama');
                const lokasi = btnEdit.getAttribute('data-lokasi');
                
                // Memasukkan data ke dalam form modal edit
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nama_rak').value = nama;
                document.getElementById('edit_lokasi').value = lokasi;
            }
        });
    });
</script>