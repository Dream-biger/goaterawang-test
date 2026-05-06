# Goa Terawang Chatbot - Versi Terbaru

## 📋 Fitur Utama
✅ 2 Versi tampilan chatbot  
✅ Bubble chat di pojok kanan bawah (widget)  
✅ Paragraf respon yang rapi dan terformat  
✅ Opsi wahana dalam bentuk button interaktif  
✅ Paket wisata dengan tombol pesan langsung ke WhatsApp  
✅ Dukungan Bahasa Indonesia dan Bahasa Jawa  

---

## 🚀 Cara Menggunakan

### Versi 1: INDEX.PHP (Tampilan Penuh)
**File:** `index.php`

Akses langsung di browser:
```
http://localhost/CHAT_BOT/index.php
```

**Fitur:**
- Tampilan full screen chatbot
- Tombol quick access di atas
- Respon dengan opsi yang rapi
- Ideal untuk halaman chatbot dedicated

---

### Versi 2: WIDGET (Bisa Diembed di Website Mana Saja)
**File:** `assets/chatbot-widget.js`

**Cara Menggunakan di Website Lain:**

1. Tambahkan 1 baris code di file HTML Anda (sebelum closing `</body>`):

```html
<script src="http://localhost/CHAT_BOT/assets/chatbot-widget.js"></script>
```

**Atau jika URL berbeda, ubah URL sesuai lokasi server:**
```html
<script src="https://domain.com/chatbot/assets/chatbot-widget.js"></script>
```

2. Bubble chat akan otomatis muncul di pojok kanan bawah

**Catatan:** Pastikan API server (`http://127.0.0.1:5000`) accessible dari website yang menggunakan widget

---

## 📁 Struktur File

```
CHAT_BOT/
├── index.php                    # Versi tampilan penuh
├── assets/
│   ├── app.js                   # JavaScript untuk index.php (sudah diupdate)
│   ├── chatbot-widget.js        # JavaScript untuk widget (baru)
│   ├── chatbot-styles.css       # CSS untuk tampilan (baru/diupdate)
│   └── style.css                # CSS lama (bisa dihapus)
├── chatbot_api/
│   ├── app.py                   # Backend API (sudah diupdate)
│   ├── knowledge_base.json      # Data knowledge base
│   └── requirements.txt
```

---

## 🔧 Fitur Baru

### 1. Paragraf Respon Rapi
Semua pesan dari chatbot sudah di-format dengan spacing yang baik.

### 2. Opsi Wahana (Interactive Buttons)
Ketika user bertanya tentang wahana, chatbot akan menampilkan:
- Nama wahana
- Deskripsi singkat
- Harga
- Button interaktif untuk memilih

**Contoh:**
```
User: "Wahana apa saja yang ada?"
Bot: [Tampilkan 5 wahana dengan button pilihan]
      └─ Rainbow Slide (Rp 10.000/orang)
      └─ Kolam Keceh (Rp 5.000/orang)
      └─ Kereta Donkey (Rp 10.000/orang)
      └─ ATV (Rp 25.000/ATV)
      └─ Jeep (Kontak untuk info)
```

### 3. Opsi Paket Wisata (Dengan Tombol Pesan)
Ketika user bertanya tentang paket, chatbot menampilkan:
- Nama paket
- Deskripsi
- Harga
- Tombol "Pesan via WhatsApp" (langsung konek ke WA)

**Contoh:**
```
User: "Paket wisata apa saja?"
Bot: [Tampilkan 3 paket dengan button pesan]
      └─ Outbound Sekolah (Rp 35.000/orang) [Pesan WA]
      └─ Family Gathering (Rp 50.000/orang) [Pesan WA]
      └─ Camping Ceria (Rp 75.000/orang) [Pesan WA]
```

---

## 🎨 Tampilan Widget

```
┌─────────────────────────────┐
│  🌿 Goa Terawang           │×│
│  Online 24/7                 │
├─────────────────────────────┤
│ Bot: Halo, ada yang bisa ... │
│                               │
│ User: Berapa harga tiket?    │
│                               │
│ Bot: Harga tiket:            │
│      └─ [Dewasa] Rp 10.000   │
│      └─ [Anak] GRATIS        │
├─────────────────────────────┤
│ [Input box] [Kirim]          │
└─────────────────────────────┘
           💬  ← Bubble button
```

---

## 🔌 Konfigurasi API

**Backend:** `chatbot_api/app.py` berjalan di:
```
http://127.0.0.1:5000
```

Untuk mengubah URL API, edit di:
- **Untuk index.php:** `assets/app.js` (baris fetch)
- **Untuk widget:** `assets/chatbot-widget.js` (baris fetch)

---

## 📱 Responsif
- ✅ Tampilan baik di desktop (420px width)
- ✅ Tampilan baik di mobile (100vw - 20px)
- ✅ Widget otomatis adjust ukuran

---

## ⚙️ Troubleshooting

**Q: Chatbot tidak merespons?**
A: Pastikan backend API (`app.py`) sedang running

**Q: Widget tidak muncul di website lain?**
A: Kemungkinan CORS issue - pastikan API allow CORS dari domain Anda

**Q: Tombol "Pesan WA" tidak bekerja?**
A: Periksa nomor WhatsApp di `app.py` (fungsi `format_paket_options()`)

---

## 📞 Nomor WhatsApp
Update nomor WA di `chatbot_api/app.py`:
- Paket 1 & 2: `+6281234567890`
- Paket 3: `+6281237519481`

---

Selamat! Chatbot Anda sudah ready untuk digunakan! 🎉
