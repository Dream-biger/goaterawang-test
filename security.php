<?php
/**
 * Security Helper Functions
 * Untuk menjaga keamanan aplikasi dari berbagai serangan
 */

// ===== PASSWORD HASHING =====
/**
 * Hash password dengan bcrypt
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verifikasi password dengan hash
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// ===== CSRF TOKEN =====
/**
 * Generate CSRF token dan simpan di session
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifikasi CSRF token dari form
 */
function verifyCSRFToken($token) {
    if (empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * Tampilkan CSRF token hidden input untuk form
 */
function csrfTokenInput() {
    echo '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

// ===== INPUT SANITIZATION =====
/**
 * Escape string untuk output HTML (mencegah XSS)
 */
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize input dari user
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// ===== FILE UPLOAD VALIDATION =====
/**
 * Validasi file upload (untuk gambar)
 * Return: ['success' => bool, 'filename' => string, 'error' => string]
 */
function validateImageUpload($file, $folder = '../uploads/') {
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $response = [
        'success' => false,
        'filename' => '',
        'error' => ''
    ];
    
    // Cek apakah file ada
    if (empty($file['name'])) {
        $response['error'] = 'File tidak diunggah';
        return $response;
    }
    
    // Cek error
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $response['error'] = 'Terjadi error saat upload: ' . $file['error'];
        return $response;
    }
    
    // Cek ukuran file
    if ($file['size'] > $max_size) {
        $response['error'] = 'Ukuran file terlalu besar (max 5MB)';
        return $response;
    }
    
    // Validasi ekstensi
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext)) {
        $response['error'] = 'Tipe file tidak diizinkan. Gunakan: ' . implode(', ', $allowed_ext);
        return $response;
    }
    
    // Validasi MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mime, $allowed_mimes)) {
        $response['error'] = 'File dianggap mencurigakan (MIME type tidak valid)';
        return $response;
    }
    
    // Generate nama file unik
    $unique_filename = uniqid() . '.' . $ext;
    
    // Ensure folder exists
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    
    $target_path = $folder . $unique_filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        $response['success'] = true;
        $response['filename'] = $unique_filename;
    } else {
        $response['error'] = 'Gagal memindahkan file upload';
    }
    
    return $response;
}

// ===== SESSION MANAGEMENT =====
/**
 * Check apakah user sudah login
 */
function isLoggedIn() {
    return isset($_SESSION['status']) && $_SESSION['status'] == 'login';
}

/**
 * Redirect jika belum login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php?pesan=belum_login");
        exit();
    }
}

// ===== ERROR HANDLING =====
/**
 * Log error (opsional, bisa ditambah ke file atau database)
 */
function logError($message) {
    $log_file = '../logs/error.log';
    if (!is_dir('../logs')) {
        mkdir('../logs', 0755, true);
    }
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message\n";
    file_put_contents($log_file, $log_message, FILE_APPEND);
}

?>
