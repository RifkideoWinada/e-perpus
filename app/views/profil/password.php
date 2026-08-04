<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-shield-lock me-2 text-danger"></i>Ubah Password</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/profil" class="text-decoration-none">Profil Saya</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ubah Password</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card border-0 shadow-sm border-top border-danger border-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark">Formulir Penggantian Password</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASEURL; ?>/profil/updatePassword" method="POST">
                    <?= Security::csrfField(); ?>

                    <div class="mb-4">
                        <label for="password_lama" class="form-label fw-semibold">Password Lama <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" id="password_lama" name="password_lama" required placeholder="Masukkan password saat ini">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_baru" class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password_baru" name="password_baru" required placeholder="Buat password baru">
                        </div>
                        <div class="form-text">Gunakan kombinasi huruf dan angka agar lebih aman.</div>
                    </div>

                    <div class="mb-4">
                        <label for="konfirmasi_password" class="form-label fw-semibold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-success"></i></span>
                            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required placeholder="Ketik ulang password baru">
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-danger fw-semibold"><i class="bi bi-check-circle me-1"></i> Perbarui Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>