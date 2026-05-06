<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
    session_start();
    include '../security.php';
    
    if(isset($_GET['pesan'])){
        $pesan = $_GET['pesan'];
        if($pesan == 'gagal'){
            echo '<div class="alert alert-danger mt-3">Login gagal! Username dan password salah!</div>';
        }else if($pesan == "logout"){
            echo '<div class="alert alert-success mt-3">Anda telah berhasil logout</div>';
        }else if($pesan == 'belum_login'){
            echo '<div class="alert alert-warning mt-3">Anda harus login untuk mengakses halaman admin</div>';
        }
    }
    ?>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
            <h3 class="text-center mb-4">Login Admin</h3>
            <form action="cek_login.php" method="POST">
                <?php csrfTokenInput(); ?>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan Username Anda" required autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan Password Anda" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
