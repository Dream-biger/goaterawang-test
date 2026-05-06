# 📋 PERANCANGAN SISTEM - GOA TERAWANG ECOPARK

## 1. OVERVIEW SISTEM

Goa Terawang EcoPark adalah website wisata yang dilengkapi dengan:
- **Frontend**: Website PHP untuk pengunjung umum
- **Admin Panel**: Dashboard untuk mengelola konten
- **Chatbot AI**: Asisten virtual berbasis Python FastAPI
- **Database**: MySQL untuk penyimpanan data

---

## 2. AKTOR & PENGGUNA

### A. **Visitor (Pengunjung)**
- Melihat informasi paket wisata
- Melihat fasilitas tersedia
- Melihat galeri foto
- Membaca review pengunjung
- Berinteraksi dengan chatbot
- Mengirim saran/review

### B. **Admin (Pengelola)**
- Login ke admin panel
- Manage paket wisata (CRUD)
- Manage fasilitas (CRUD)
- Manage galeri (CRUD)
- Lihat saran/review pengunjung
- Kelola akun pengguna

### C. **Chatbot System**
- Memproses pertanyaan pengunjung
- Memberikan informasi paket
- Merekomendasikan wahana
- Menyimpan data interaksi

---

## 3. USE CASE DIAGRAM

```
actor "👤 Visitor" as V
actor "👨‍💼 Admin" as A
actor "🤖 Chatbot" as C

usecase "Lihat Paket Wisata" as UC1
usecase "Lihat Fasilitas" as UC2
usecase "Lihat Galeri Foto" as UC3
usecase "Kirim Saran/Review" as UC4
usecase "Chat dengan Chatbot" as UC5

usecase "Login" as UC6
usecase "Manage Paket" as UC7
usecase "Manage Fasilitas" as UC8
usecase "Manage Galeri" as UC9
usecase "Lihat Saran" as UC10
usecase "Logout" as UC11

usecase "Proses Pertanyaan" as UC12
usecase "Rekomendasi Wahana" as UC13

V --> UC1
V --> UC2
V --> UC3
V --> UC4
V --> UC5

A --> UC6
A --> UC7
A --> UC8
A --> UC9
A --> UC10
A --> UC11

C --> UC12
C --> UC13
C --> UC5
```

---

## 4. SYSTEM ARCHITECTURE

```
┌─────────────────────────────────────────────────────────┐
│                    CLIENT LAYER                          │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Web Browser (Responsive HTML/CSS/JavaScript)   │   │
│  │  - index.php (Home)                             │   │
│  │  - paket.php (Lihat Paket)                      │   │
│  │  - fasilitas.php (Lihat Fasilitas)              │   │
│  │  - galeri.php (Lihat Galeri)                    │   │
│  │  - review.php (Review Pengunjung)               │   │
│  │  - Chatbot Widget (goa-chatbot-embed.js)        │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                          ↓↑ HTTP/AJAX
┌─────────────────────────────────────────────────────────┐
│                 APPLICATION LAYER                        │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Backend Web Server (Apache/Nginx)               │   │
│  │  - PHP Framework (Native PHP)                    │   │
│  │  - Public Pages:                                 │   │
│  │    • index.php, paket.php, fasilitas.php, dll   │   │
│  │  - Admin Pages:                                  │   │
│  │    • admin/dashboard.php, admin/paket.php, dll  │   │
│  │  - Koneksi: koneksi.php (MySQL Connection)      │   │
│  └──────────────────────────────────────────────────┘   │
│                                                           │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Chatbot Backend (Python FastAPI)                │   │
│  │  - chatbot_api/app.py (REST API)                 │   │
│  │  - chatbot_api/paket_data.py (Data Processing)   │   │
│  │  - chatbot_api/knowledge_base.json (KB)          │   │
│  │  - Port: 5000 atau 8000                          │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                          ↓↑ SQL/API
┌─────────────────────────────────────────────────────────┐
│                  DATA LAYER                              │
│  ┌──────────────────────────────────────────────────┐   │
│  │  MySQL Database (localhost:3306)                 │   │
│  │  Database: db_goatrawang                         │   │
│  │  - tb_paketwisata (Paket Wisata)                │   │
│  │  - tb_fasilitas (Fasilitas)                     │   │
│  │  - tb_galeri (Galeri Foto)                      │   │
│  │  - tb_saran (Saran/Review)                      │   │
│  │  - tb_login (User Admin)                        │   │
│  └──────────────────────────────────────────────────┘   │
│                                                           │
│  ┌──────────────────────────────────────────────────┐   │
│  │  File Storage                                    │   │
│  │  - /uploads/ (Foto Paket, Galeri)               │   │
│  │  - /admin/img/ (Logo, Assets)                   │   │
│  │  - /js/ (JavaScript Files)                      │   │
│  │  - /css/ (Stylesheet Files)                     │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
```

---

## 5. DATABASE ENTITY RELATIONSHIP DIAGRAM (ERD)

```
┌──────────────────────┐
│   tb_login           │
├──────────────────────┤
│ PK: id_user (INT)    │
│    username (VARCHAR)│
│    password (VARCHAR)│
└──────────────────────┘

┌──────────────────────────────────┐
│   tb_paketwisata                 │
├──────────────────────────────────┤
│ PK: id_paket (INT)               │
│    nama_paket (VARCHAR)          │
│    fasilitas (VARCHAR) ──────────┼──→ FK: tb_fasilitas.id_fas
│    deskripsi_paket (VARCHAR)     │
│    harga_paket (VARCHAR)         │
│    foto_paket (VARCHAR)          │
└──────────────────────────────────┘

┌──────────────────────────────────┐
│   tb_fasilitas                   │
├──────────────────────────────────┤
│ PK: id_fas (INT)                 │
│    nama_fas (VARCHAR)            │
│    deskripsi (VARCHAR)           │
│    logo_fas (VARCHAR)            │
│    gambar_fas (VARCHAR)          │
└──────────────────────────────────┘

┌──────────────────────────────────┐
│   tb_galeri                      │
├──────────────────────────────────┤
│ PK: id_galeri (INT)              │
│    nama_galeri (VARCHAR)         │
│    deskripsi (VARCHAR)           │
│    gambar_galeri (VARCHAR)       │
└──────────────────────────────────┘

┌──────────────────────────────────┐
│   tb_saran                       │
├──────────────────────────────────┤
│ PK: id_saran (INT)               │
│    nama (VARCHAR)                │
│    pesan (VARCHAR)               │
│    tanggal (DATETIME)            │
│    email (VARCHAR)               │
│    gambar (VARCHAR)              │
└──────────────────────────────────┘
```

---

## 6. MAIN FLOW DIAGRAMS

### 6.1 Visitor Journey - Lihat Paket Wisata

```
Start
  ↓
[Visitor Buka Website]
  ↓
[Klik Menu "Paket Wisata"]
  ↓
[Sistem Load Page paket.php]
  ↓
[Query: SELECT * FROM tb_paketwisata]
  ↓
[Database Return Paket Data]
  ↓
[Render Card Paket dengan Detail]
  ├─ Nama Paket
  ├─ Foto Paket
  ├─ Deskripsi
  ├─ Harga
  └─ Fasilitas
  ↓
[Visitor Lihat Paket]
  ↓
[Visitor Klik Detail Paket]
  ↓
[Load detail_paket.php dengan ID]
  ↓
[Query: SELECT * FROM tb_paketwisata WHERE id_paket = $id]
  ↓
[Tampilkan Detail Lengkap]
  ├─ Deskripsi Panjang
  ├─ Fasilitas List
  └─ Harga Per Pax
  ↓
End
```

### 6.2 Admin Flow - Manage Paket

```
Start
  ↓
[Admin Akses admin/login.php]
  ↓
[Input Username & Password]
  ↓
[Validate dengan tb_login]
  ├─ ✓ Password Match → Set Session
  └─ ✗ Password Invalid → Show Error
  ↓
[Redirect ke admin/dashboard.php]
  ↓
[Admin Pilih Menu "Manage Paket"]
  ↓
[Load admin/paket.php]
  ↓
[Query: SELECT * FROM tb_paketwisata]
  ↓
[Tampilkan Table Paket]
  ├─ Edit Button
  ├─ Hapus Button
  └─ Tambah Button
  ↓
[Admin Action]
  ├─ Klik EDIT
  │  └─ Load admin/paket/edit.php
  │     └─ Form Prefill dengan Data Lama
  │     └─ Submit Update
  │     └─ UPDATE tb_paketwisata
  │
  ├─ Klik HAPUS
  │  └─ Confirm Dialog
  │  └─ DELETE FROM tb_paketwisata
  │
  └─ Klik TAMBAH
     └─ Load admin/paket/tambah.php
     └─ Form Kosong untuk Input Baru
     └─ Submit Tambah
     └─ INSERT INTO tb_paketwisata
  ↓
End
```

### 6.3 Chatbot Interaction Flow

```
Start
  ↓
[User Klik Chatbot Widget]
  ├─ Trigger: goa-chatbot-embed.js
  └─ Load: Chatbot Window
  ↓
[Chatbot Widget Muncul]
  ├─ Header dengan Greeting
  ├─ Chat Messages Area
  └─ Input Text Box
  ↓
[User Ketik Pertanyaan]
  ↓
[User Klik Send]
  ↓
[JavaScript Collect Message]
  ↓
[AJAX POST ke Chatbot API]
  ├─ Endpoint: http://127.0.0.1:5000/chat
  ├─ Payload: { "message": "user input" }
  └─ Method: POST
  ↓
[Chatbot API (Python FastAPI)]
  ├─ Receive Request
  ├─ Process with paket_data.py
  ├─ Check knowledge_base.json
  ├─ Generate Response
  └─ Return JSON
  ↓
[JavaScript Receive Response]
  ↓
[Display Bot Message dalam Widget]
  ├─ Format Message
  ├─ Add Timestamp
  └─ Scroll to Bottom
  ↓
[User Lihat Response]
  ↓
End
```

---

## 7. SEQUENCE DIAGRAM - LIHAT PAKET

```
Visitor          Browser        Web Server      MySQL DB
  |                |                |               |
  |---Klik Paket--→|                |               |
  |                |--GET paket.php→|               |
  |                |                |--SELECT *--→  |
  |                |                |  FROM paket   |
  |                |          ←--Result Data-----   |
  |                |  Loop & Render HTML            |
  |       ←--HTML--|                |               |
  |           (Card Paket)          |               |
  |                |                |               |
  |---Lihat Data---→|                |               |
  |
```

---

## 8. SEQUENCE DIAGRAM - ADMIN LOGIN

```
Admin           Browser        Web Server      MySQL DB
  |                |                |               |
  |--Input User----→|                |               |
  |--Input Pass-----→|                |               |
  |                |--POST login.php→|               |
  |                |                |--SELECT *--→  |
  |                |                |  WHERE user   |
  |                |          ←--User Data------    |
  |                |  Verify Password               |
  |                |  ✓ Match → Set Session        |
  |       ←--Redirect to dashboard--|               |
  |                |                |               |
```

---

## 9. ACTIVITY DIAGRAM - SUBMIT SARAN

```
                       [Start]
                          ↓
            [Visitor Akses Halaman Contact]
                          ↓
            [Isi Form Saran & Foto]
                    ↙         ↘
            [Form Valid?]      
             ✓ /    \ ✗
            ↓        ↓
        [Submit]  [Show Error]
           ↓          ↓
        [Validate     ┌──────┐
         Server-side] │Form  │
           ↓          │Ulang │
        [Save to      └──────┘
         tb_saran]
           ↓
        [Upload Foto
         ke /uploads/]
           ↓
        [Send Email
         Notif ke Admin]
           ↓
        [Show Success
         Message]
           ↓
        [Redirect ke
         Review Page]
           ↓
         [End]
```

---

## 10. TECHNOLOGY STACK

| Layer | Technology | Purpose |
|-------|-----------|---------|
| **Frontend** | HTML5, CSS3, Bootstrap5 | UI/UX |
| | JavaScript (jQuery) | Interactivity |
| | Owl Carousel | Image Gallery |
| | Lightbox2 | Image Viewer |
| **Backend** | PHP 8.1 | Web Server |
| | Apache/Nginx | Web Server |
| | Laragon | Local Development |
| **AI/Chatbot** | Python 3.x | Language |
| | FastAPI | REST API Framework |
| | Uvicorn | ASGI Server |
| **Database** | MySQL 8.0 | Database |
| | phpMyAdmin | DB Management |
| **Frontend JS** | Font Awesome 6.4.2 | Icons |
| | Google Maps API | Location Map |

---

## 11. KEY FEATURES SUMMARY

| Feature | Status | Module |
|---------|--------|--------|
| View Paket Wisata | ✅ | paket.php, paket_wisata/ |
| View Fasilitas | ✅ | fasilitas.php, admin/fasilitas/ |
| View Galeri | ✅ | galeri.php, admin/galeri/ |
| Submit Saran/Review | ✅ | contact section, saran/ |
| Chatbot Widget | ✅ | CHAT_BOT/assets/ |
| Admin Panel | ✅ | admin/ |
| Manage Content | ✅ | admin/paket/, admin/fasilitas/, dll |
| User Authentication | ✅ | admin/cek_login.php, admin/login.php |

---

## 12. DEPLOYMENT NOTES

### Local Development
```
Server: Laragon (Apache/Nginx)
Database: MySQL via Laragon
URL: http://localhost/goaterawang/
```

### Folder Structure
```
goaterawang/
├── index.php (Home Page)
├── paket.php (Paket Display)
├── fasilitas.php (Facilities)
├── galeri.php (Gallery)
├── review.php (Reviews)
├── koneksi.php (DB Connection)
├── security.php (Security Functions)
│
├── admin/
│   ├── login.php (Login Page)
│   ├── dashboard.php (Dashboard)
│   ├── paket.php (Manage Paket)
│   ├── fasilitas.php (Manage Fasilitas)
│   ├── galeri.php (Manage Galeri)
│   ├── saran.php (View Saran)
│   └── [CRUD folders]/
│
├── CHAT_BOT/
│   ├── assets/goa-chatbot-embed.js (Widget)
│   └── chatbot_api/ (Python Backend)
│
├── css/ (Stylesheets)
├── js/ (JavaScript)
├── images/ (Assets)
└── uploads/ (User Uploaded Files)
```

---

## 13. FUTURE ENHANCEMENTS

- [ ] Online Booking System
- [ ] Payment Gateway Integration
- [ ] Email Notification System
- [ ] Analytics Dashboard
- [ ] Multi-language Support
- [ ] Mobile App
- [ ] Real-time Chat Support
- [ ] Recommendation Engine (AI)

---

**Document Version**: 1.0  
**Last Updated**: May 2, 2026  
**Author**: System Documentation
