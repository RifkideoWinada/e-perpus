<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-people-fill me-2 text-primary"></i>Master Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Anggota</li>
            </ol>
        </nav>
    </div>
    <div>
        <!-- Tombol Tambah Data -->
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Anggota
        </button>
    </div>
</div>

<!-- Card Utama -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold text-dark">Daftar Anggota Perpustakaan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="15%">NIM / NIS</th>
                        <th width="25%">Nama Lengkap</th>
                        <th width="20%">Program Studi / Kelas</th>
                        <th width="20%">Kontak</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($anggota as $a) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><span class="badge bg-secondary fw-normal"><i class="bi bi-person-badge"></i> <?= Security::escape($a['nim']); ?></span></td>
                            <td>
                                <div class="fw-bold text-dark mb-1"><?= Security::escape($a['nama_lengkap']); ?></div>
                                <span class="badge <?= $a['jenis_kelamin'] == 'L' ? 'bg-primary' : 'bg-danger'; ?> bg-opacity-10 <?= $a['jenis_kelamin'] == 'L' ? 'text-primary' : 'text-danger'; ?> border <?= $a['jenis_kelamin'] == 'L' ? 'border-primary' : 'border-danger'; ?>" style="font-size: 0.7rem;">
                                    <?= $a['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                </span>
                            </td>
                            <td><?= $a['program_studi'] ? Security::escape($a['program_studi']) : '<span class="text-muted fst-italic">-</span>'; ?></td>
                            <td style="font-size: 0.85rem;">
                                <div class="mb-1"><i class="bi bi-telephone text-muted me-1"></i> <?= $a['no_telp'] ? Security::escape($a['no_telp']) : '-'; ?></div>
                                <div><i class="bi bi-envelope text-muted me-1"></i> <?= $a['email'] ? Security::escape($a['email']) : '-'; ?></div>
                            </td>
                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $a['id']; ?>"
                                        data-nim="<?= Security::escape($a['nim']); ?>"
                                        data-nama="<?= Security::escape($a['nama_lengkap']); ?>"
                                        data-jk="<?= Security::escape($a['jenis_kelamin']); ?>"
                                        data-prodi="<?= Security::escape($a['program_studi'] ?? ''); ?>"
                                        data-telp="<?= Security::escape($a['no_telp'] ?? ''); ?>"
                                        data-email="<?= Security::escape($a['email'] ?? ''); ?>"
                                        data-alamat="<?= Security::escape($a['alamat'] ?? ''); ?>"
                                        data-bs-toggle="tooltip" 
                                        title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <!-- Tombol Hapus -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="konfirmasiHapus('<?= BASEURL; ?>/anggota/hapus/<?= $a['id']; ?>', '<?= Security::escape($a['nama_lengkap']); ?>')"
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTambahLabel"><i class="bi bi-person-plus-fill me-2"></i>Tambah Anggota Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/anggota/tambah" method="POST">
                <div class="modal-body">
                    <?= Security::csrfField(); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nim" class="form-label fw-semibold">NIM / NIS / No. Identitas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nim" name="nim" required autocomplete="off" maxlength="50">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required autocomplete="off" maxlength="100">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="program_studi" class="form-label fw-semibold">Program Studi / Kelas <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" class="form-control" id="program_studi" name="program_studi" autocomplete="off" maxlength="100">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="no_telp" class="form-label fw-semibold">No. Telepon / WA <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" class="form-control" id="no_telp" name="no_telp" autocomplete="off" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="email" class="form-control" id="email" name="email" autocomplete="off" maxlength="100">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2"></textarea>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/anggota/ubah" method="POST">
                <div class="modal-body">
                    <?= Security::csrfField(); ?>
                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_nim" class="form-label fw-semibold">NIM / NIS / No. Identitas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nim" name="nim" required autocomplete="off" maxlength="50">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required autocomplete="off" maxlength="100">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_jenis_kelamin" name="jenis_kelamin" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_program_studi" class="form-label fw-semibold">Program Studi / Kelas <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" class="form-control" id="edit_program_studi" name="program_studi" autocomplete="off" maxlength="100">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_no_telp" class="form-label fw-semibold">No. Telepon / WA <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" class="form-control" id="edit_no_telp" name="no_telp" autocomplete="off" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="email" class="form-control" id="edit_email" name="email" autocomplete="off" maxlength="100">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control" id="edit_alamat" name="alamat" rows="2"></textarea>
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
                document.getElementById('edit_nim').value = btnEdit.getAttribute('data-nim');
                document.getElementById('edit_nama_lengkap').value = btnEdit.getAttribute('data-nama');
                document.getElementById('edit_jenis_kelamin').value = btnEdit.getAttribute('data-jk');
                document.getElementById('edit_program_studi').value = btnEdit.getAttribute('data-prodi');
                document.getElementById('edit_no_telp').value = btnEdit.getAttribute('data-telp');
                document.getElementById('edit_email').value = btnEdit.getAttribute('data-email');
                document.getElementById('edit_alamat').value = btnEdit.getAttribute('data-alamat');
            }
        });
    });
</script>