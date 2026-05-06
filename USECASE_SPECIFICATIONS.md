# 📊 USECASE SPECIFICATIONS - GOA TERAWANG ECOPARK

## 1. USECASE UC1: Lihat Paket Wisata

**Actor**: Visitor (Pengunjung Umum)  
**Precondition**: User sudah berada di website  
**Postcondition**: User melihat daftar paket wisata

### Main Flow:
1. User membuka website atau klik menu "Paket Wisata"
2. Sistem load halaman `paket.php`
3. Backend execute: `SELECT * FROM tb_paketwisata`
4. Database return data paket
5. Sistem render card untuk setiap paket dengan:
   - Foto paket (thumbnail)
   - Nama paket
   - Deskripsi singkat
   - Harga per pax
   - Button "Detail"
6. User lihat daftar paket dalam grid/card format
7. User bisa scroll untuk lihat paket lainnya

### Alternative Flow (Detail):
- User klik tombol "Detail/Info"
- Sistem redirect ke `paket_wisata/detail_paket.php?id=[id_paket]`
- Backend query: `SELECT * FROM tb_paketwisata WHERE id_paket = ?`
- Tampilkan detail lengkap:
  - Deskripsi panjang
  - Fasilitas dalam format list
  - Harga per pax
  - Rekomendasi booking

### Error Handling:
- Jika database error → Tampilkan pesan "Data tidak tersedia"
- Jika foto tidak ditemukan → Tampilkan placeholder image

---

## 2. USECASE UC2: Lihat Fasilitas

**Actor**: Visitor  
**Precondition**: User sudah berada di website  
**Postcondition**: User melihat daftar fasilitas

### Main Flow:
1. User klik menu "Fasilitas" atau scroll ke section fasilitas
2. Sistem load halaman `fasilitas.php`
3. Backend execute: `SELECT * FROM tb_fasilitas`
4. Database return data fasilitas
5. Sistem render card untuk setiap fasilitas dengan:
   - Logo fasilitas
   - Nama fasilitas
   - Deskripsi
6. User lihat grid fasilitas

### Gallery View (Sub-flow):
- Ada section terpisah dengan gambar fasilitas
- User bisa klik gambar untuk lihat detail lebih besar
- Implementasi: Lightbox2 library

---

## 3. USECASE UC3: Lihat Galeri Foto

**Actor**: Visitor  
**Precondition**: User sudah berada di website  
**Postcondition**: User melihat foto-foto galeri

### Main Flow:
1. User klik menu "Galeri"
2. Sistem load halaman `galeri.php`
3. Backend execute: `SELECT * FROM tb_galeri`
4. Database return data galeri
5. Sistem render grid foto dengan:
   - Thumbnail gambar
   - Judul foto
   - Deskripsi singkat
6. User hover/touch → Overlay muncul dengan info
7. User klik foto → Lightbox membuka gambar full-size

### Features:
- Responsive grid (3 columns desktop, 2 columns tablet, 1 column mobile)
- Smooth animation
- Touch-friendly overlay untuk mobile

---

## 4. USECASE UC4: Kirim Saran/Review

**Actor**: Visitor  
**Precondition**: User sudah di halaman contact/review  
**Postcondition**: Saran tersimpan di database & admin menerima notifikasi

### Main Flow:
1. User scroll ke section contact/saran
2. User lihat form dengan field:
   - Nama (required)
   - Email (required, validasi format)
   - Pesan (required, max 500 char)
   - Upload Gambar (optional, multiple)
3. User isi form
4. User klik button "Kirim"
5. Frontend validation:
   - Cek field required
   - Validasi email format
   - Validasi ukuran file gambar
6. Jika valid, submit via AJAX POST atau form submission
7. Backend receive dan validate lagi
8. Upload gambar ke folder `/uploads/` atau `/saran/uploads/`
9. Insert data ke `tb_saran`:
   ```sql
   INSERT INTO tb_saran (nama, pesan, tanggal, email, gambar)
   VALUES (?, ?, NOW(), ?, ?)
   ```
10. Generate nama file gambar (UUID atau timestamp)
11. Simpan path gambar terpisah dengan koma
12. Send email notifikasi ke admin
13. Show success message "Terima kasih telah mengirim saran!"
14. Redirect atau reset form

### Validation Rules:
| Field | Rule |
|-------|------|
| Nama | Min 3 char, Max 255 char, No special chars |
| Email | Valid email format, Max 255 char |
| Pesan | Min 10 char, Max 500 char |
| Gambar | JPG/PNG, Max 5MB per file, Max 5 files |

---

## 5. USECASE UC5: Chat dengan Chatbot

**Actor**: Visitor  
**Precondition**: User sudah membuka website  
**Postcondition**: User dapat bertanya dan mendapat jawaban

### Main Flow:
1. User lihat chatbot widget di pojok kanan bawah
2. User klik bubble chatbot atau header
3. Chatbot window membuka
4. Chatbot menampilkan greeting: "Halo! Tanyakan kepada saya tentang paket wisata Goa Terawang"
5. User ketik pertanyaan di text input
6. User tekan Enter atau klik Send button
7. Frontend (JavaScript) collect message
8. Frontend AJAX POST ke endpoint:
   ```
   POST http://127.0.0.1:5000/chat
   {
     "message": "Berapa harga paket meeting?",
     "session_id": "visitor_123"
   }
   ```
9. Chatbot Backend (Python FastAPI):
   - Receive request
   - Process message dengan NLP
   - Query knowledge_base.json
   - Access tb_paketwisata via paket_data.py
   - Generate response
   - Return JSON:
     ```json
     {
       "response": "Paket meeting kami mulai dari Rp. 107.250 per pax dengan kapasitas hingga 500 orang...",
       "suggestions": ["Lihat detail", "Hubungi kami"]
     }
     ```
10. Frontend display bot response
11. User bisa terus chat atau tutup widget

### Supported Queries:
- Harga paket → Query `tb_paketwisata` dan return harga
- Info fasilitas → Query `tb_fasilitas`
- Booking → Suggest contact admin
- Review → Query `tb_saran` dan return review sampel
- Lokasi → Return alamat + link Google Maps

### Error Handling:
- Jika API timeout (30 detik) → Show "Chatbot sedang offline"
- Jika server error → Show "Terjadi error, coba lagi nanti"
- Jika tidak bisa dipahami → Show "Maaf saya tidak mengerti, hubungi admin"

---

## 6. USECASE UC6: Admin Login

**Actor**: Admin  
**Precondition**: Admin sudah memiliki akun (stored di tb_login)  
**Postcondition**: Admin berhasil login & akses dashboard

### Main Flow:
1. Admin buka URL `/admin/login.php`
2. Lihat form login dengan:
   - Username input
   - Password input (type="password")
   - Login button
3. Admin isi username dan password
4. Admin klik "Login"
5. Frontend kirim POST request:
   ```
   POST admin/cek_login.php
   {
     username: "Admin123",
     password: "admin1234"
   }
   ```
6. Backend query: `SELECT * FROM tb_login WHERE username = ?`
7. Backend verify password:
   - Hash comparison atau plain text (currently plain)
   - Recommended: Use password_hash() dan password_verify()
8. Jika valid:
   - Set session: `$_SESSION['id_user']` dan `$_SESSION['username']`
   - Redirect ke `admin/dashboard.php`
9. Jika invalid:
   - Show error: "Username atau password salah"
   - Refresh form kosong

### Security Considerations:
- [ ] TODO: Use prepared statements (mysqli_prepare)
- [ ] TODO: Hash password dengan password_hash()
- [ ] TODO: Implement CSRF protection
- [ ] TODO: Add rate limiting untuk prevent brute force
- [ ] TODO: Add session timeout
- [ ] TODO: Log login attempts

---

## 7. USECASE UC7: Manage Paket (CRUD)

**Actor**: Admin  
**Precondition**: Admin sudah login  
**Postcondition**: Data paket ter-manage (Create/Read/Update/Delete)

### 7.1 READ - Lihat Daftar Paket
1. Admin klik menu "Paket Wisata"
2. Load halaman `admin/paket.php`
3. Query: `SELECT * FROM tb_paketwisata`
4. Display table dengan kolom:
   - ID Paket
   - Nama Paket
   - Harga
   - Actions (Edit, Hapus)

### 7.2 CREATE - Tambah Paket Baru
1. Admin klik button "+ Tambah Paket"
2. Load form di `admin/paket/tambah.php`
3. Form dengan field:
   - Nama Paket (required)
   - Deskripsi Paket (required)
   - Fasilitas (required, bisa pilih multiple dari tb_fasilitas atau text)
   - Harga Paket (required, number format)
   - Foto Paket (required, upload file)
4. Admin isi semua field
5. Admin upload foto
6. Admin klik "Simpan"
7. Validate:
   - Cek all required fields
   - Cek format file gambar
   - Cek ukuran gambar
8. Backend process:
   - Upload file ke `/admin/uploads/` atau `/uploads/`
   - Generate nama file unik (UUID atau timestamp)
   - INSERT query:
     ```sql
     INSERT INTO tb_paketwisata 
     (nama_paket, deskripsi_paket, fasilitas, harga_paket, foto_paket)
     VALUES (?, ?, ?, ?, ?)
     ```
   - Get inserted ID
9. Show success message
10. Redirect ke paket list

### 7.3 UPDATE - Edit Paket
1. Admin klik button "Edit" pada paket
2. Load form di `admin/paket/edit.php?id=123`
3. Query: `SELECT * FROM tb_paketwisata WHERE id_paket = ?`
4. Prefill form dengan data lama
5. Admin edit field yang perlu
6. Admin bisa upload foto baru atau keep lama
7. Admin klik "Update"
8. Validate seperti CREATE
9. Backend process:
   - Jika upload foto baru → delete file lama, upload file baru
   - UPDATE query:
     ```sql
     UPDATE tb_paketwisata 
     SET nama_paket=?, deskripsi_paket=?, fasilitas=?, harga_paket=?, foto_paket=?
     WHERE id_paket=?
     ```
10. Show success message
11. Redirect ke paket list

### 7.4 DELETE - Hapus Paket
1. Admin klik button "Hapus" pada paket
2. Show confirmation dialog: "Yakin hapus paket ini?"
3. Jika confirm:
   - Query foto path: `SELECT foto_paket FROM tb_paketwisata WHERE id_paket = ?`
   - Delete file foto dari disk
   - DELETE query:
     ```sql
     DELETE FROM tb_paketwisata WHERE id_paket = ?
     ```
   - Show success message
4. Redirect ke paket list

---

## 8. USECASE UC8: Manage Fasilitas (Similar to UC7)

Same flow sebagai UC7 tapi untuk `tb_fasilitas`:
- READ: `admin/fasilitas.php`
- CREATE: `admin/fasilitas/tambah.php` + `tambah_aksi.php`
- UPDATE: `admin/fasilitas/edit.php` + `update.php`
- DELETE: `admin/fasilitas/hapus.php`

Field yang dikelola:
- nama_fas
- deskripsi
- logo_fas (SVG atau gambar)
- gambar_fas (main image)

---

## 9. USECASE UC9: Manage Galeri (Similar to UC8)

Same flow untuk `tb_galeri`:
- READ: `admin/galeri.php`
- CREATE: `admin/galeri/tambah.php`
- UPDATE: `admin/galeri/edit.php`
- DELETE: `admin/galeri/hapus.php`

Field:
- nama_galeri
- deskripsi
- gambar_galeri

---

## 10. USECASE UC10: Lihat Saran Pengunjung

**Actor**: Admin  
**Precondition**: Admin sudah login  
**Postcondition**: Admin melihat semua saran dari pengunjung

### Main Flow:
1. Admin klik menu "Saran Pengunjung" atau "Review"
2. Load halaman `admin/saran.php`
3. Query: `SELECT * FROM tb_saran ORDER BY tanggal DESC`
4. Display table dengan kolom:
   - No
   - Nama Pengunjung
   - Email
   - Pesan (preview)
   - Tanggal
   - Foto Count
   - Actions (View detail, Edit, Delete)
5. Admin bisa:
   - Sort by date
   - Search by nama/email
   - Filter by date range (optional)
   - Klik "View" untuk lihat detail + foto
   - Klik "Delete" untuk hapus saran

---

## 11. USECASE UC11: Admin Logout

**Actor**: Admin  
**Precondition**: Admin sudah login  
**Postcondition**: Session terminated, redirect ke login

### Main Flow:
1. Admin klik button "Logout"
2. Backend destroy session: `session_destroy()`
3. Clear session cookie
4. Redirect ke `admin/login.php`

---

## RELATIONSHIP MATRIX

| Primary Usecase | Related Usecase | Relationship |
|-----------------|-----------------|--------------|
| UC5 (Chat) | UC1, UC2, UC3 | Bot query data dari UC1/UC2/UC3 |
| UC4 (Saran) | UC10 (View Saran) | Admin view submitted saran |
| UC7 (Manage Paket) | UC1 (View Paket) | Public view data yang dikelola admin |
| UC8 (Manage Fasilitas) | UC2 (View Fasilitas) | Public view data yang dikelola admin |
| UC9 (Manage Galeri) | UC3 (View Galeri) | Public view data yang dikelola admin |

---

## PRIORITY & IMPLEMENTATION STATUS

| Usecase | Priority | Status | Notes |
|---------|----------|--------|-------|
| UC1 | HIGH | ✅ DONE | Sudah implemented |
| UC2 | HIGH | ✅ DONE | Sudah implemented |
| UC3 | HIGH | ✅ DONE | Sudah implemented |
| UC4 | HIGH | ✅ DONE | Sudah implemented |
| UC5 | MEDIUM | ✅ DONE | Baru ditambahkan |
| UC6 | HIGH | ✅ DONE | Sudah implemented |
| UC7 | HIGH | ✅ DONE | Sudah implemented |
| UC8 | HIGH | ✅ DONE | Sudah implemented |
| UC9 | HIGH | ✅ DONE | Sudah implemented |
| UC10 | HIGH | ✅ DONE | Sudah implemented |
| UC11 | MEDIUM | ✅ DONE | Sudah implemented |

---

**Document Version**: 1.0  
**Last Updated**: May 2, 2026
