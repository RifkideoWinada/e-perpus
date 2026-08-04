<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Profil Saya</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <!-- Bagian Kiri: Tampilan Foto Profil -->
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card border-0 shadow-sm border-top border-primary border-3 text-center pt-4 pb-3">
            <div class="card-body">
                <img src="<?= BASEURL; ?>/uploads/users/<?= !empty($user['foto']) ? $user['foto'] : 'default.jpg'; ?>" 
                     alt="Foto Profil" 
                     class="rounded-circle img-thumbnail mb-3" 
                     style="width: 150px; height: 150px; object-fit: cover;">
                <h5 class="fw-bold mb-1"><?= Security::escape($user['nama_lengkap'] ?? ''); ?></h5>
                <p class="text-muted mb-3 badge bg-light text-dark border"><?= Security::escape($user['role'] ?? ''); ?></p>
            </div>
        </div>
    </div>

    <!-- Bagian Kanan: Form Edit Data -->
    <div class="col-xl-8 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark">Detail Profil</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASEURL; ?>/profil/update" method="POST" enctype="multipart/form-data">
                    <?= Security::csrfField(); ?>
                    <input type="hidden" name="foto_lama" value="<?= $user['foto'] ?? 'default.jpg'; ?>">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control bg-light" id="username" value="<?= Security::escape($user['username'] ?? ''); ?>" readonly>
                            <div class="form-text">Username tidak dapat diubah.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Role / Hak Akses</label>
                            <input type="text" class="form-control bg-light" id="role" value="<?= Security::escape($user['role'] ?? ''); ?>" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= Security::escape($user['nama_lengkap'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= Security::escape($user['email'] ?? ''); ?>">
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="form-label fw-semibold">Ganti Foto Profil</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg, image/png, image/webp">
                        <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>