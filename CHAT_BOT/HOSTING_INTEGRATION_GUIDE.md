# 📚 PANDUAN INTEGRASI CHATBOT KE WEBSITE PHP MYSQL

## 🎯 Overview

Panduan lengkap untuk menambahkan Goa Terawang Chatbot ke website PHP MySQL yang sudah hosting.

---

## 📋 PERSYARATAN

### Server Requirements:
- ✅ Web hosting dengan support PHP (5.6+)
- ✅ Server terpisah untuk backend FastAPI
- ✅ akses CORS aktif
- ✅ JavaScript enabled di browser

### File yang Diperlukan:
```
assets/
├── goa-chatbot-embed.js       (File utama widget)
├── chatbot-styles.css         (styling)
```

---

## 🚀 LANGKAH-LANGKAH INTEGRASI

### **LANGKAH 1: Upload File Chatbot ke Server Web Anda**

1. Download file berikut dari server Laragon:
   - `goa-chatbot-embed.js`
   - `chatbot-styles.css` (opsional - kalau mau customize styling)

2. Upload ke hosting Anda:
   ```
   /public_html/
   ├── index.php
   ├── assets/
   │   └── goa-chatbot-embed.js
   └── ... file website lainnya
   ```

**Struktur folder yang disarankan:**
```
your-hosting/
├── public_html/
│   ├── index.php
│   ├── about.php
│   ├── contact.php
│   ├── assets/
│   │   ├── goa-chatbot-embed.js    ← Letakkan di sini
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   ├── database/
│   └── ... file lainnya
```

---

### **LANGKAH 2: Konfigurasi API Endpoint**

#### **Opsi A: Menggunakan Server Lokal (Development)**

Jika server FastAPI berjalan di localhost:
```javascript
// File: goa-chatbot-embed.js (baris ke-40 lebih)
const CONFIG = {
    API_URL: 'http://127.0.0.1:5000/chat',  // Server lokal
    TIMEOUT: 30000
};
```

⚠️ **Catatan**: Ini hanya berfungsi untuk testing local. Tidak bisa untuk production.

---

#### **Opsi B: Menggunakan VPS/Server Terpisah (Production) ⭐ RECOMMENDED**

Deploy backend FastAPI ke server terpisah:

**Step 1: Deploy Backend ke VPS**
```bash
# SSH ke server Anda
ssh user@your-vps-ip

# Clone project FastAPI
git clone <your-repo>
cd chatbot_api

# Install dependencies
pip install -r requirements.txt

# Run dengan Gunicorn + Nginx (production)
gunicorn -w 4 -b 0.0.0.0:5000 app:app

# Atau gunakan systemd service untuk auto-start
```

**Step 2: Configure API URL di Widget**

Buka `goa-chatbot-embed.js` dan ubah:
```javascript
const CONFIG = {
    API_URL: 'https://api.yourdomain.com/chat',  // VPS Anda
    TIMEOUT: 30000
};
```

**Step 3: Enable CORS di Backend**

Pastikan di `app.py` CORS sudah diset:
```python
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # Atau specific domain: ["https://yourdomain.com"]
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)
```

---

### **LANGKAH 3: Tambahkan Script ke Website PHP**

#### **Metode 1: Tambah ke Semua Halaman (Recommended)**

Di template utama PHP Anda (sebelum `</body>`):

```php
<!-- footer.php atau template utama -->
<footer>
    <!-- ... footer content -->
</footer>

<!-- Chatbot Widget -->
<script src="<?php echo base_url('assets/goa-chatbot-embed.js'); ?>"></script>
<!-- atau jika tidak pakai base_url -->
<script src="/assets/goa-chatbot-embed.js"></script>

</body>
</html>
```

---

#### **Metode 2: Include Conditional (Untuk Halaman Tertentu)**

Jika ingin chatbot hanya di beberapa halaman:

```php
<?php
// config.php atau template
$show_chatbot = true; // Ubah kondisinya
?>

<!-- Di template halaman -->
<?php if($show_chatbot): ?>
<script src="/assets/goa-chatbot-embed.js"></script>
<?php endif; ?>
```

---

#### **Metode 3: Dynamic via Database**

Jika website menggunakan database untuk settings:

```php
<?php
// Di footer template
$db = new mysqli("localhost", "user", "pass", "database");
$result = $db->query("SELECT chatbot_enabled FROM settings LIMIT 1");
$settings = $result->fetch_assoc();

if($settings['chatbot_enabled'] == 1): ?>
    <script src="/assets/goa-chatbot-embed.js"></script>
<?php endif; ?>
```

---

### **LANGKAH 4: Custom Configuration (Opsional)**

Edit `goa-chatbot-embed.js` untuk customize:

**A. Ubah Welcome Message:**
```javascript
// Cari baris ini di widget:
addMessage('Halo 👋 Selamat datang di Goa Terawang! Ada yang bisa saya bantu?', 'bot');

// Ubah menjadi:
addMessage('Halo 👋 Selamat datang di website kami! Ada yang bisa saya bantu?', 'bot');
```

**B. Ubah Warna Header:**
```css
/* Di dalam style.textContent, cari: */
.goa-chatbot-header {
    background: linear-gradient(135deg, #2d8b57, #1e5a3a); /* Hijau */
}

/* Ubah warna sesuai brand website Anda */
.goa-chatbot-header {
    background: linear-gradient(135deg, #1976d2, #1565c0); /* Biru */
}
```

---

## 💻 CONTOH IMPLEMENTASI WEBSITE PHP MYSQL

### **Contoh 1: Website Statis Sederhana**

```php
<!-- index.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Toko Online Saya</title>
    <style>
        body { font-family: Arial; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat Datang di Toko Kami</h1>
        <p>Produk berkualitas dengan harga terjangkau</p>
        
        <section>
            <h2>Produk Unggulan</h2>
            <p>Koleksi produk terbaru kami...</p>
        </section>
    </div>
    
    <!-- Chatbot Widget -->
    <script src="assets/goa-chatbot-embed.js"></script>
</body>
</html>
```

---

### **Contoh 2: Website dengan Database**

```php
<!-- index.php -->
<?php
// Database connection
$conn = new mysqli("localhost", "root", "password", "my_website");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get page content dari database
$result = $conn->query("SELECT * FROM pages WHERE id = 1");
$page = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $page['title']; ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <h1><?php echo $page['title']; ?></h1>
    </header>
    
    <main>
        <div class="container">
            <?php echo $page['content']; ?>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2026 My Website. All rights reserved.</p>
    </footer>
    
    <!-- Chatbot Widget -->
    <script src="assets/goa-chatbot-embed.js"></script>
</body>
</html>
```

---

### **Contoh 3: Template Engine (Jika Pakai Framework)**

```php
<!-- layouts/app.blade.php (Laravel) atau template lainnya -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>
    @include('partials.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('partials.footer')
    
    <!-- Chatbot Widget -->
    <script src="{{ asset('assets/goa-chatbot-embed.js') }}"></script>
</body>
</html>
```

---

## 🔧 KONFIGURASI LANJUTAN

### **A. Custom Domain untuk API**

Jika ingin use custom domain untuk backend:

```javascript
// goa-chatbot-embed.js
const CONFIG = {
    API_URL: 'https://api.example.com/chat',  // Custom domain
    TIMEOUT: 30000
};
```

Pastikan domain tersebut pointing ke IP server FastAPI Anda.

---

### **B. Enable HTTPS**

Untuk production, pastikan menggunakan HTTPS:

```javascript
// URL harus HTTPS juga
API_URL: 'https://api.example.com/chat'
```

Update certificate dengan Let's Encrypt (free):
```bash
certbot certonly --standalone -d api.example.com
```

---

### **C. Rate Limiting (Opsional)**

Tambahkan di backend `app.py` untuk mencegah abuse:

```python
from fastapi_limiter import FastAPILimiter
from fastapi_limiter.util import get_remote_address

# Di app startup
FastAPILimiter.init(redis)

@app.post("/chat")
@limiter.limit("10/minute")  # Max 10 requests per minute
async def chat(request: Request, data: Chat):
    # ... kode
```

---

## 📱 TESTING DI BERBAGAI DEVICE

### **1. Desktop Browser**
```
https://yourdomain.com
```

### **2. Mobile Browser**
```
https://yourdomain.com (dari mobile)
```

### **3. Local Testing (Sebelum di-host)**
```bash
# Di local machine Anda
http://localhost/your-project/index.php
```

---

## ❌ TROUBLESHOOTING

### **Problem 1: Chatbot tidak muncul**
```
✅ Solution:
- Cek console browser (F12) untuk error
- Pastikan file goa-chatbot-embed.js berhasil di-load
- Check path di script tag sudah benar
```

### **Problem 2: Chat tidak bisa dikirim (Error 404/500)**
```
✅ Solution:
- Cek API_URL di CONFIG
- Pastikan backend FastAPI sedang running
- Verify CORS headers di backend
- Check network tab di browser console
```

### **Problem 3: Charset Issue (Teks jadi ?????)**
```
✅ Solution:
Pastikan file PHP header:
<?php header('Content-Type: text/html; charset=utf-8'); ?>
```

### **Problem 4: Widget Blocked by Content Security Policy (CSP)**
```
✅ Solution:
Tambah header di server:
script-src 'unsafe-inline' https://yourdomain.com
```

---

## 🚀 DEPLOYMENT CHECKLIST

- [ ] Upload `goa-chatbot-embed.js` ke hosting
- [ ] Update `API_URL` di config
- [ ] Add script tag ke website
- [ ] Test di Chrome, Firefox, Safari
- [ ] Test di mobile browser
- [ ] Setup HTTPS/SSL certificate
- [ ] Configure CORS di backend
- [ ] Setup monitoring/logging
- [ ] Document untuk team

---

## 📞 SUPPORT COMMANDS

Jika ada masalah, check:

```bash
# SSH ke server
ssh user@hosting

# Check if Node/Python running
ps aux | grep python
ps aux | grep node

# Check port 5000 (FastAPI)
netstat -tlnp | grep 5000

# View logs
tail -f /var/log/chatbot.log

# Restart service
systemctl restart chatbot-api
```

---

## 🎉 SELESAI!

Chatbot sudah terintegrasi ke website Anda. Pengunjung akan melihat robot AI di pojok kanan bawah halaman! 

Untuk support lebih lanjut, tanyakan kepada developer Anda atau hubungi tim Goa Terawang.

---

**Version:** 2.0  
**Last Updated:** April 30, 2026  
**Status:** Production Ready
