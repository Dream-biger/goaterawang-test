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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas - Goa Terawang</title>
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
            color: white;
            text-decoration: none;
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
                        <a href="dashboard.php" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="fasilitas.php" class="nav-link active">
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
                        <div>
                            <h1>Manajemen Fasilitas</h1>
                            <small style="color: #6b7280;">Kelola semua fasilitas Goa Terawang</small>
                        </div>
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

                <!-- Daftar Fasilitas -->
                <div class="card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-building" style="margin-right: 10px;"></i>Daftar Fasilitas</h2>
                        <button onclick="document.getElementById('tambah-form').scrollIntoView({ behavior: 'smooth' })" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Fasilitas
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>Nama Fasilitas</th>
                                    <th>Deskripsi</th>
                                    <th>Logo</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $no=1;
                            $data = mysqli_query($koneksi,"select * from tb_fasilitas");
                            if ($data && mysqli_num_rows($data) > 0) {
                                while($d = mysqli_fetch_array($data)){
                            ?>
                                <tr>
                                    <td><strong><?php echo $no++;?></strong></td>
                                    <td><strong><?php echo escape($d['nama_fas']);?></strong></td>
                                    <td><?php echo escape(substr($d['deskripsi'], 0, 50) . (strlen($d['deskripsi']) > 50 ? '...' : ''));?></td>
                                    <td>
                                        <?php if (!empty($d['logo_fas'])) { ?>
                                            <a href="uploads/<?php echo escape($d['logo_fas']); ?>" target="_blank" style="text-decoration: none;">
                                                <img src="uploads/<?php echo escape($d['logo_fas']); ?>" width="45px" height="45px" alt="Logo" style="border-radius: 6px; object-fit: cover;">
                                            </a>
                                        <?php } else { ?>
                                            <span style="color: #9ca3af;">-</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($d['gambar_fas'])) { ?>
                                            <a href="uploads/<?php echo escape($d['gambar_fas']); ?>" target="_blank" style="text-decoration: none;">
                                                <img src="uploads/<?php echo escape($d['gambar_fas']); ?>" width="45px" height="45px" alt="Gambar" style="border-radius: 6px; object-fit: cover;">
                                            </a>
                                        <?php } else { ?>
                                            <span style="color: #9ca3af;">-</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <a class="tomboledit" href="fasilitas/edit.php?id_fas=<?php echo escape($d['id_fas'])?>"><i class="fas fa-edit"></i>Edit</a>
                                        <a class="tombolhapus" href="fasilitas/hapus.php?id_fas=<?php echo escape($d['id_fas'])?>" onclick="return confirm('Yakin ingin menghapus data ini?');"><i class="fas fa-trash"></i>Hapus</a>
                                    </td>
                                </tr>
                                <?php
                                }
                            } else {
                                echo '<tr><td colspan="6" style="text-align: center; color: #9ca3af; padding: 30px;">Belum ada data fasilitas</td></tr>';
                            }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="section-divider"></div>

                <!-- Form Tambah Fasilitas -->
                <div class="card" id="tambah-form">
                    <h2><i class="fas fa-plus-circle" style="margin-right: 10px;"></i>Tambah Fasilitas Baru</h2>
                    <form method="post" action="fasilitas/tambah_aksi.php" enctype="multipart/form-data">
                        <?php csrfTokenInput(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama Fasilitas</label>
                                    <input type="text" name="nama_fas" class="form-control" placeholder="Contoh: Mushola, Toilet, Cafe, dll" required maxlength="100">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Upload Logo (JPG, PNG, GIF)</label>
                                    <input type="file" name="gambar_file" class="form-control" accept="image/jpeg,image/png,image/gif">
                                    <small style="color: #6b7280;">Max 5MB</small>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Fasilitas</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail dan keunggulan fasilitas ini..." required maxlength="500"></textarea>
                            <small style="color: #6b7280;">Max 500 karakter</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Gambar Utama (JPG, PNG, GIF)</label>
                            <input type="file" name="gambar_fas" class="form-control" accept="image/jpeg,image/png,image/gif">
                            <small style="color: #6b7280;">Max 5MB - Gambar berkualitas tinggi direkomendasikan</small>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-save"></i> Simpan Fasilitas
                        </button>
                    </form>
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
