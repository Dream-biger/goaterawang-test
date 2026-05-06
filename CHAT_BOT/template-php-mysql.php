<?php
/**
 * Template Chatbot Integration
 * 
 * File ini adalah template siap pakai untuk mengintegrasikan chatbot ke website PHP
 * Cukup copy-paste ke website Anda dan sesuaikan sesuai kebutuhan
 * 
 * CATATAN PENTING:
 * 1. Pastikan file goa-chatbot-embed.js sudah ada di folder /assets/
 * 2. Update API_URL sesuai dengan server backend Anda
 * 3. Pastikan database connection sudah benar
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'password');
define('DB_NAME', 'my_website');

// Connect ke database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// ============================================
// CHATBOT CONFIGURATION
// ============================================

// Aktifkan/matikan chatbot per halaman
$show_chatbot = true;

// Konfigurasi API endpoint
// UPDATE INI SESUAI SERVER ANDA!
$chatbot_api_url = 'http://127.0.0.1:5000/chat';  // Local development
// $chatbot_api_url = 'https://api.yourdomain.com/chat';  // Production dengan domain
// $chatbot_api_url = 'https://123.45.67.89:5000/chat';  // Production dengan IP

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Escape HTML untuk mencegah XSS
 */
function escape_html($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Get page title dari database
 */
function get_page_title($page_id) {
    global $conn;
    $result = $conn->query("SELECT title FROM pages WHERE id = $page_id LIMIT 1");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['title'];
    }
    return 'My Website';
}

/**
 * Get page content dari database
 */
function get_page_content($page_id) {
    global $conn;
    $result = $conn->query("SELECT content FROM pages WHERE id = $page_id LIMIT 1");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['content'];
    }
    return 'No content found';
}

// ============================================
// TEMPLATE STARTS HERE
// ============================================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo escape_html(get_page_title(1)); ?> - My Website</title>
    
    <!-- ============= CSS ============= -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f4f4f4;
        }
        
        header {
            background: linear-gradient(135deg, #2d8b57, #1e5a3a);
            color: white;
            padding: 30px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        header .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header h1 {
            font-size: 32px;
            margin-bottom: 5px;
        }
        
        header p {
            opacity: 0.9;
        }
        
        nav {
            background: white;
            box-shadow: 0 1px 5px rgba(0,0,0,0.1);
        }
        
        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 0;
        }
        
        nav a {
            display: block;
            padding: 15px 25px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        
        nav a:hover {
            background: #2d8b57;
            color: white;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        main {
            background: white;
            margin: 30px auto;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 1000px;
        }
        
        main h2 {
            color: #2d8b57;
            margin-bottom: 20px;
        }
        
        main p {
            margin-bottom: 15px;
            text-align: justify;
        }
        
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }
        
        .alert {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        .alert strong {
            color: #856404;
        }
    </style>
</head>
<body>
    <!-- ============= HEADER ============= -->
    <header>
        <div class="container">
            <h1>🌿 Goa Terawang</h1>
            <p>Destinasi Wisata Terbaik di Blora</p>
        </div>
    </header>
    
    <!-- ============= NAVIGATION ============= -->
    <nav>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="about.php">Tentang</a></li>
            <li><a href="paket.php">Paket Wisata</a></li>
            <li><a href="contact.php">Kontak</a></li>
        </ul>
    </nav>
    
    <!-- ============= MAIN CONTENT ============= -->
    <main class="container">
        <h2><?php echo escape_html(get_page_title(1)); ?></h2>
        
        <div class="alert">
            <strong>💡 Tips:</strong> 
            Chatbot AI kami siap membantu Anda 24/7. 
            Klik tombol robot di pojok kanan bawah untuk memulai percakapan!
        </div>
        
        <?php echo get_page_content(1); ?>
        
        <p>
            Hubungi kami sekarang untuk informasi lebih lengkap atau booking paket wisata Anda.
            Tim kami siap melayani dengan sepenuh hati.
        </p>
    </main>
    
    <!-- ============= FOOTER ============= -->
    <footer>
        <p>&copy; 2026 Goa Terawang. All rights reserved.</p>
        <p>Hubungi: 0812-3751-9481</p>
    </footer>
    
    <!-- ============================================ -->
    <!-- CHATBOT WIDGET - INILAH YANG PENTING!       -->
    <!-- ============================================ -->
    
    <?php if($show_chatbot): ?>
    
    <script>
        // Inject konfigurasi chatbot sebelum load script
        window.CHATBOT_CONFIG = {
            API_URL: '<?php echo $chatbot_api_url; ?>',
            TIMEOUT: 30000
        };
    </script>
    
    <!-- Load chatbot widget -->
    <script src="/assets/goa-chatbot-embed.js"></script>
    
    <?php endif; ?>
    
    <!-- ============================================ -->
    <!-- Custom script untuk halaman Anda (opsional) -->
    <!-- ============================================ -->
    
    <script>
        // Tambahkan custom logic di sini jika diperlukan
        console.log('Website loaded successfully');
    </script>
</body>
</html>

<?php
// ============================================
// Close database connection
// ============================================
$conn->close();
?>
