<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menampilkan judul dinamis, jika tidak ada gunakan nama aplikasi default -->
    <title><?= isset($judul) ? Security::escape($judul) : APP_NAME; ?></title>
    
    <!-- Favicon (Opsional, gunakan icon buku) -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 16 16%22><text y=%2214%22 font-size=%2214%22>📚</text></svg>">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    
    <!-- Custom CSS Base Layout -->
    <style>
        /* Variabel Warna Tema */
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #858796;
            --success-color: #198754;
            --info-color: #0dcaf0;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --sidebar-bg: #212529;
            --sidebar-hover: #343a40;
            --sidebar-active: #0d6efd;
            --body-bg: #f4f6f9;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: #333;
            overflow-x: hidden;
        }
        
        /* Flexbox Layout Utama */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        
        /* -------------------------
           Sidebar Styles 
           -------------------------*/
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--sidebar-bg);
            color: #fff;
            transition: all 0.3s;
            min-height: 100vh;
            z-index: 1030;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.2);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .sidebar-header h5 {
            margin: 0;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 1.2rem;
        }

        .sidebar-menu {
            padding: 10px 0;
            flex-grow: 1;
            overflow-y: auto;
        }
        
        .sidebar-heading {
            text-align: left;
            padding: 15px 20px 5px 20px;
            font-size: 0.75rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        
        #sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }
        
        #sidebar ul li a i {
            margin-right: 15px;
            font-size: 1.2rem;
            width: 25px;
            text-align: center;
        }
        
        #sidebar ul li a:hover {
            color: #fff;
            background-color: var(--sidebar-hover);
        }
        
        /* State menu aktif */
        #sidebar ul li.active > a {
            color: #fff;
            background-color: var(--sidebar-hover);
            border-left-color: var(--sidebar-active);
            font-weight: 600;
        }

        /* -------------------------
           Content & Topbar Styles 
           -------------------------*/
        #content-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: all 0.3s;
            overflow: hidden;
        }
        
        .topbar {
            height: 70px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            z-index: 1020;
            border-bottom: 1px solid #eee;
        }

        .btn-toggle {
            background: transparent;
            border: none;
            font-size: 1.5rem;
            color: var(--sidebar-bg);
            cursor: pointer;
            padding: 5px 10px;
            transition: color 0.3s;
        }

        .btn-toggle:hover {
            color: var(--primary-color);
        }
        
        .main-content {
            padding: 1.5rem;
            flex: 1;
        }
        
        /* -------------------------
           Card & Table General Styles
           -------------------------*/
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            font-weight: 600;
            padding: 1rem 1.5rem;
            border-top-left-radius: 10px !important;
            border-top-right-radius: 10px !important;
        }

        .table-responsive {
            padding: 1rem;
        }
        
        /* -------------------------
           Responsive Rules 
           -------------------------*/
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -260px;
                position: fixed;
                height: 100vh;
            }
            #sidebar.active {
                margin-left: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1025;
                top: 0;
                left: 0;
                backdrop-filter: blur(2px);
            }
            .sidebar-overlay.active {
                display: block;
            }
            .topbar {
                padding: 0 1rem;
            }
            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Memanggil fungsi flash message global dari Helper -->
    <!-- Pesan sukses/gagal akan muncul di sini secara otomatis jika session flash ada -->
    <?php Flasher::flash(); ?>

    <!-- Wrapper (Bungkus Utama Aplikasi) -->
    <div class="wrapper">
        
        <!-- Overlay Gelap (Hanya muncul di mode Mobile saat sidebar dibuka) -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>