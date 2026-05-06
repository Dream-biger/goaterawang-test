# 📦 Integrasi Data Paket Wisata - Goa Terawang Chatbot

## ✅ Status Update
Data paket wisata dari `paket_data.py` sudah **berhasil diintegrasikan** ke dalam chatbot!

---

## 🎯 Fitur Baru

### 1. **Paket Wisata dengan Detail Lengkap**
Ketika user bertanya tentang paket, chatbot akan menampilkan:
- ✅ Semua paket dari `paket_data.py`
- ✅ Sub-paket dengan harga masing-masing
- ✅ Durasi, minimum peserta, dan tipe qty
- ✅ Daftar fasilitas yang termasuk

### 2. **Format Tampilan Card**
```
┌─────────────────────────────────┐
│ 📚 Paket Study Banding A        │
│ max 4 jam | Min 30 pax          │
│ Rp 150.000                      │
└─────────────────────────────────┘
```

### 3. **Modal Detail Paket**
Ketika user klik salah satu paket:
- Muncul modal dengan detail lengkap
- Menampilkan semua fasilitas yang included
- Tombol "Pesan via WhatsApp" yang langsung konek

---

## 📊 Struktur Data Paket

File `paket_data.py` berisi 4 kategori paket utama:

### **1. 📚 Paket Study Banding** (Untuk Sekolah)
- **A. Halfday** - Rp 150.000/pax (max 4 jam)
- **B. Fullday** - Rp 170.300/pax (max 8 jam)

### **2. 👥 Paket Meeting** (Untuk Rapat)
- **Basic** - Rp 101.400/pax (2 jam)

### **3. 🎓 Paket Pelajar** (Untuk Siswa/Mahasiswa)
- **A. KAPI DAGO Economy** - Rp 60.125/pax (3 jam)
- **B. FUN GAMES Premium** - Rp 143.650/pax (3 jam)
- **C. Mahasiswa Standard** - Rp 89.700/pax (3 jam)

### **4. 🏃 Paket Senam & Olahraga**
- **A. Basic** - Rp 74.100/pax (2 jam)
- **B. Extended** - Rp 95.550/pax (2 jam)
- **C. Full Package** - Rp 124.150/pax (2 jam)

---

## 🔄 Bagaimana Cara Kerjanya?

### **Backend (app.py)**
```python
# Import data paket
from paket_data import PAKET_WISATA_DATA, WHATSAPP_NUMBER

# Function format_paket_options() membaca dari PAKET_WISATA_DATA
# dan mengembalikan format JSON terstruktur dengan detail lengkap
def format_paket_options():
    options = []
    for paket_key, paket_info in PAKET_WISATA_DATA.items():
        for sub_key, sub_paket in paket_info.get("sub_paket", {}).items():
            # Buat option dengan detail
            option = {
                "id": sub_key,
                "name": sub_paket.get("nama_indo", ""),
                "harga": f"Rp {sub_paket['harga']:,}",
                "deskripsi": f"{sub_paket.get('durasi')} | {sub_paket.get('min')}",
                "wa_link": f"https://wa.me/{WHATSAPP_NUMBER}?text=...",
                "detail": {
                    "qty": sub_paket.get("qty"),
                    "durasi": sub_paket.get("durasi"),
                    "min": sub_paket.get("min"),
                    "included": sub_paket.get("included", [])
                }
            }
            options.append(option)
    return options
```

### **Frontend (chatbot-widget.js & app.js)**
```javascript
// Saat user klik button paket
if (opt.detail && opt.detail.included) {
    // Tampilkan modal dengan detail lengkap
    showPackageDetail(opt);
} else {
    // Untuk paket sederhana, langsung buka WA
    window.open(opt.wa_link, '_blank');
}
```

---

## 🎨 Tampilan Card Paket

### **Di Chat (Sebagai Button)**
```
Bot: Paket yang tersedia:

[📚 Paket Study Banding A - Halfday]
max 4 jam | Min 30 pax
Rp 150.000

[📚 Paket Study Banding B - Fullday]
max 8 jam | Min 30 Pax
Rp 170.300

[👥 Paket Meeting - Basic]
2 jam | Min 50 Pax
Rp 101.400

... (dan seterusnya)
```

### **Modal Detail (Saat Diklik)**
```
┌────────────────────────────────┐
│ 📚 Paket Study Banding A       │
│ Halfday                        │
├────────────────────────────────┤
│ Durasi: max 4 jam              │
│ Min: Min 30 pax                │
│ Qty: Per pax                   │
│                                │
│ Rp 150.000                     │
│                                │
│ Fasilitas yang Termasuk:       │
│ ✓ Tiket masuk                  │
│ ✓ Parkir                       │
│ ✓ Tempat                       │
│ ✓ Proyektor, Layar, Flipchart  │
│ ✓ AC                           │
│ ✓ Sound                        │
│ ✓ Pemateri                     │
│ ✓ Flashdisk + materi           │
│ ✓ Pemandu                      │
│ ✓ Teh/Kopi + Snack             │
│ ✓ Airmineral 1x                │
│ ✓ Makan Dan Minum              │
│ ✓ Banner 3x1                   │
│ ✓ Asuransi                     │
│                                │
│ [💬 Pesan via WhatsApp]        │
└────────────────────────────────┘
```

---

## 🚀 Menggunakan Paket Wisata

### **User Flow:**
1. User: "Paket apa saja yang tersedia?"
2. Bot: Menampilkan semua paket dalam bentuk button
3. User: Klik salah satu paket
4. Modal terbuka dengan detail lengkap dan fasilitas
5. User: Klik tombol "Pesan via WhatsApp"
6. WhatsApp terbuka dengan pesan pre-filled

---

## 📝 Mengubah Data Paket

Untuk menambah/mengubah paket wisata, edit file `paket_data.py`:

```python
PAKET_WISATA_DATA = {
    "paket_baru": {
        "nama_indo": "🎫 Paket Baru",
        "nama_jawa": "🎫 Paket Anyar",
        "deskripsi_indo": "Deskripsi paket baru",
        "deskripsi_jawa": "Deskripsi paket anyar",
        "sub_paket": {
            "paket_baru_a": {
                "nama_indo": "Paket Baru A",
                "nama_jawa": "Paket Anyar A",
                "durasi": "2 jam",
                "harga": 100000,  # Dalam Rupiah
                "qty": "Per pax",
                "min": "Min 10 orang",
                "included": [
                    "✓ Fasilitas 1",
                    "✓ Fasilitas 2",
                    "✓ Fasilitas 3"
                ]
            }
        }
    }
}
```

---

## 📱 Update Backend API

Nomor WhatsApp untuk order bisa diubah di `paket_data.py`:
```python
WHATSAPP_NUMBER = "6281237519481"
```

---

## ✨ Keuntungan Integrasi Ini

1. **Real Data** - Data paket langsung dari source `paket_data.py`
2. **Dynamic** - Tidak perlu hardcode data di app.py, cukup edit `paket_data.py`
3. **Scalable** - Mudah menambah paket baru tanpa edit app.py
4. **Detailed** - Menampilkan semua informasi paket termasuk fasilitas
5. **User Friendly** - Modal membuat user bisa lihat detail sebelum pesan

---

## 🎯 Testing

### **Untuk index.php:**
```
1. Buka: http://localhost/CHAT_BOT/index.php
2. Tanyakan: "Paket apa saja?"
3. Klik salah satu paket
4. Modal akan terbuka dengan detail
5. Klik "Pesan via WhatsApp"
```

### **Untuk Widget:**
```
1. Buka: http://localhost/CHAT_BOT/example-embedding.html
2. Klik bubble chat di pojok kanan bawah
3. Tanyakan: "Paket apa saja?"
4. Klik salah satu paket
5. Modal akan terbuka
6. Klik "Pesan via WhatsApp"
```

---

## 🔗 File yang Sudah Update

- ✅ `chatbot_api/app.py` - Import dan format paket data
- ✅ `assets/chatbot-widget.js` - Modal untuk detail paket
- ✅ `assets/app.js` - Modal untuk tampilan penuh
- ✅ `assets/chatbot-styles.css` - CSS untuk modal
- ✅ `chatbot_api/paket_data.py` - Source data paket

---

**Semuanya sudah siap!** Sekarang data paket dari `paket_data.py` sudah terintegrasi penuh dengan tampilan card dan modal yang rapi! 🎉
