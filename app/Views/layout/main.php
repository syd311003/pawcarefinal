<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'PawCare' ?> - Sistem Informasi Persediaan Barang</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #ff6b6b;
            --primary-hover: #fa5252;
            --sidebar-bg: #ffffff;
            --sidebar-color: #495057;
            --body-bg: #f8f9fa;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--body-bg);
            color: #333;
        }
        
        /* Layout Wrapper */
        .wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: var(--sidebar-bg);
            color: var(--sidebar-color);
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 20px;
            background: var(--sidebar-bg);
            border-bottom: 1px solid #f1f1f1;
            display: flex;
            align-items: center;
        }

        .sidebar-header .brand-icon {
            font-size: 1.8rem;
            color: var(--primary);
            margin-right: 10px;
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        #sidebar ul.components {
            padding: 20px 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        #sidebar ul li a {
            padding: 12px 25px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            color: var(--sidebar-color);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            border-left: 4px solid transparent;
        }

        #sidebar ul li a i {
            margin-right: 15px;
            font-size: 1.2rem;
            color: #adb5bd;
            transition: all 0.3s;
        }

        #sidebar ul li a:hover, #sidebar ul li.active > a {
            color: var(--primary);
            background: #fff5f5;
            border-left: 4px solid var(--primary);
        }

        #sidebar ul li a:hover i, #sidebar ul li.active > a i {
            color: var(--primary);
        }

        /* Main Content */
        #content {
            width: 100%;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background-color: var(--body-bg);
        }

        /* Top Navbar */
        .top-navbar {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-navbar .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .avatar-circle {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.2rem;
        }

        /* Content Body */
        .content-body {
            padding: 30px;
            flex-grow: 1;
        }

        /* Card Customization */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 25px;
            overflow: hidden;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f8f9fa;
            padding: 20px 25px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        /* Buttons */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        /* Table Customization */
        .table > :not(caption) > * > * {
            padding: 1rem 1rem;
            vertical-align: middle;
        }
        .table thead th {
            font-weight: 600;
            color: #6c757d;
            background-color: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -260px;
                position: absolute;
                height: 100%;
            }
            #sidebar.active {
                margin-left: 0;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-bag-heart-fill brand-icon"></i>
            <h3>PawCare</h3>
        </div>

        <ul class="list-unstyled components">
            <li class="<?= url_is('dashboard') ? 'active' : '' ?>">
                <a href="<?= base_url('dashboard') ?>"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            </li>
            
            <li class="px-4 py-2 text-muted mt-2" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Master Data</li>
            <li class="<?= url_is('category*') ? 'active' : '' ?>">
                <a href="<?= base_url('category') ?>"><i class="bi bi-tags-fill"></i> Kategori Barang</a>
            </li>
            <li class="<?= url_is('item*') ? 'active' : '' ?>">
                <a href="<?= base_url('item') ?>"><i class="bi bi-box-seam-fill"></i> Daftar Barang</a>
            </li>

            <li class="px-4 py-2 text-muted mt-2" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Transaksi</li>
            <li class="<?= url_is('inventory*') ? 'active' : '' ?>">
                <a href="<?= base_url('inventory') ?>"><i class="bi bi-arrow-left-right"></i> Persediaan Barang</a>
            </li>
            <li class="<?= url_is('report*') ? 'active' : '' ?>">
                <a href="<?= base_url('report') ?>"><i class="bi bi-file-earmark-text-fill"></i> Laporan</a>
            </li>

            <li class="px-4 py-2 text-muted mt-2" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Sistem</li>
            <li class="<?= url_is('user*') ? 'active' : '' ?>">
                <a href="<?= base_url('user') ?>"><i class="bi bi-people-fill"></i> <?= session()->get('role') === 'superadmin' ? 'Manajemen Pengguna' : 'Profil Admin' ?></a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex align-items-center">
                <button type="button" id="sidebarCollapse" class="btn btn-light d-md-none me-3">
                    <i class="bi bi-list"></i>
                </button>
                <h4 class="mb-0 fw-bold"><?= $title ?? 'Halaman' ?></h4>
            </div>
            
            <div class="user-profile dropdown">
                <div class="d-flex align-items-center text-decoration-none dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <div class="text-end me-3 d-none d-md-block">
                        <div class="fw-bold" style="font-size: 0.95rem; line-height: 1.2;"><?= session()->get('name') ?></div>
                        <small class="text-muted"><?= session()->get('role') === 'superadmin' ? 'Superadmin' : 'Admin Biasa' ?></small>
                    </div>
                    <div class="avatar-circle">
                        <?= strtoupper(substr(session()->get('name') ?? 'A', 0, 1)) ?>
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2" style="border-radius: 12px;">
                    <li><a class="dropdown-item py-2" href="<?= base_url('user') ?>"><i class="bi bi-person me-2"></i> <?= session()->get('role') === 'superadmin' ? 'Manajemen Pengguna' : 'Profil Admin' ?></a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                </ul>
            </div>
        </nav>

        <!-- Main Body Content -->
        <div class="content-body">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('sidebarCollapse')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
