<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-pen-fill me-2 text-primary"></i>Master Penulis</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Referensi Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">Penulis</li>
            </ol>
        </nav>
    </div>
    <div>
        <!-- Tombol Tambah Data -->
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah Penulis
        </button>
    </div>
</div>

<!-- Card Utama -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Daftar Penulis Buku</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <!-- Tabel Data Penulis -->
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="25%">Nama Penulis</th>
                        <th width="20%">Email</th>
                        <th>Biografi Singkat</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($penulis as $p) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-semibold text-dark"><?= Security::escape($p['nama_penulis']); ?></td>
                            <td><?= $p['email'] ? Security::escape($p['email']) : '<span class="text-muted fst-italic">-</span>'; ?></td>
                            <td>
                                <?php 
                                    $bio = Security::escape($p['biografi'] ?? '');
                                    echo strlen($bio) > 50 ? substr($bio, 0, 50) . '...' : ($bio ?: '<span class="text-muted fst-italic">Belum ada biografi</span>');
                                ?>
                            </td>
                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $p['id']; ?>"
                                        data-nama="<?= Security::escape($p['nama_penulis']); ?>"
                                        data-email="<?= Security::escape($p['email'] ?? ''); ?>"
                                        data-biografi="<?= Security::escape($p['biografi'] ?? ''); ?>"
                                        data-bs-toggle="tooltip" 
                                        title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <!-- Tombol Hapus -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="konfirmasiHapus('<?= BASEURL; ?>/penulis/hapus/<?= $p['id']; ?>', '<?= Security::escape($p['nama_penulis']); ?>')"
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
                <h5 class="modal-title" id="modalTambahLabel"><i class="bi bi-plus-circle me-2"></i>Tambah Penulis Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/penulis/tambah" method="POST">
                <div class="modal-body">
                    <!-- Keamanan: CSRF Token -->
                    <?= Security::csrfField(); ?>
                    
                    <div class="mb-3">
                        <label for="nama_penulis" class="form-label fw-semibold">Nama Penulis <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_penulis" name="nama_penulis" placeholder="Masukkan nama penulis" required autocomplete="off" maxlength="100">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="biografi" class="form-label fw-semibold">Biografi <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control" id="biografi" name="biografi" rows="3" placeholder="Tuliskan biografi singkat penulis..."></textarea>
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
                <h5 class="modal-title" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Penulis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/penulis/ubah" method="POST">
                <div class="modal-body">
                    <!-- Keamanan: CSRF Token -->
                    <?= Security::csrfField(); ?>
                    
                    <!-- Hidden Input ID -->
                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit_nama_penulis" class="form-label fw-semibold">Nama Penulis <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_penulis" name="nama_penulis" required autocomplete="off" maxlength="100">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="email" class="form-control" id="edit_email" name="email" autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="edit_biografi" class="form-label fw-semibold">Biografi <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control" id="edit_biografi" name="biografi" rows="3"></textarea>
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

<!-- Script Edit Data Penulis -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.body.addEventListener('click', function(e) {
            const btnEdit = e.target.closest('.btn-edit');
            
            if (btnEdit) {
                // Set value ke input form modal edit
                document.getElementById('edit_id').value = btnEdit.getAttribute('data-id');
                document.getElementById('edit_nama_penulis').value = btnEdit.getAttribute('data-nama');
                document.getElementById('edit_email').value = btnEdit.getAttribute('data-email');
                document.getElementById('edit_biografi').value = btnEdit.getAttribute('data-biografi');
            }
        });
    });
</script>