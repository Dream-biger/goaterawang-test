<?php
session_start();
include '../koneksi.php';
include '../../security.php';

// Check session
requireLogin();

// Validasi ID
if (empty($_GET['id_paket']) || !is_numeric($_GET['id_paket'])) {
    header("location: ../paket.php");
    exit;
}

$id_paket = (int)$_GET['id_paket'];

// Ambil data paket
$stmt = $koneksi->prepare("SELECT * FROM tb_paketwisata WHERE id_paket = ?");
if ($stmt) {
    $stmt->bind_param("i", $id_paket);
    $stmt->execute();
    $result = $stmt->get_result();
    $paket = $result->fetch_assoc();
    $stmt->close();
    
    if (!$paket) {
        header("location: ../paket.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/tabel.css">
    <style>
        :root {
            --primary: #10b981;
            --secondary: #059669;
            --dark: #042102;
            --light: #f3f4f6;
        }

        body {
            background: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            background: #042102;
            min-height: 100vh;
            padding-top: 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .btn-primary {
            background: #10b981;
            border: none;
        }

        .btn-primary:hover {
            background: #059669;
        }

        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }

        .img-preview {
            max-width: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <?php 
                    $data = mysqli_query($koneksi,"select * from tb_login limit 1");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while($d = mysqli_fetch_array($data)){
                ?>
                <h2 class="text-white text-center py-3"><?php echo escape($d['username']);?></h2>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="../dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="../fasilitas.php" class="nav-link"><i class="fas fa-building"></i> Fasilitas</a></li>
                    <li class="nav-item"><a href="../galeri.php" class="nav-link"><i class="fas fa-images"></i> Galeri</a></li>
                    <li class="nav-item"><a href="../paket.php" class="nav-link"><i class="fas fa-ticket-alt"></i> Paket Wisata</a></li>
                    <li class="nav-item"><a href="../saran.php" class="nav-link"><i class="fas fa-comments"></i> Review</a></li>
                    <li class="nav-item"><a href="../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
                <?php
                        }
                    }
                ?>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="fs-3 fw-bold">Edit Paket Wisata</h1>
                    <a href="../paket.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                </div>

                <div class="card p-4">
                    <form method="post" action="update.php" enctype="multipart/form-data">
                        <?php csrfTokenInput(); ?>
                        
                        <input type="hidden" name="id_paket" value="<?php echo escape($paket['id_paket']); ?>">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Paket</label>
                                <input type="text" name="nama_paket" class="form-control" value="<?php echo escape($paket['nama_paket']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga Paket</label>
                                <input type="text" name="harga_paket" class="form-control" value="<?php echo escape($paket['harga_paket']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Paket</label>
                            <textarea name="deskripsi_paket" class="form-control" rows="4" required><?php echo escape($paket['deskripsi_paket']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Fasilitas</label>
                            <textarea name="fasilitas" class="form-control" rows="3" placeholder="Pisahkan dengan koma" required><?php echo escape($paket['fasilitas']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Gambar Paket</label>
                            <?php if (!empty($paket['foto_paket'])) { ?>
                                <div class="mb-2">
                                    <p class="text-muted">Gambar saat ini:</p>
                                    <img src="../uploads/<?php echo escape($paket['foto_paket']); ?>" alt="Foto Paket" class="img-preview">
                                </div>
                            <?php } ?>
                            <input type="file" name="foto_paket" class="form-control" accept="image/jpeg,image/png,image/gif">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar</small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                            <a href="../paket.php" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
