<?php
/**
 * SCRIPT FOR UPDATING PASSWORDS
 * Run ini sekali untuk update password lama ke hash
 * Setelah selesai, hapus file ini untuk security
 */

include 'koneksi.php';
include 'security.php';

// Hash default password
$old_password = 'admin1234';
$hashed_password = hashPassword($old_password);

// Update password di database
$stmt = $koneksi->prepare("UPDATE tb_login SET password = ? WHERE username = ?");
if ($stmt === false) {
    die("Prepare failed: " . $koneksi->error);
}

$username = 'Admin123';
$stmt->bind_param("ss", $hashed_password, $username);

if ($stmt->execute()) {
    echo "Password successfully updated to hash!";
    echo "<br>Hashed password: " . $hashed_password;
    echo "<br><br><strong>PENTING: Hapus file ini setelah selesai!</strong>";
    $stmt->close();
} else {
    echo "Error: " . $stmt->error;
}

$koneksi->close();
?>
