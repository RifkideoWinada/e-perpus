</main> <!-- Menutup tag <main> yang dibuka di file sidebar.php -->
            
            <!-- Footer Aplikasi -->
            <footer class="bg-white text-center py-3 border-top mt-auto shadow-sm" style="font-size: 0.85rem;">
                <div class="text-muted">
                    &copy; <?= date('Y'); ?> <strong><?= APP_NAME; ?></strong>. Dibuat untuk portofolio profesional.
                </div>
            </footer>

        </div> <!-- Menutup <div id="content-wrapper"> -->
    </div> <!-- Menutup <div class="wrapper"> -->

    <!-- jQuery (Dibutuhkan untuk DataTables dan manipulasi DOM yang lebih mudah) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Bootstrap 5 JS Bundle (Sudah termasuk Popper.js untuk dropdown & tooltips) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS (Untuk fitur tabel interaktif: pencarian, sorting, pagination) -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- DataTables Responsive (Agar tabel menyesuaikan layar HP) -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    
    <!-- SweetAlert2 JS (Untuk popup alert yang modern) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

    <!-- Custom Script untuk fungsionalitas global aplikasi -->
    <script>
        $(document).ready(function() {
            
            // 1. Inisialisasi DataTables Global
            // Menerapkan DataTables ke semua tabel yang menggunakan class 'datatable'
            if($('.datatable').length > 0) {
                $('.datatable').DataTable({
                    responsive: true,
                    language: {
                        // Menerjemahkan DataTables ke Bahasa Indonesia
                        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json',
                        search: "_INPUT_",
                        searchPlaceholder: "Cari data...",
                        lengthMenu: "Tampilkan _MENU_ data"
                    },
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                    // Styling tambahan agar sesuai dengan Bootstrap 5
                    dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
                         "<'row'<'col-sm-12'tr>>" +
                         "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                });
            }

            // 2. Fungsionalitas Toggle Sidebar (Mobile / Desktop)
            const sidebar = $('#sidebar');
            const sidebarOverlay = $('#sidebarOverlay');
            
            $('#sidebarToggle').on('click', function() {
                sidebar.toggleClass('active');
                sidebarOverlay.toggleClass('active');
            });
            
            // Menutup sidebar jika overlay gelap (di mode mobile) di-klik
            sidebarOverlay.on('click', function() {
                sidebar.removeClass('active');
                sidebarOverlay.removeClass('active');
            });
            
            // Perbaiki layout ketika layar di-resize dari mobile ke desktop
            $(window).resize(function() {
                if ($(window).width() > 768) {
                    sidebar.removeClass('active');
                    sidebarOverlay.removeClass('active');
                }
            });
            
            // 3. Inisialisasi Tooltips Bootstrap (Untuk keterangan tambahan saat kursor di-hover)
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // 4. Konfirmasi Logout Global menggunakan SweetAlert2
        function konfirmasiLogout(event) {
            // Mencegah link default terbuka
            event.preventDefault(); 
            
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin keluar dari sistem?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545', // Warna merah (Danger)
                cancelButtonColor: '#6c757d', // Warna abu-abu (Secondary)
                confirmButtonText: '<i class="bi bi-box-arrow-right"></i> Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true // Menukar posisi tombol konfirmasi dan batal
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading sebentar agar transisi terasa halus
                    Swal.fire({
                        title: 'Memproses...',
                        html: 'Sedang mengeluarkan akun Anda.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Arahkan ke URL logout
                    window.location.href = "<?= BASEURL; ?>/auth/logout";
                }
            });
        }
        
        // 5. Konfirmasi Hapus Data Global
        // Digunakan di seluruh halaman yang memiliki tombol hapus data (CRUD)
        function konfirmasiHapus(url, itemName) {
            Swal.fire({
                title: 'Hapus Data?',
                html: "Anda akan menghapus data <b>" + itemName + "</b>.<br>Data yang dihapus mungkin tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu sebentar.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Arahkan ke URL proses hapus
                    window.location.href = url;
                }
            });
        }
    </script>
</body>
</html>