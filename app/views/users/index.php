<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-person-badge-fill me-2 text-primary"></i>Manajemen User</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Pengaturan Sistem</a></li>
                <li class="breadcrumb-item active" aria-current="page">Manajemen User</li>
            </ol>
        </nav>
    </div>
    <div>
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah User Baru
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Daftar Pengguna Sistem (Admin / Petugas)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th class="text-center" width="10%">Foto</th>
                        <th width="25%">Nama & Username</th>
                        <th width="20%">Email</th>
                        <th width="15%">Role</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($users as $u) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center">
                                <img src="<?= BASEURL; ?>/uploads/users/<?= Security::escape($u['foto'] ?? 'default.jpg'); ?>" 
                                     alt="Foto User" 
                                     class="rounded-circle shadow-sm" 
                                     style="width: 40px; height: 40px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= Security::escape($u['nama_lengkap']); ?></div>
                                <div class="text-muted small">@<?= Security::escape($u['username']); ?></div>
                            </td>
                            <td><?= $u['email'] ? Security::escape($u['email']) : '<span class="text-muted fst-italic">-</span>'; ?></td>
                            <td>
                                <?php 
                                    $badgeRole = 'bg-secondary';
                                    if($u['role'] === 'Super Admin') $badgeRole = 'bg-danger';
                                    elseif($u['role'] === 'Admin') $badgeRole = 'bg-primary';
                                    elseif($u['role'] === 'Petugas') $badgeRole = 'bg-success';
                                ?>
                                <span class="badge <?= $badgeRole; ?>"><?= Security::escape($u['role']); ?></span>
                            </td>
                            <td class="text-center">
                                <button type="button" 
                                        class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $u['id']; ?>"
                                        data-nama="<?= Security::escape($u['nama_lengkap']); ?>"
                                        data-email="<?= Security::escape($u['email'] ?? ''); ?>"
                                        data-role="<?= Security::escape($u['role']); ?>"
                                        data-bs-toggle="tooltip" 
                                        title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <?php if($u['id'] != $_SESSION['user_id']): ?>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="konfirmasiHapus('<?= BASEURL; ?>/users/hapus/<?= $u['id']; ?>', '<?= Security::escape($u['username']); ?>')"
                                        data-bs-toggle="tooltip" 
                                        title="Hapus User">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH USER -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i>Tambah User Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/users/tambah" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <?= Security::csrfField(); ?>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" required autocomplete="off" maxlength="50">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="email" class="form-control" id="email" name="email" autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Role Hak Akses <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="Petugas" selected>Petugas</option>
                            <option value="Admin">Admin</option>
                            <option value="Super Admin">Super Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label fw-semibold">Foto Profil <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input class="form-control" type="file" id="foto" name="foto" accept="image/jpeg, image/png, image/webp">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT USER -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Ubah Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/users/ubah" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <?= Security::csrfField(); ?>
                    <input type="hidden" id="edit_id" name="id">

                    <div class="mb-3">
                        <label for="edit_nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="edit_email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="email" class="form-control" id="edit_email" name="email" autocomplete="off" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="edit_role" class="form-label fw-semibold">Role Hak Akses <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="Petugas">Petugas</option>
                            <option value="Admin">Admin</option>
                            <option value="Super Admin">Super Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_password" class="form-label fw-semibold">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="password" class="form-control" id="edit_password" name="password" placeholder="Biarkan kosong jika tidak diubah">
                    </div>

                    <div class="mb-3">
                        <label for="edit_foto" class="form-label fw-semibold">Ganti Foto Profil <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input class="form-control" type="file" id="edit_foto" name="foto" accept="image/jpeg, image/png, image/webp">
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
                document.getElementById('edit_nama_lengkap').value = btnEdit.getAttribute('data-nama');
                document.getElementById('edit_email').value = btnEdit.getAttribute('data-email');
                document.getElementById('edit_role').value = btnEdit.getAttribute('data-role');
            }
        });
    });
</script>