<?php
session_start();
include '../koneksi.php';
include '../security.php';

// Validasi CSRF token
if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token tidak valid!');
}

// Sanitasi input
$nama = sanitizeInput($_POST['nama']);
$email = sanitizeInput($_POST['email']);
$pesan = trim($_POST['pesan']);

// Validasi input
if (empty($nama) || empty($email) || empty($pesan)) {
    echo "<script>alert('Semua field harus diisi!'); window.history.back();</script>";
    exit();
}

// Validasi format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Email tidak valid!'); window.history.back();</script>";
    exit();
}

// Validasi panjang pesan
if (strlen($pesan) < 10 || strlen($pesan) > 500) {
    echo "<script>alert('Pesan harus antara 10-500 karakter!'); window.history.back();</script>";
    exit();
}

$tanggal = date("Y-m-d H:i:s"); // Mendapatkan tanggal dan waktu saat ini

// Proses upload gambar
$gambarList = [];

if (isset($_FILES['gambar'])) {
    $jumlahFile = count($_FILES['gambar']['name']);
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

    for ($i = 0; $i < $jumlahFile; $i++) {
        if (!empty($_FILES['gambar']['name'][$i])) {
            $file = [
                'name' => $_FILES['gambar']['name'][$i],
                'tmp_name' => $_FILES['gambar']['tmp_name'][$i],
                'error' => $_FILES['gambar']['error'][$i],
                'size' => $_FILES['gambar']['size'][$i]
            ];
            
            $upload_result = validateImageUpload($file, '../uploads/');
            if ($upload_result['success']) {
                $gambarList[] = $upload_result['filename'];
            }
        }
    }
}

// Gabungkan semua nama file jadi satu string (dipisahkan koma)
$gambar = implode(',', $gambarList);

// Menyisipkan data ke dalam tabel tb_saran menggunakan prepared statement
$query = "INSERT INTO tb_saran (nama, email, pesan, tanggal, gambar) VALUES (?, ?, ?, ?, ?)";
$stmt = $koneksi->prepare($query);

if ($stmt === false) {
    logError("Prepare failed: " . $koneksi->error);
    header("Location: ../review.php?status=error");
    exit;
}

$stmt->bind_param("sssss", $nama, $email, $pesan, $tanggal, $gambar);

if ($stmt->execute()) {
    $stmt->close();
    $koneksi->close();
    header("Location: ../review.php?status=sukses");
    exit;
} else {
    logError("Execute failed: " . $stmt->error);
    $stmt->close();
    $koneksi->close();
    header("Location: ../review.php?status=error");
    exit;
}
?>
