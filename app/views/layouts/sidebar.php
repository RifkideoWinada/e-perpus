<!-- Sidebar Navigation -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <!-- Brand Logo & Name -->
                <h5 class="text-white mb-0">
                    <i class="bi bi-book-half text-primary me-2"></i>E-Perpus
                </h5>
            </div>
            
            <div class="sidebar-menu">
                <!-- User Profile Summary di Sidebar -->
                <div class="text-center py-3 border-bottom border-secondary mb-3 mx-3">
                    <img src="<?= BASEURL; ?>/uploads/users/<?= $_SESSION['foto'] ?? 'default.jpg'; ?>" 
                         alt="User Profile" 
                         class="rounded-circle mb-2" 
                         style="width: 70px; height: 70px; object-fit: cover; border: 2px solid var(--primary-color);">
                    <div class="text-white fw-semibold small"><?= Security::escape($_SESSION['nama_lengkap'] ?? 'Pengguna'); ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= Security::escape($_SESSION['user_role'] ?? 'Role'); ?></div>
                </div>

                <!-- Menu Utama -->
                <div class="sidebar-heading">Menu Utama</div>
                <ul>
                    <li class="<?= (isset($menu_aktif) && $menu_aktif === 'dashboard') ? 'active' : ''; ?>">
                        <a href="<?= BASEURL; ?>/dashboard">
                            <i class="bi bi-grid-1x2-fill"></i> Dashboard
                        </a>
                    </li>
                </ul>

                <!-- Master Data -->
                <div class="sidebar-heading">Master Data</div>
                <ul>
                    <li class="<?= (isset($menu_aktif) && $menu_aktif === 'buku') ? 'active' : ''; ?>">
                        <a href="<?= BASEURL; ?>/buku">
                            <i class="bi bi-journal-bookmark-fill"></i> Data Buku
                        </a>
                    </li>
                    <li class="<?= (isset($menu_aktif) && $menu_aktif === 'anggota') ? 'active' : ''; ?>">
                        <a href="<?= BASEURL; ?>/anggota">
                            <i class="bi bi-people-fill"></i> Data Anggota
                        </a>
                    </li>
                    
                    <!-- Sub-menu Master Referensi menggunakan Collapse Bootstrap -->
                    <li>
                        <a href="#referensiMenu" data-bs-toggle="collapse" aria-expanded="<?= (isset($menu_aktif) && in_array($menu_aktif, ['kategori', 'rak', 'penulis', 'penerbit'])) ? 'true' : 'false'; ?>" class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-hdd-stack-fill"></i> Referensi Buku
                            </div>
                            <i class="bi bi-chevron-down" style="font-size: 0.8rem; margin-right: 0;"></i>
                        </a>
                        <ul class="collapse <?= (isset($menu_aktif) && in_array($menu_aktif, ['kategori', 'rak', 'penulis', 'penerbit'])) ? 'show' : ''; ?> list-unstyled" id="referensiMenu" style="background-color: rgba(0,0,0,0.15);">
                            <li class="<?= (isset($menu_aktif) && $menu_aktif === 'kategori') ? 'active' : ''; ?>">
                                <a href="<?= BASEURL; ?>/kategori" style="padding-left: 55px; font-size: 0.85rem;">
                                    <i class="bi bi-tags-fill me-2" style="font-size: 0.9rem;"></i> Kategori
                                </a>
                            </li>
                            <li class="<?= (isset($menu_aktif) && $menu_aktif === 'rak') ? 'active' : ''; ?>">
                                <a href="<?= BASEURL; ?>/rak" style="padding-left: 55px; font-size: 0.85rem;">
                                    <i class="bi bi-bookshelf me-2" style="font-size: 0.9rem;"></i> Lokasi Rak
                                </a>
                            </li>
                            <li class="<?= (isset($menu_aktif) && $menu_aktif === 'penulis') ? 'active' : ''; ?>">
                                <a href="<?= BASEURL; ?>/penulis" style="padding-left: 55px; font-size: 0.85rem;">
                                    <i class="bi bi-pen-fill me-2" style="font-size: 0.9rem;"></i> Penulis
                                </a>
                            </li>
                            <li class="<?= (isset($menu_aktif) && $menu_aktif === 'penerbit') ? 'active' : ''; ?>">
                                <a href="<?= BASEURL; ?>/penerbit" style="padding-left: 55px; font-size: 0.85rem;">
                                    <i class="bi bi-building me-2" style="font-size: 0.9rem;"></i> Penerbit
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

                <!-- Transaksi -->
                <div class="sidebar-heading">Sirkulasi</div>
                <ul>
                    <li class="<?= (isset($menu_aktif) && $menu_aktif === 'peminjaman') ? 'active' : ''; ?>">
                        <a href="<?= BASEURL; ?>/peminjaman">
                            <i class="bi bi-arrow-up-circle-fill text-warning"></i> Peminjaman
                        </a>
                    </li>
                    <li class="<?= (isset($menu_aktif) && $menu_aktif === 'pengembalian') ? 'active' : ''; ?>">
                        <a href="<?= BASEURL; ?>/pengembalian">
                            <i class="bi bi-arrow-down-circle-fill text-success"></i> Pengembalian
                        </a>
                    </li>
                </ul>

                <!-- Laporan -->
                <div class="sidebar-heading">Laporan</div>
                <ul>
                    <li class="<?= (isset($menu_aktif) && $menu_aktif === 'laporan') ? 'active' : ''; ?>">
                        <a href="<?= BASEURL; ?>/laporan">
                            <i class="bi bi-file-earmark-bar-graph-fill"></i> Rekap Laporan
                        </a>
                    </li>
                </ul>

                <!-- Pengaturan (Hanya untuk Admin/Super Admin) -->
                <?php if(isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['Super Admin', 'Admin'])): ?>
                <div class="sidebar-heading">Pengaturan Sistem</div>
                <ul>
                    <li class="<?= (isset($menu_aktif) && $menu_aktif === 'users') ? 'active' : ''; ?>">
                        <a href="<?= BASEURL; ?>/users">
                            <i class="bi bi-person-badge-fill"></i> Manajemen User
                        </a>
                    </li>
                </ul>
                <?php endif; ?>
                
                <!-- Spacer untuk padding bawah -->
                <div style="height: 50px;"></div>
            </div>
        </nav>

        <!-- Content Wrapper (Bagian Kanan) -->
        <div id="content-wrapper">
            
            <!-- Topbar / Navbar -->
            <header class="topbar">
                <!-- Tombol Toggle Sidebar -->
                <button class="btn-toggle" id="sidebarToggle" title="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>
                
                <!-- Right Side Topbar (Profile & Notifications) -->
                <div class="ms-auto d-flex align-items-center">
                    
                    <!-- Notifikasi Dropdown -->
                    <div class="dropdown me-3">
                        <button class="btn btn-link text-dark text-decoration-none position-relative" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                3 <!-- Contoh angka statis, idealnya ambil dari database -->
                                <span class="visually-hidden">notifikasi belum dibaca</span>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="notifDropdown" style="width: 300px;">
                            <li><h6 class="dropdown-header fw-bold">Notifikasi Terbaru</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-start py-2" href="#">
                                    <i class="bi bi-exclamation-circle text-warning fs-4 me-2"></i>
                                    <div>
                                        <div class="text-wrap small">Buku "Pemrograman PHP" belum dikembalikan oleh Budi.</div>
                                        <div class="text-muted" style="font-size: 0.7rem;">10 menit yang lalu</div>
                                    </div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center small text-primary fw-bold" href="<?= BASEURL; ?>/notifikasi">Lihat Semua Notifikasi</a></li>
                        </ul>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-link text-dark text-decoration-none dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-none d-lg-inline me-2 fw-semibold" style="font-size: 0.9rem;">
                                <?= Security::escape(explode(' ', trim($_SESSION['nama_lengkap'] ?? 'User'))[0]); ?>
                            </span>
                            <img src="<?= BASEURL; ?>/uploads/users/<?= $_SESSION['foto'] ?? 'default.jpg'; ?>" 
                                 alt="Profile" 
                                 class="rounded-circle" 
                                 style="width: 35px; height: 35px; object-fit: cover;">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item py-2" href="<?= BASEURL; ?>/profil">
                                    <i class="bi bi-person me-2 text-muted"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="<?= BASEURL; ?>/profil/password">
                                    <i class="bi bi-key me-2 text-muted"></i> Ubah Password
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item py-2 text-danger fw-semibold" href="#" onclick="konfirmasiLogout(event)">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>
            </header>

            <!-- Main Content Area -->
            <!-- Tag <main> ini akan ditutup di file footer.php -->
            <main class="main-content">