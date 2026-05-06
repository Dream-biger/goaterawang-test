# 📖 DEVELOPER GUIDE - GETTING STARTED

## Quick Start untuk Developer Baru

### Prerequisites
- PHP 8.1+
- MySQL 8.0+
- Python 3.8+
- Laragon (atau XAMPP/WAMP)
- Git
- VS Code

---

## 1. ENVIRONMENT SETUP

### Step 1: Clone/Extract Project
```bash
cd d:\laragon\www\
git clone [repo-url] goaterawang
cd goaterawang
```

### Step 2: Setup Database
```bash
# Buka phpMyAdmin
# URL: http://localhost/phpmyadmin

# Create database
CREATE DATABASE db_goatrawang;

# Import SQL
# Import db_goatrawang.sql
```

### Step 3: Configure PHP
```bash
# File: koneksi.php
# Verify connection settings:
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'db_goatrawang';
```

### Step 4: Setup Chatbot
```bash
cd CHAT_BOT/chatbot_api

# Create venv
python -m venv venv

# Activate (Windows)
venv\Scripts\activate

# Install dependencies
pip install -r requirements.txt

# Run server
python app.py
# Server akan berjalan di http://127.0.0.1:5000
```

### Step 5: Start Web Server
```bash
# Via Laragon - click Start All
# Atau manual:
# apache start, mysql start

# Access website
# http://localhost/goaterawang/
```

---

## 2. PROJECT STRUCTURE WALKTHROUGH

```
goaterawang/
│
├── 📄 SYSTEM_DESIGN.md              ← Perancangan sistem (read first!)
├── 📄 USECASE_SPECIFICATIONS.md     ← Detail semua use case
├── 📄 TECHNICAL_ARCHITECTURE.md     ← Technical details
│
├── PUBLIC PAGES
├── index.php                        ← Homepage
├── paket.php                        ← Display semua paket
├── fasilitas.php                    ← Display fasilitas
├── galeri.php                       ← Display gallery
├── review.php                       ← Display reviews
├── about.html                       ← About page
├── contact.html                     ← Contact page
│
├── ADMIN PANEL
├── admin/
│   ├── login.php                    ← Admin login page
│   ├── dashboard.php                ← Admin dashboard
│   ├── paket.php                    ← Manage paket table
│   ├── fasilitas.php                ← Manage fasilitas
│   ├── galeri.php                   ← Manage galeri
│   ├── saran.php                    ← View customer reviews
│   ├── cek_login.php                ← Login verification (backend)
│   ├── logout.php                   ← Logout handler
│   ├── detail_paket.php             ← Package detail view
│   └── [module]/ (paket, fasilitas, galeri)
│       ├── edit.php                 ← Edit form
│       ├── update.php               ← Update handler
│       ├── tambah.php               ← Add form
│       ├── tambah_aksi.php          ← Insert handler
│       ├── hapus.php                ← Delete handler
│       └── ...
│
├── CHATBOT
├── CHAT_BOT/
│   ├── index.php                    ← Chatbot page
│   ├── README.md                    ← Chatbot doc
│   ├── EMBED_INSTRUCTIONS.md        ← How to embed widget
│   ├── assets/
│   │   ├── goa-chatbot-embed.js    ← Widget file (MAIN)
│   │   ├── app.js                  ← Old version
│   │   ├── chatbot-widget.js       ← Old version
│   │   ├── chatbot-styles.css      ← Widget styles
│   │   └── ...
│   └── chatbot_api/
│       ├── app.py                  ← FastAPI server
│       ├── paket_data.py           ← Data processing
│       ├── knowledge_base.json     ← FAQ database
│       ├── requirements.txt        ← Python dependencies
│       ├── .env                    ← Chatbot config
│       └── venv/                   ← Virtual environment
│
├── UTILITIES
├── koneksi.php                      ← Database connection
├── security.php                     ← Security functions
│
├── STATIC ASSETS
├── css/
│   ├── bootstrap.css               ← Bootstrap
│   ├── style.css                   ← Main styling
│   ├── responsive.css              ← Mobile responsive
│   └── ...
├── js/
│   ├── jquery-3.4.1.min.js        ← jQuery
│   ├── bootstrap.js                ← Bootstrap JS
│   ├── custom.js                   ← Custom scripts
│   ├── goa-chatbot-embed.js        ← Chatbot widget
│   └── ...
├── images/                          ← Static images
├── img/                             ← Logos, icons
├── fonts/                           ← Font files
│
├── USER UPLOADS
├── uploads/                         ← User uploaded files
└── admin/uploads/                   ← Admin uploaded files
```

---

## 3. COMMON DEVELOPMENT TASKS

### Task 1: Add New Feature to Homepage

**File**: `index.php`

```php
<!-- 1. Find the right section (e.g., after about section) -->
<!-- 2. Add HTML structure -->
<section class="new_section">
  <div class="container">
    <!-- Your content here -->
  </div>
</section>

<!-- 3. Add CSS in /css/style.css -->
<style>
.new_section {
  padding: 50px 0;
  background: #f8f9fa;
}
</style>
```

### Task 2: Add New Package in Database

**Method A**: Via Admin Panel
1. Login to http://localhost/goaterawang/admin/login.php
2. Click "Paket Wisata" → "Tambah"
3. Fill form, upload photo
4. Save

**Method B**: Direct SQL
```sql
INSERT INTO tb_paketwisata 
(nama_paket, fasilitas, deskripsi_paket, harga_paket, foto_paket)
VALUES 
('Paket Baru', 'Fasilitas 1, Fasilitas 2', 'Deskripsi panjang...', 'Rp. 100.000', 'foto.jpg');
```

### Task 3: Modify Chatbot Response

**File**: `CHAT_BOT/chatbot_api/knowledge_base.json`

```json
{
  "intents": [
    {
      "tag": "harga_paket",
      "patterns": ["berapa harga", "harga paket", "price"],
      "responses": ["Edit response di sini", "Response alternatif"]
    }
  ]
}
```

Then restart Python server.

### Task 4: Create New Admin Page

**Template**:

```php
<?php
// 1. Include connection & security
include "../koneksi.php";
include "../security.php";

// 2. Check session
if (!isset($_SESSION['id_user'])) {
  header("Location: login.php");
  exit;
}

// 3. Query data
$query = "SELECT * FROM tb_table";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Page Title</title>
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <!-- Header/Nav -->
  <header>
    <?php include 'header.php'; ?>
  </header>
  
  <!-- Content -->
  <div class="container">
    <h1>Page Title</h1>
    
    <!-- Display data -->
    <table class="table">
      <thead>
        <tr>
          <th>Column 1</th>
          <th>Column 2</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo $row['col1']; ?></td>
            <td><?php echo $row['col2']; ?></td>
            <td>
              <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
              <a href="hapus.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>
```

---

## 4. CODE STANDARDS

### PHP Naming Conventions
```php
// Variables: snake_case
$total_price = 100000;
$user_name = "Admin123";

// Functions: snake_case
function get_package_data($id) { }

// Classes: PascalCase (if using OOP)
class PackageManager { }

// Constants: UPPER_CASE
define('DB_HOST', 'localhost');
```

### File Organization
```
// File: admin/paket/tambah.php
// Purpose: Display form to add new package

<?php
// 1. Top: Include statements
// 2. Middle: Business logic (queries, validation)
// 3. Bottom: HTML markup (forms, output)
// 4. End: Footer include
?>
```

### SQL Best Practices
```php
// ✅ GOOD: Parameterized queries
$stmt = $koneksi->prepare("SELECT * FROM tb_paket WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// ❌ BAD: String concatenation
$query = "SELECT * FROM tb_paket WHERE id = " . $id;
mysqli_query($koneksi, $query);
```

---

## 5. DEBUGGING & TROUBLESHOOTING

### Issue 1: Page Blank
```
Solution:
1. Check PHP error log: tail -f /var/log/apache2/error.log
2. Add error display in koneksi.php:
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
```

### Issue 2: Database Connection Error
```
Solution:
1. Verify MySQL is running
2. Check credentials in koneksi.php
3. Test: mysql -h localhost -u root -p db_goatrawang
```

### Issue 3: Chatbot Not Working
```
Solution:
1. Verify Python server is running: http://127.0.0.1:5000
2. Check file: goa-chatbot-embed.js → API_URL
3. Check browser console for JS errors (F12)
```

### Issue 4: File Upload Fails
```
Solution:
1. Check directory permissions: chmod 755 /uploads/
2. Check php.ini: 
   - upload_max_filesize = 50M
   - post_max_size = 50M
3. Check disk space
```

---

## 6. TESTING CHECKLIST

### Unit Testing
- [ ] Test login with valid credentials
- [ ] Test login with invalid credentials
- [ ] Test database connection
- [ ] Test file upload validation

### Integration Testing
- [ ] Test full user flow: View Paket → Chat → Submit Saran
- [ ] Test admin flow: Login → Add Package → View
- [ ] Test chatbot responses
- [ ] Test navigation links

### UI/UX Testing
- [ ] Test on desktop (1920x1080, 1366x768)
- [ ] Test on tablet (768px)
- [ ] Test on mobile (375px)
- [ ] Test all buttons and forms

---

## 7. USEFUL COMMANDS

### MySQL
```bash
# Login
mysql -h localhost -u root -p

# Select database
USE db_goatrawang;

# Show tables
SHOW TABLES;

# Show table structure
DESCRIBE tb_paketwisata;

# Export database
mysqldump -u root db_goatrawang > backup.sql

# Import database
mysql -u root db_goatrawang < backup.sql
```

### PHP Development Server (Alternative to Laragon)
```bash
cd d:\laragon\www\goaterawang
php -S localhost:8000

# Access at http://localhost:8000
```

### Python
```bash
# Activate venv
cd CHAT_BOT/chatbot_api
venv\Scripts\activate

# Run server
python app.py

# Deactivate venv
deactivate
```

### Git
```bash
# Clone repository
git clone [url]

# Push changes
git add .
git commit -m "message"
git push origin main

# Pull changes
git pull origin main
```

---

## 8. RESOURCES & REFERENCES

### Official Docs
- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Reference](https://dev.mysql.com/doc/)
- [FastAPI Docs](https://fastapi.tiangolo.com/)
- [Bootstrap Docs](https://getbootstrap.com/docs)

### Libraries Used
- [jQuery](https://jquery.com/)
- [Owl Carousel](https://owlcarousel2.github.io/OwlCarousel2/)
- [Lightbox2](https://lokeshdhakar.com/projects/lightbox2/)
- [Font Awesome](https://fontawesome.com/)
- [Google Maps API](https://developers.google.com/maps)

---

## 9. SECURITY REMINDERS

Before going to production:

- [ ] Remove `display_errors` from production
- [ ] Change all default passwords
- [ ] Implement HTTPS
- [ ] Use prepared statements everywhere
- [ ] Validate all inputs
- [ ] Escape all outputs
- [ ] Add CSRF protection
- [ ] Implement rate limiting
- [ ] Setup backup routine
- [ ] Monitor error logs
- [ ] Keep software updated

---

## 10. CONTACT & SUPPORT

**Project Owner**: Goa Terawang EcoPark  
**Maintenance**: [Team Name]  
**Email**: goaterawangecopark@gmail.com  
**Support**: [Support Channel]

---

**Last Updated**: May 2, 2026  
**Version**: 1.0  

Happy Coding! 🚀
