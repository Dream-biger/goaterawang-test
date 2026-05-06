# 📌 PANDUAN EMBED CHATBOT GOA TERAWANG

## 📋 Ringkas
File **goa-chatbot-embed.js** adalah widget chatbot yang bisa langsung di-embed di website manapun tanpa perlu setup kompleks. Widget akan otomatis muncul di pojok kanan bawah halaman.

---

## 🚀 CARA MENGGUNAKAN (3 LANGKAH MUDAH)

### **Langkah 1: Copy File ke Server Anda**
```
Upload file goa-chatbot-embed.js ke server web Anda
Contoh: https://yourserver.com/js/goa-chatbot-embed.js
```

### **Langkah 2: Tambahkan Script di Website Anda**
Di halaman HTML Anda, tambahkan **satu baris** sebelum closing `</body>` tag:

```html
<script src="https://yourserver.com/js/goa-chatbot-embed.js"></script>
```

### **Langkah 3: Selesai!** ✅
Widget akan otomatis muncul di pojok kanan bawah halaman Anda. Pengunjung bisa klik bubble chat untuk membuka chatbot.

---

## 📝 CONTOH IMPLEMENTASI

### Minimal HTML
```html
<!DOCTYPE html>
<html>
<head>
    <title>Website Saya</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <p>Konten website Anda di sini...</p>
    
    <!-- Tambahkan script chatbot -->
    <script src="path/to/goa-chatbot-embed.js"></script>
</body>
</html>
```

### HTML Lengkap dengan Styling
```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Dengan Chatbot</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌿 Goa Terawang</h1>
        <p>Destinasi wisata terbaik di Blora, Jawa Tengah...</p>
    </div>
    
    <!-- Chatbot Widget -->
    <script src="path/to/goa-chatbot-embed.js"></script>
</body>
</html>
```

---

## ⚙️ KONFIGURASI

Jika ingin mengubah API endpoint, buka file `goa-chatbot-embed.js` dan cari baris ini:

```javascript
const CONFIG = {
    API_URL: 'http://127.0.0.1:5000/chat',
    TIMEOUT: 30000
};
```

Ubah URL sesuai server Anda:
```javascript
const CONFIG = {
    API_URL: 'https://api.yourserver.com/chat',  // Ganti dengan API Anda
    TIMEOUT: 30000
};
```

---

## 🎯 FITUR

✅ **Widget Floating** - Muncul otomatis di pojok kanan bawah
✅ **Typing Animation** - Animasi mengetik saat bot memproses
✅ **Card Options** - Tampilkan paket/wahana sebagai kartu klik
✅ **Modal Detail** - Popup untuk lihat detail paket lengkap
✅ **WhatsApp Integration** - Tombol pesan langsung ke WhatsApp
✅ **Responsive** - Berfungsi di mobile dan desktop
✅ **Bilingual** - Mendukung Indonesia dan Jawa
✅ **Self-Contained** - Hanya 1 file JS, CSS sudah termasuk

---

## 🔒 KEAMANAN

File ini sudah menggunakan **XSS Prevention** dengan function `escapeHtml()` untuk mencegah injection.

---

## 📱 KOMPATIBILITAS BROWSER

- ✅ Chrome 60+
- ✅ Firefox 55+
- ✅ Safari 11+
- ✅ Edge 79+
- ✅ Mobile Browsers (iOS Safari, Chrome Mobile)

---

## 🐛 TROUBLESHOOTING

### Chatbot tidak muncul?
1. Cek console browser (F12) untuk error
2. Pastikan file goa-chatbot-embed.js berhasil di-load
3. Periksa API endpoint di CONFIG

### Widget besar di mobile?
- File sudah responsive, tapi jika ada masalah, cek viewport meta tag:
```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

### Server error saat chat?
- Pastikan server backend (FastAPI) sedang berjalan
- Check CORS settings di backend
- Verify API URL di CONFIG

---

## 📞 SUPPORT

Jika ada pertanyaan, hubungi tim Goa Terawang.

---

**Versi:** 1.0
**Last Updated:** April 2026
