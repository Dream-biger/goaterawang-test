# 🌿 Goa Terawang Chatbot Widget

Self-contained chatbot widget untuk embed di website manapun. Hanya butuh satu baris kode!

## 📦 File-File yang Disediakan

```
assets/
├── goa-chatbot-embed.js       ⭐ File utama (self-contained)
├── app.js                      (untuk fullscreen version)
├── chatbot-styles.css          (styling)
├── chatbot-widget.js           (widget version)
└── style.css                   (styling umum)

index.php                        (fullscreen chatbot)
ct.html                          (landing page dengan widget)
embed-example.html              (contoh implementasi)
EMBED_INSTRUCTIONS.md           (panduan lengkap)
README.md                        (file ini)
```

---

## 🚀 Quick Start (3 Langkah)

### 1️⃣ Copy File
```bash
# Copy file goa-chatbot-embed.js ke server Anda
cp assets/goa-chatbot-embed.js /path/to/your/server/
```

### 2️⃣ Add to HTML
```html
<script src="https://yourserver.com/goa-chatbot-embed.js"></script>
```

### 3️⃣ Done! ✅
Widget akan muncul otomatis di pojok kanan bawah halaman Anda.

---

## 💡 Contoh Implementasi

**Minimal:**
```html
<!DOCTYPE html>
<html>
<body>
    <h1>Welcome to my website</h1>
    <script src="goa-chatbot-embed.js"></script>
</body>
</html>
```

**Lengkap:** Lihat file `embed-example.html`

---

## 🎯 Fitur

- ✅ **Self-Contained** - 1 file JS, CSS sudah termasuk
- ✅ **Floating Widget** - Muncul di pojok kanan bawah
- ✅ **Typing Animation** - Animasi mengetik natural
- ✅ **AI-Powered** - Menggunakan Groq LLM
- ✅ **Package Options** - 9 paket wisata dengan detail
- ✅ **WhatsApp Integration** - Tombol booking langsung
- ✅ **Bilingual** - Indonesia & Jawa
- ✅ **Responsive** - Mobile, tablet, desktop
- ✅ **XSS Prevention** - Aman dari injection

---

## ⚙️ Konfigurasi

Buka `goa-chatbot-embed.js` dan ubah CONFIG:

```javascript
const CONFIG = {
    API_URL: 'http://127.0.0.1:5000/chat',  // Ubah sesuai API Anda
    TIMEOUT: 30000
};
```

---

## 📱 Kompatibilitas

| Browser | Support |
|---------|---------|
| Chrome  | ✅ 60+  |
| Firefox | ✅ 55+  |
| Safari  | ✅ 11+  |
| Edge    | ✅ 79+  |
| Mobile  | ✅ All  |

---

## 🔒 Security

- Input escaping untuk XSS prevention
- Safe DOM manipulation
- CORS headers respected
- No external dependencies (vanilla JS)

---

## 📚 Documentation

- **Setup Guide:** `EMBED_INSTRUCTIONS.md`
- **Example:** `embed-example.html`
- **Full App:** `index.php`
- **Landing:** `ct.html`

---

## 🐛 Troubleshooting

### Widget tidak muncul?
1. Cek console (F12) untuk error
2. Pastikan file berhasil di-load
3. Cek API URL di CONFIG

### Chat tidak bisa dikirim?
1. Pastikan backend FastAPI berjalan
2. Verify API URL di CONFIG
3. Check browser console untuk error details

### Widget besar di mobile?
- Sudah responsive, tapi verify viewport meta tag:
```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

---

## 📞 Support

Untuk informasi lebih lanjut tentang Goa Terawang:
- 📍 Lokasi: Blora, Jawa Tengah
- 💬 WhatsApp: 0812-3751-9481
- 🌐 Website: [Goa Terawang]

---

## 📄 License

Free to use for personal and commercial projects.

---

**Version:** 1.0  
**Last Updated:** April 2026  
**Status:** ✅ Production Ready
