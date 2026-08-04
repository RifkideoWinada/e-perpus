<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-building me-2 text-primary"></i>Master Penerbit</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Referensi Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">Penerbit</li>
            </ol>
        </nav>
    </div>
    <div>
        <!-- Tombol Tambah Data -->
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah Penerbit
        </button>
    </div>
</div>

<!-- Card Utama -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Daftar Penerbit Buku</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <!-- Tabel Data Penerbit -->
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="20%">Nama Penerbit</th>
                        <th width="25%">Alamat</th>
                        <th width="15%">Telepon</th>
                        <th width="20%">Email</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($penerbit as $p) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-semibold text-dark"><?= Security::escape($p['nama_penerbit']); ?></td>
                            <td><?= $p['alamat'] ? Security::escape($p['alamat']) : '<span class="text-muted fst-italic">-</span>'; ?></td>
                            <td><?= $p['telepon'] ? Security::escape($p['telepon']) : '<span class="text-muted fst-italic">-</span>'; ?></td>
                            <td><?= $p['email'] ? Security::escape($p['email']) : '<span class="text-muted fst-italic">-</span>'; ?></td>
                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $p['id']; ?>"
                                        data-nama="<?= Security::escape($p['nama_penerbit']); ?>"
                                        data-alamat="<?= Security::escape($p['alamat'] ?? ''); ?>"
                                        data-telepon="<?= Security::escape($p['telepon'] ?? ''); ?>"
                                        data-email="<?= Security::escape($p['email'] ?? ''); ?>"
                                        data-bs-toggle="tooltip" 
                                        title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <!-- Tombol Hapus -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="konfirmasiHapus('<?= BASEURL; ?>/penerbit/hapus/<?= $p['id']; ?>', '<?= Security::escape($p['nama_penerbit']); ?>')"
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
                <h5 class="modal-title" id="modalTambahLabel"><i class="bi bi-plus-circle me-2"></i>Tambah Penerbit Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/penerbit/tambah" method="POST">
                <div class="modal-body">
                    <?= Security::csrfField(); ?>
                    
                    <div class="mb-3">
                        <label for="nama_penerbit" class="form-label fw-semibold">Nama Penerbit <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" placeholder="Masukkan nama penerbit" required autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-semibold">Alamat <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat lengkap penerbit"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label fw-semibold">Telepon <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Contoh: 021-888999" autocomplete="off" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="contoh@penerbit.com" autocomplete="off" maxlength="100">
                        </div>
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
                <h5 class="modal-title" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Penerbit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/penerbit/ubah" method="POST">
                <div class="modal-body">
                    <?= Security::csrfField(); ?>
                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit_nama_penerbit" class="form-label fw-semibold">Nama Penerbit <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_penerbit" name="nama_penerbit" required autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="edit_alamat" class="form-label fw-semibold">Alamat <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control" id="edit_alamat" name="alamat" rows="2"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_telepon" class="form-label fw-semibold">Telepon <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" class="form-control" id="edit_telepon" name="telepon" autocomplete="off" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="email" class="form-control" id="edit_email" name="email" autocomplete="off" maxlength="100">
                        </div>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.body.addEventListener('click', function(e) {
            const btnEdit = e.target.closest('.btn-edit');
            if (btnEdit) {
                document.getElementById('edit_id').value = btnEdit.getAttribute('data-id');
                document.getElementById('edit_nama_penerbit').value = btnEdit.getAttribute('data-nama');
                document.getElementById('edit_alamat').value = btnEdit.getAttribute('data-alamat');
                document.getElementById('edit_telepon').value = btnEdit.getAttribute('data-telepon');
                document.getElementById('edit_email').value = btnEdit.getAttribute('data-email');
            }
        });
    });
</script>