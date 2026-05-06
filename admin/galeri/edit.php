<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/tabel.css">
</head>
<body>


    <div class="container-fluid">
    <button id="toggleSidebar" class="btn btn-primary d-md-none">☰</button>
        <div class="row">
<!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <?php 
                            include '../koneksi.php';
                            $no=1;
                            $data = mysqli_query($koneksi,"select *from tb_login");
                            while($d = mysqli_fetch_array($data)){
                            ?>
                <h2 class="text-white text-center py-3"><?php echo $d['username'];?></h2>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="../dashboard.php" class="nav-link">Fasilitas</a></li>
                    <li class="nav-item"><a href="../galeri.php" class="nav-link">Galeri</a></li>
                    <li class="nav-item"><a href="../paket.php" class="nav-link">Paket Wisata</a></li>
                    <li class="nav-item"><a href="../saran.php" class="nav-link">Review Pengunjung</a></li>
                    <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
                </ul>
                <?php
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
                        <h2>Tabel Galeri</h2>
                        <button onclick="window.location.href='../dashboard.php'" class="btn btn-primary">Kembali</button>
                    </div>
                <!-- Form Edit Galeri -->
                <div class="card mt-4 p-4" id="fasilitas">
                    <h2 class="text-center mb-4">Edit Galeri</h2>
                    <?php 
                    include '../koneksi.php';
                    $id_galeri= $_GET['id_galeri'];
                    $data = mysqli_query($koneksi, "select * from tb_galeri where id_galeri='$id_galeri'");
                    while($d = mysqli_fetch_array($data)){

                        ?>
                    <form method="post" action="update.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Nama Galeri</label>
                            <input class="from-control" type="hidden" name="id_galeri" value="<?php echo $d['id_galeri']; ?>">
                            <input type="text" name="nama_galeri" class="form-control" value="<?php echo $d['nama_galeri']; ?>"required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <input name="deskripsi" class="form-control" rows="4" value="<?php echo $d['deskripsi']; ?>" required></input>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Gambar</label>
                            <input type="file" name="gambar_galeri" class="form-control">
                            <img src="../uploads/<?php echo $d['gambar_galeri']; ?>" width="100px" alt="Gambar Saat Ini">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan</button>
                    </form>
                    <?php
        }
        ?>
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
