<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/tabel.css">
</head>
<body>

<?php 
session_start();
include '../koneksi.php';
include '../security.php';

// Strict session check
requireLogin();

// Validasi ID dari URL
if (empty($_GET['id_fas']) || !is_numeric($_GET['id_fas'])) {
    header("Location: ../dashboard.php");
    exit;
}

$id_fas = (int)$_GET['id_fas'];

// Gunakan prepared statement untuk query
$stmt = $koneksi->prepare("SELECT * FROM tb_fasilitas WHERE id_fas = ?");
if ($stmt === false) {
    logError("Prepare failed: " . $koneksi->error);
    header("Location: ../dashboard.php");
    exit;
}

$stmt->bind_param("i", $id_fas);
if (!$stmt->execute()) {
    logError("Execute failed: " . $stmt->error);
    header("Location: ../dashboard.php");
    exit;
}

$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: ../dashboard.php");
    exit;
}

$d = $result->fetch_assoc();
$stmt->close();
?>

    <div class="container-fluid">
    <button id="toggleSidebar" class="btn btn-primary d-md-none">☰</button>
        <div class="row">
<!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <?php 
                    $data = mysqli_query($koneksi,"select * from tb_login");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while($user = mysqli_fetch_array($data)){
                ?>
                <h2 class="text-white text-center py-3"><?php echo escape($user['username']);?></h2>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="../dashboard.php" class="nav-link">Fasilitas</a></li>
                    <li class="nav-item"><a href="../galeri.php" class="nav-link">Galeri</a></li>
                    <li class="nav-item"><a href="../paket.php" class="nav-link">Paket Wisata</a></li>
                    <li class="nav-item"><a href="../saran.php" class="nav-link">Review Pengunjung</a></li>
                    <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
                </ul>
                <?php
                        }
                    }
                ?>
            </nav>
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="sticky-header d-flex align-items-center mb-4 px-3">
            <img src="../img/LOGO/LOGO HIJAU BG KOSONG.png" alt="Logo" width="50" height="50" class="me-2">
            <h1 class="m-0 fs-3 fw-bold">GOA TERAWANG ECO PARK</h1>
            </div>
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2>Edit Fasilitas</h2>
                        <button onclick="window.location.href='../dashboard.php'" class="btn btn-primary">Kembali</button>
                    </div>
                <!-- Form Edit Fasilitas -->
                <div class="card mt-4 p-4">
                    <h2 class="text-center mb-4">Edit Fasilitas</h2>
                    <form method="post" action="update.php" enctype="multipart/form-data">
                        <?php csrfTokenInput(); ?>
                        <div class="mb-3">
                            <label class="form-label">Nama Fasilitas</label>
                            <input type="hidden" name="id_fas" value="<?php echo escape($d['id_fas']); ?>">
                            <input type="text" name="nama_fas" class="form-control" value="<?php echo escape($d['nama_fas']); ?>" required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required maxlength="500"><?php echo escape($d['deskripsi']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Logo</label>
                            <input type="file" name="logo_fas" class="form-control" accept="image/jpeg,image/png,image/gif">
                            <?php if (!empty($d['logo_fas'])) { ?>
                                <p class="mt-2">Logo Saat Ini:</p>
                                <img src="../uploads/<?php echo escape($d['logo_fas']); ?>" width="100px" alt="Logo Saat Ini">
                            <?php } ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Gambar</label>
                            <input type="file" name="gambar_fas" class="form-control" accept="image/jpeg,image/png,image/gif">
                            <?php if (!empty($d['gambar_fas'])) { ?>
                                <p class="mt-2">Gambar Saat Ini:</p>
                                <img src="../uploads/<?php echo escape($d['gambar_fas']); ?>" width="100px" alt="Gambar Saat Ini">
                            <?php } ?>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan</button>
                    </form>
                </div>

            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('toggleSidebar').addEventListener('click', function () {
        document.querySelector('.sidebar').classList.toggle('active');
    });
</script>

</body>
</html>
