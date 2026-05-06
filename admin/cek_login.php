<?php
// Aktifkan session php
session_start();

include '../koneksi.php';
include '../security.php';

// Validasi CSRF token
if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token tidak valid!');
}

// Sanitasi input
$username = sanitizeInput($_POST['username']);
$password = $_POST['password']; // Password tidak perlu sanitasi di sini

// Gunakan prepared statement untuk mencegah SQL Injection
$stmt = $koneksi->prepare("SELECT id_user, username, password FROM tb_login WHERE username = ?");
if ($stmt === false) {
    logError("Prepare failed: " . $koneksi->error);
    header("Location: login.php?pesan=gagal");
    exit;
}

$stmt->bind_param("s", $username);

if (!$stmt->execute()) {
    logError("Execute failed: " . $stmt->error);
    header("Location: login.php?pesan=gagal");
    exit;
}

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Verifikasi password menggunakan password_verify
    if (verifyPassword($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['status'] = "login";
        $_SESSION['login_time'] = time();
        
        $stmt->close();
        header("Location: dashboard.php");
        exit;
    } else {
        $stmt->close();
        header("Location: login.php?pesan=gagal");
        exit;
    }
} else {
    $stmt->close();
    header("Location: login.php?pesan=gagal");
    exit;
}

$koneksi->close();
?>