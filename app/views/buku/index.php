<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>Katalog Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Katalog Buku</li>
            </ol>
        </nav>
    </div>
    <div>
        <!-- Tombol Tambah Data diarahkan ke halaman form terpisah -->
        <a href="<?= BASEURL; ?>/buku/tambah" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Buku Baru
        </a>
    </div>
</div>

<!-- Card Utama -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-dark">Daftar Buku Perpustakaan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <!-- Tabel Data Buku -->
            <table class="table table-striped table-hover align-middle datatable w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th class="text-center" width="10%">Cover</th>
                        <th width="25%">Detail Buku</th>
                        <th width="15%">Kategori & Rak</th>
                        <th width="15%">Ketersediaan</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($buku as $b) : 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center">
                                <img src="<?= BASEURL; ?>/uploads/books/<?= Security::escape($b['cover']); ?>" 
                                     alt="Cover Buku" 
                                     class="img-thumbnail shadow-sm" 
                                     style="width: 60px; height: 80px; object-fit: cover; border-radius: 5px;"
                                     onerror="this.src='<?= BASEURL; ?>/uploads/books/default_book.jpg'">
                            </td>
                            <td>
                                <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">
                                    <?= Security::escape($b['judul']); ?>
                                </div>
                                <div class="text-muted" style="font-size: 0.8rem;">
                                    <i class="bi bi-upc-scan me-1"></i> ISBN: <?= $b['isbn'] ? Security::escape($b['isbn']) : '-'; ?><br>
                                    <i class="bi bi-pen me-1"></i> <?= $b['nama_penulis'] ? Security::escape($b['nama_penulis']) : 'Penulis Tidak Diketahui'; ?><br>
                                    <i class="bi bi-building me-1"></i> <?= $b['nama_penerbit'] ? Security::escape($b['nama_penerbit']) : 'Penerbit Tidak Diketahui'; ?> (<?= Security::escape($b['tahun_terbit']); ?>)
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark mb-1 d-inline-block"><i class="bi bi-tags me-1"></i> <?= $b['nama_kategori'] ? Security::escape($b['nama_kategori']) : 'Tanpa Kategori'; ?></span><br>
                                <span class="badge bg-secondary d-inline-block"><i class="bi bi-bookshelf me-1"></i> <?= $b['nama_rak'] ? Security::escape($b['nama_rak']) : 'Tanpa Rak'; ?></span>
                            </td>
                            <td>
                                <?php if ($b['stok'] > 0) : ?>
                                    <span class="badge bg-success">Tersedia</span>
                                    <div class="text-success small fw-bold mt-1"><?= $b['stok']; ?> Buku</div>
                                <?php else : ?>
                                    <span class="badge bg-danger">Habis / Dipinjam</span>
                                    <div class="text-danger small fw-bold mt-1"><?= $b['stok']; ?> Buku</div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <!-- Tombol Detail (Bisa membuka modal / halaman detail, untuk saat ini dropdown info singkat) -->
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $b['id']; ?>" title="Lihat Deskripsi">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                                
                                <!-- Tombol Edit -->
                                <a href="<?= BASEURL; ?>/buku/edit/<?= $b['id']; ?>" class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <!-- Tombol Hapus -->
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="konfirmasiHapus('<?= BASEURL; ?>/buku/hapus/<?= $b['id']; ?>', '<?= Security::escape($b['judul']); ?>')" data-bs-toggle="tooltip" title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>

                                <!-- Modal Detail (Generate untuk setiap buku) -->
                                <div class="modal fade text-start" id="modalDetail<?= $b['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-info text-dark">
                                                <h5 class="modal-title"><i class="bi bi-book-half me-2"></i>Detail Buku</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center mb-3">
                                                    <img src="<?= BASEURL; ?>/uploads/books/<?= Security::escape($b['cover']); ?>" alt="Cover" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                                                </div>
                                                <h6 class="fw-bold text-center mb-3"><?= Security::escape($b['judul']); ?></h6>
                                                <p class="text-muted" style="font-size: 0.9rem; text-align: justify;">
                                                    <?= $b['deskripsi'] ? nl2br(Security::escape($b['deskripsi'])) : '<em>Tidak ada deskripsi untuk buku ini.</em>'; ?>
                                                </p>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Modal -->

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>