<?php
session_start();
include '../koneksi.php';
include '../security.php';

// Strict session check
if (empty($_SESSION['status']) || $_SESSION['status'] != "login" || empty($_SESSION['user_id'])) {
    header("location:login.php?pesan=belum_login");
    exit;
}

// Session timeout check (optional: 1 hour timeout)
$timeout = 3600; // 1 hour
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout) {
    session_destroy();
    header("location:login.php?pesan=gagal");
    exit;
}

// Get statistics
$total_fasilitas = 0;
$total_galeri = 0;
$total_paket = 0;
$total_saran = 0;

$result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM tb_fasilitas");
if ($result) $total_fasilitas = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM tb_galeri");
if ($result) $total_galeri = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM tb_paketwisata");
if ($result) $total_paket = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM tb_saran");
if ($result) $total_saran = mysqli_fetch_assoc($result)['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Goa Terawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/tabel.css">
    <style>
        :root {
            --primary: #10b981;
            --secondary: #059669;
            --dark: #042102;
            --light: #f3f4f6;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            background: #042102;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            padding-top: 20px;
            position: fixed;
            width: 260px;
            min-height: 100vh;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar .sidebar-header {
            text-align: center;
            padding: 20px 15px;
            border-bottom: 2px solid var(--primary);
            margin-bottom: 20px;
        }

        .sidebar .sidebar-header h3 {
            color: var(--primary);
            font-weight: 700;
            font-size: 18px;
            margin: 0;
        }

        .sidebar .nav-link {
            color: #a0aec0;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--primary);
            border-left-color: var(--primary);
            padding-left: 25px;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }

        main {
            margin-left: 260px;
            padding: 30px;
            transition: all 0.3s ease;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-title img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .header-title h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--white);
            padding: 10px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .stat-card.fasilitas {
            border-left-color: #3b82f6;
        }

        .stat-card.galeri {
            border-left-color: #f59e0b;
        }

        .stat-card.paket {
            border-left-color: #ec4899;
        }

        .stat-card.saran {
            border-left-color: #8b5cf6;
        }

        .stat-content h3 {
            color: #6b7280;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            background-size: cover;
        }

        .stat-card.fasilitas .stat-icon {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .stat-card.galeri .stat-icon {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .stat-card.paket .stat-icon {
            background: rgba(236, 72, 153, 0.1);
            color: #ec4899;
        }

        .stat-card.saran .stat-icon {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }

        .card {
            background-color: var(--white);
            border: none;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .card h2 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .btn-primary {
            background: #10b981;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
            background: #059669;
        }

        .btn-success {
            background: #10b981;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 600;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
            background: #059669;
        }

        .table {
            color: var(--dark);
            border: none;
        }
#042102
        .table thead th {
            background: linear-gradient(135deg, var(--dark) 0%, #1a3a1a 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: background 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f9fafb;
        }

        .form-label {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .tomboledit, .tombolhapus {
            min-width: 90px;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .tomboledit {
            background-color: #fbbf24;
            color: #78350f;
        }

        .tomboledit:hover {
            background-color: #f59e0b;
            color: #451a03;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }

        .tombolhapus {
            background-color: #ef4444;
            color: white;
        }

        .tombolhapus:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        .toggle-btn {
            display: none;
            background: var(--white);
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            z-index: 2000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #d1d5db, transparent);
            margin: 30px 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 100%;
                position: fixed;
                z-index: 999;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            main {
                margin-left: 0;
                padding: 20px;
            }

            .toggle-btn {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 2001;
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-title h1 {
                font-size: 22px;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }
        }

        .quick-action-card {
            transition: all 0.3s ease;
        }

        .quick-action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <button id="toggleSidebar" class="toggle-btn">
        <i class="fas fa-bars"></i>
    </button>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="sidebar">
                <?php 
                    $data = mysqli_query($koneksi,"select * from tb_login");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while($d = mysqli_fetch_array($data)){
                ?>
                <div class="sidebar-header">
                    <h3><i class="fas fa-key"></i> Admin</h3>
                    <small style="color: #10b981;">Logged in: <?php echo escape($d['username']);?></small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="fasilitas.php" class="nav-link">
                            <i class="fas fa-building"></i>
                            <span>Fasilitas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="galeri.php" class="nav-link">
                            <i class="fas fa-images"></i>
                            <span>Galeri</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="paket.php" class="nav-link">
                            <i class="fas fa-ticket-alt"></i>
                            <span>Paket Wisata</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="saran.php" class="nav-link">
                            <i class="fas fa-comments"></i>
                            <span>Review</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link" style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
                <?php
                        }
                    }
                ?>
            </nav>
            
            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10">
                <!-- Header Section -->
                <div class="header-section">
                    <div class="header-title">
                        <img src="../img/LOGO/LOGO HIJAU BG KOSONG.png" alt="Logo" />
                        <h1>GOA TERAWANG ECO PARK</h1>
                    </div>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php 
                                $data = mysqli_query($koneksi,"select username from tb_login limit 1");
                                if ($data && mysqli_num_rows($data) > 0) {
                                    $user = mysqli_fetch_assoc($data);
                                    echo substr($user['username'], 0, 1);
                                }
                            ?>
                        </div>
                        <div>
                            <small style="color: #9ca3af;">Admin</small>
                            <p style="margin: 0; font-weight: 600; color: var(--dark);">
                                <?php 
                                    $data = mysqli_query($koneksi,"select username from tb_login limit 1");
                                    if ($data && mysqli_num_rows($data) > 0) {
                                        $user = mysqli_fetch_assoc($data);
                                        echo escape($user['username']);
                                    }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Statistics Dashboard -->
                <div class="stats-container">
                    <div class="stat-card fasilitas">
                        <div class="stat-content">
                            <h3>Fasilitas</h3>
                            <div class="stat-number"><?php echo $total_fasilitas; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>

                    <div class="stat-card galeri">
                        <div class="stat-content">
                            <h3>Galeri</h3>
                            <div class="stat-number"><?php echo $total_galeri; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-images"></i>
                        </div>
                    </div>

                    <div class="stat-card paket">
                        <div class="stat-content">
                            <h3>Paket Wisata</h3>
                            <div class="stat-number"><?php echo $total_paket; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                    </div>

                    <div class="stat-card saran">
                        <div class="stat-content">
                            <h3>Review Pengunjung</h3>
                            <div class="stat-number"><?php echo $total_saran; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                    </div>
                </div>
#10b981
                <!-- Welcome Section -->
                <div class="card" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; margin-top: 30px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 style="color: white; margin-bottom: 10px;">Selamat Datang di Dashboard Admin!</h2>
                            <p style="color: rgba(255,255,255,0.9); margin: 0;">Kelola semua aspek Goa Terawang Eco Park dari sini. Update konten terbaru untuk memberikan pengalaman terbaik kepada pengunjung.</p>
                        </div>
                        <div style="font-size: 60px; opacity: 0.2;">
                            <i class="fas fa-mountain"></i>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div style="margin-top: 30px;">
                    <h3 style="color: var(--dark); font-weight: 700; margin-bottom: 20px;">Aksi Cepat</h3>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <a href="fasilitas.php" class="text-decoration-none">
                                <div class="card quick-action-card" style="border-left: 4px solid #3b82f6;">
                                    <div style="padding: 20px; text-align: center;">
                                        <i class="fas fa-plus-circle" style="font-size: 32px; color: #3b82f6; margin-bottom: 15px; display: block;"></i>
                                        <h5 style="color: var(--dark); margin: 0;">Tambah Fasilitas</h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="galeri.php" class="text-decoration-none">
                                <div class="card quick-action-card" style="border-left: 4px solid #f59e0b;">
                                    <div style="padding: 20px; text-align: center;">
                                        <i class="fas fa-image" style="font-size: 32px; color: #f59e0b; margin-bottom: 15px; display: block;"></i>
                                        <h5 style="color: var(--dark); margin: 0;">Upload Galeri</h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="paket.php" class="text-decoration-none">
                                <div class="card quick-action-card" style="border-left: 4px solid #ec4899;">
                                    <div style="padding: 20px; text-align: center;">
                                        <i class="fas fa-tag" style="font-size: 32px; color: #ec4899; margin-bottom: 15px; display: block;"></i>
                                        <h5 style="color: var(--dark); margin: 0;">Kelola Paket</h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="saran.php" class="text-decoration-none">
                                <div class="card quick-action-card" style="border-left: 4px solid #8b5cf6;">
                                    <div style="padding: 20px; text-align: center;">
                                        <i class="fas fa-star" style="font-size: 32px; color: #8b5cf6; margin-bottom: 15px; display: block;"></i>
                                        <h5 style="color: var(--dark); margin: 0;">Lihat Review</h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Info Section -->
                <div style="margin-top: 40px; margin-bottom: 30px;">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div class="card">
                                <h3 style="color: var(--dark); font-weight: 700; margin-bottom: 15px;"><i class="fas fa-lightbulb" style="color: #f59e0b; margin-right: 10px;"></i>Tips Manajemen</h3>
                                <ul style="color: #4b5563; padding-left: 20px; margin: 0;">
                                    <li style="margin-bottom: 10px;">Perbarui fasilitas secara berkala untuk informasi yang akurat</li>
                                    <li style="margin-bottom: 10px;">Tambahkan foto berkualitas tinggi untuk galeri yang menarik</li>
                                    <li style="margin-bottom: 10px;">Pantau review pengunjung untuk feedback penting</li>
                                    <li>Pastikan semua paket wisata sudah lengkap dengan deskripsi</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <h3 style="color: var(--dark); font-weight: 700; margin-bottom: 15px;"><i class="fas fa-info-circle" style="color: #10b981; margin-right: 10px;"></i>Info Sistem</h3>
                                <div style="color: #4b5563;">
                                    <p style="margin-bottom: 10px;"><strong>Total Item Terdaftar:</strong> <span style="color: var(--dark); font-weight: 600;"><?php echo $total_fasilitas + $total_galeri + $total_paket; ?></span></p>
                                    <p style="margin-bottom: 10px;"><strong>Total Review:</strong> <span style="color: var(--dark); font-weight: 600;"><?php echo $total_saran; ?></span></p>
                                    <p style="margin-bottom: 0;"><strong>Status:</strong> <span style="color: #10b981; font-weight: 600;"><i class="fas fa-check-circle"></i> Sistem Berjalan Normal</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar untuk mobile
        document.getElementById('toggleSidebar')?.addEventListener('click', function () {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        });

        // Close sidebar saat link diklik (mobile)
        if (window.innerWidth <= 768) {
            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    document.querySelector('.sidebar').classList.remove('active');
                });
            });
        }

        // Set active menu berdasarkan current page
        const currentPage = window.location.pathname.split('/').pop() || 'dashboard.php';
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            const href = link.getAttribute('href').split('/').pop().split('#')[0];
            if (href === currentPage || (currentPage === '' && href === 'dashboard.php')) {
                link.classList.add('active');
            }
        });
    </script>

</body>
</html>
