# 🔧 TECHNICAL ARCHITECTURE & API DOCUMENTATION

## 1. SYSTEM COMPONENTS OVERVIEW

### 1.1 Frontend Components
```
Website Structure:
└── HTML Pages (Public)
    ├── index.php (Homepage with hero section, packages preview)
    ├── paket.php (All packages display)
    ├── fasilitas.php (All facilities display)
    ├── galeri.php (Photo gallery)
    ├── review.php (Visitor reviews/carousel)
    ├── about.html (About section)
    ├── contact.html (Contact info)
    └── paket_wisata/
        └── detail_paket.php (Individual package detail)

└── Admin Pages
    └── admin/
        ├── login.php (Authentication)
        ├── dashboard.php (Admin home)
        ├── paket.php (Manage packages)
        ├── fasilitas.php (Manage facilities)
        ├── galeri.php (Manage gallery)
        ├── saran.php (View customer feedback)
        └── [Module Folders]/
            ├── edit.php (Edit form)
            ├── tambah.php (Add form)
            ├── tambah_aksi.php (Insert handler)
            ├── update.php (Update handler)
            └── hapus.php (Delete handler)

└── Assets
    ├── css/ (Bootstrap, Font Awesome, Custom styles)
    ├── js/ (jQuery, custom.js, owl carousel)
    ├── images/ (Static images)
    ├── img/ (Logo, etc)
    └── uploads/ (User uploaded content)
```

### 1.2 Backend Architecture

#### PHP Backend
```
Server: Apache/Nginx via Laragon
PHP Version: 8.1
Port: 80 (default)

Entry Points:
├── koneksi.php (Database connection)
├── security.php (Security functions)
└── [Page files that include koneksi.php]

Database Layer:
└── mysqli (Native MySQL connection)
    └── localhost:3306/db_goatrawang
```

#### Python Chatbot Backend
```
Framework: FastAPI
Server: Uvicorn ASGI server
Port: 5000 or 8000

Structure:
CHAT_BOT/chatbot_api/
├── app.py (Main FastAPI application)
├── paket_data.py (Data processing)
├── knowledge_base.json (FAQ & responses)
├── requirements.txt (Dependencies)
├── venv/ (Virtual environment)
└── .env (Configuration)

Requirements:
- fastapi
- uvicorn
- requests
- python-dotenv
```

### 1.3 Database Layer
```
Database: MySQL 8.0
Connection: localhost:3306
Database Name: db_goatrawang
User: root (development)

Tables:
├── tb_login (Admin credentials)
├── tb_paketwisata (Travel packages)
├── tb_fasilitas (Facilities)
├── tb_galeri (Gallery images)
└── tb_saran (Customer reviews)
```

---

## 2. API SPECIFICATION

### 2.1 Chatbot REST API

#### Base URL
```
http://127.0.0.1:5000
```

#### Endpoints

##### 1. Send Message / Get Response
```
Method: POST
Endpoint: /chat
Content-Type: application/json

Request Body:
{
  "message": "Berapa harga paket meeting?",
  "session_id": "visitor_12345",  // Optional
  "context": {}  // Optional - previous context
}

Response (200 OK):
{
  "status": "success",
  "response": "Paket meeting kami mulai dari Rp. 107.250 per pax dengan fasilitas...",
  "suggestions": [
    "Lihat detail paket",
    "Hubungi kami",
    "Booking sekarang"
  ],
  "confidence": 0.95,
  "timestamp": "2025-05-02T10:30:45Z"
}

Response (400 Bad Request):
{
  "status": "error",
  "message": "Message is required",
  "code": "INVALID_INPUT"
}

Response (500 Server Error):
{
  "status": "error",
  "message": "Internal server error",
  "code": "SERVER_ERROR"
}
```

##### 2. Get Package List (for chatbot)
```
Method: GET
Endpoint: /packages
Content-Type: application/json

Response (200 OK):
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "nama": "PAKET MEETING DAGO",
      "harga": "Rp. 107.250",
      "fasilitas": ["Aula", "Parkir Gratis", "Sound System"],
      "deskripsi": "Paket meeting di dalam aula goa terawang..."
    },
    ...
  ],
  "total": 3
}
```

##### 3. Get Facilities List
```
Method: GET
Endpoint: /facilities
Content-Type: application/json

Response (200 OK):
{
  "status": "success",
  "data": [
    {
      "id": 11,
      "nama": "Mushola",
      "deskripsi": "Tempat beribadah untuk umat muslim"
    },
    ...
  ]
}
```

##### 4. Get Reviews (for chatbot recommendation)
```
Method: GET
Endpoint: /reviews?limit=5
Content-Type: application/json

Response (200 OK):
{
  "status": "success",
  "reviews": [
    {
      "nama": "Mamo",
      "rating": 5,
      "pesan": "tempatnya bersih, ada atv dan rainbow slide"
    },
    ...
  ]
}
```

---

## 3. DATABASE SCHEMA DETAILS

### 3.1 Table: tb_login

```sql
CREATE TABLE tb_login (
  id_user INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

Current Data:
- username: "Admin123"
- password: "admin1234" (NEEDS HASHING!)
```

**Security Issues:**
- ❌ Password stored in plain text
- ❌ No SALT
- ❌ No password history
- ❌ No account lockout

**Recommendations:**
```php
// Use password_hash
$hash = password_hash("admin1234", PASSWORD_BCRYPT);

// Verify
password_verify($password, $hash);
```

### 3.2 Table: tb_paketwisata

```sql
CREATE TABLE tb_paketwisata (
  id_paket INT PRIMARY KEY AUTO_INCREMENT,
  nama_paket VARCHAR(255) NOT NULL,
  fasilitas VARCHAR(255) NOT NULL,
  deskripsi_paket VARCHAR(255) NOT NULL,
  harga_paket VARCHAR(255) NOT NULL,
  foto_paket VARCHAR(255) NOT NULL
);

Relationships:
- fasilitas: comma-separated ID or text (should be normalized)
- foto_paket: path to image file in /uploads/
```

**Issues:**
- ⚠️ fasilitas stored as comma-separated string (denormalized)
- ⚠️ Should use junction table for Many-to-Many relationship

**Recommended Schema:**
```sql
-- Create junction table
CREATE TABLE paket_fasilitas (
  id INT PRIMARY KEY AUTO_INCREMENT,
  id_paket INT NOT NULL,
  id_fasilitas INT NOT NULL,
  FOREIGN KEY (id_paket) REFERENCES tb_paketwisata(id_paket),
  FOREIGN KEY (id_fasilitas) REFERENCES tb_fasilitas(id_fas)
);
```

### 3.3 Table: tb_fasilitas

```sql
CREATE TABLE tb_fasilitas (
  id_fas INT PRIMARY KEY AUTO_INCREMENT,
  nama_fas VARCHAR(255) NOT NULL,
  deskripsi VARCHAR(1000) NOT NULL,
  logo_fas VARCHAR(255) NOT NULL,
  gambar_fas VARCHAR(255) NOT NULL
);

Fields:
- logo_fas: SVG or icon file path
- gambar_fas: Main facility image
```

### 3.4 Table: tb_galeri

```sql
CREATE TABLE tb_galeri (
  id_galeri INT PRIMARY KEY AUTO_INCREMENT,
  nama_galeri VARCHAR(255) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  gambar_galeri VARCHAR(255) NOT NULL
);

Fields:
- gambar_galeri: Image file path in /admin/uploads/
```

### 3.5 Table: tb_saran

```sql
CREATE TABLE tb_saran (
  id_saran INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(255) NOT NULL,
  pesan VARCHAR(500) NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  email VARCHAR(255) NOT NULL,
  gambar VARCHAR(255) NOT NULL
);

Fields:
- gambar: comma-separated file paths (denormalized)
- tanggal: auto-set to current timestamp

Indexes:
- Consider adding INDEX on email, tanggal for faster queries
```

---

## 4. FILE UPLOAD HANDLING

### Current Implementation

#### Upload Directories
```
/uploads/               (Public packages & general files)
/admin/uploads/         (Admin uploaded files)
/saran/uploads/         (Customer feedback images)
```

#### File Upload Flow
```php
// 1. Receive file from $_FILES
$gambar = $_FILES['gambar'];

// 2. Generate unique filename
$nama_file = uniqid() . "_" . $gambar['name'];

// 3. Move to target directory
move_uploaded_file(
  $gambar['tmp_name'],
  'uploads/' . $nama_file
);

// 4. Store path in database
$path = 'uploads/' . $nama_file;
```

#### Security Issues & Recommendations

| Issue | Current | Recommended |
|-------|---------|-------------|
| File type validation | ❌ None | ✅ Validate MIME type |
| File size limit | ❌ None | ✅ Max 5MB per file |
| Executable files | ❌ Can upload .php | ✅ Whitelist only image types |
| File permissions | ❌ Default | ✅ 644 permissions |
| Directory traversal | ⚠️ basename() | ✅ Strict validation |
| Virus scanning | ❌ None | ✅ Use ClamAV or API |

### Recommended Implementation

```php
function uploadFile($file, $targetDir = 'uploads/') {
  // Whitelist allowed extensions
  $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  
  if (!in_array($ext, $allowed)) {
    throw new Exception("File type not allowed");
  }
  
  // Check file size (5MB)
  if ($file['size'] > 5 * 1024 * 1024) {
    throw new Exception("File too large");
  }
  
  // Validate MIME type
  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  $mime = finfo_file($finfo, $file['tmp_name']);
  $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
  
  if (!in_array($mime, $allowed_mimes)) {
    throw new Exception("Invalid file type");
  }
  
  // Generate unique filename
  $newName = bin2hex(random_bytes(16)) . '.' . $ext;
  $targetPath = $targetDir . $newName;
  
  // Move file
  if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    throw new Exception("Upload failed");
  }
  
  // Set permissions
  chmod($targetPath, 0644);
  
  return $newName;
}
```

---

## 5. CONNECTION STRINGS

### MySQL Connection (PHP)

File: `koneksi.php`
```php
<?php
// Development
$koneksi = mysqli_connect(
  'localhost',      // host
  'root',           // user
  '',               // password
  'db_goatrawang'   // database
);

// Check connection
if (mysqli_connect_errno()) {
  die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8mb4");
?>
```

**Issues:**
- ❌ Hardcoded credentials
- ❌ No error handling
- ❌ No prepared statements

**Recommended:**
```php
<?php
// Use environment variables
$host = $_ENV['DB_HOST'] ?? 'localhost';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? '';
$db = $_ENV['DB_NAME'] ?? 'db_goatrawang';

try {
  $koneksi = mysqli_connect($host, $user, $pass, $db);
  if (!$koneksi) {
    throw new Exception(mysqli_connect_error());
  }
  mysqli_set_charset($koneksi, "utf8mb4");
} catch (Exception $e) {
  error_log("Database connection error: " . $e->getMessage());
  die("Database connection error");
}
?>
```

---

## 6. SECURITY AUDIT

### High Priority Issues

| # | Issue | Impact | Solution |
|---|-------|--------|----------|
| 1 | SQL Injection | HIGH | Use prepared statements everywhere |
| 2 | Plain text passwords | HIGH | Implement password hashing (bcrypt) |
| 3 | No input validation | HIGH | Validate/sanitize all inputs |
| 4 | File upload vulnerabilities | HIGH | Implement file type/size checks |
| 5 | CSRF protection | MEDIUM | Add CSRF tokens to forms |
| 6 | Session security | MEDIUM | Add session timeout, secure flags |
| 7 | XSS vulnerabilities | MEDIUM | Escape output with htmlspecialchars() |

### Implementation Priority

```
Week 1: Issues #1, #2, #3 (Critical)
Week 2: Issues #4, #5, #6
Week 3: Issue #7 (XSS)
```

---

## 7. DEPLOYMENT CHECKLIST

- [ ] Database backed up
- [ ] `.env` file created with production credentials
- [ ] `koneksi.php` updated to use environment variables
- [ ] File upload directories with 755 permissions
- [ ] `/uploads/` excluded from version control (.gitignore)
- [ ] HTTPS enabled
- [ ] Security headers configured (Apache)
- [ ] Database user with limited privileges
- [ ] Password hashing implemented
- [ ] Error logging configured
- [ ] Prepared statements implemented
- [ ] Input validation implemented across all forms

---

## 8. PERFORMANCE OPTIMIZATION

### Database Optimizations
```sql
-- Add indexes for frequently queried fields
ALTER TABLE tb_paketwisata ADD INDEX idx_nama (nama_paket);
ALTER TABLE tb_fasilitas ADD INDEX idx_nama (nama_fas);
ALTER TABLE tb_saran ADD INDEX idx_tanggal (tanggal);
ALTER TABLE tb_galeri ADD INDEX idx_nama (nama_galeri);

-- Add composite index for common queries
ALTER TABLE tb_saran ADD INDEX idx_email_tanggal (email, tanggal);
```

### PHP Optimizations
```php
// 1. Use mysqli_multi_query for batch operations
// 2. Cache frequently accessed data
// 3. Use prepared statements (faster than string concatenation)
// 4. Implement pagination for large result sets

// Example pagination:
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM tb_saran LIMIT $limit OFFSET $offset";
```

### Frontend Optimizations
```
- Minify CSS/JS
- Compress images (use WebP format)
- Lazy loading for gallery images
- CDN for Font Awesome, Bootstrap
- Browser caching headers
```

---

**Document Version**: 1.0  
**Last Updated**: May 2, 2026
