# Portal Berita - Installation & Quick Start Guide

## 🎉 Selamat! Aplikasi Portal Berita Anda Sudah Siap!

Berikut adalah panduan lengkap untuk menggunakan aplikasi Portal Berita yang telah dibuat.

---

## 📦 Struktur File yang Telah Dibuat

```
portal_berita/
├── 📄 Core Files
│   ├── index.php           → Halaman utama (Beranda) - tampilkan semua berita
│   ├── tambah.php          → Form tambah berita baru
│   ├── edit.php            → Form edit berita yang ada
│   ├── detail.php          → Halaman detail berita lengkap
│   ├── process.php         → Backend CRUD (Save, Update, Delete)
│   ├── config.php          → Konfigurasi database MongoDB
│   ├── setup.php           → Setup dan test aplikasi
│
├── 📁 css/
│   └── style.css           → Custom CSS styling (Bootstrap 5)
│
├── 📁 js/
│   └── script.js           → Custom JavaScript functions
│
├── 📁 vendor/              → Composer dependencies (MongoDB driver)
│
├── 📋 Documentation
│   ├── README.md           → Dokumentasi lengkap
│   ├── API.md              → API documentation
│   └── INSTALLATION.md     → File ini
│
└── 🔧 Configuration
    └── .gitignore          → Git ignore file
```

---

## 🚀 Quick Start (5 Menit)

### Langkah 1: Start MongoDB
```bash
# Windows - Cmd/PowerShell
net start MongoDB

# Atau buka MongoDB di background
mongod
```

### Langkah 2: Start Apache (XAMPP)
```bash
# Buka XAMPP Control Panel
# Klik "Start" untuk Apache
```

### Langkah 3: Setup Aplikasi
Buka di browser: **http://localhost/portal_berita/setup.php**
- Verifikasi koneksi MongoDB
- Klik "Tambah Data Sample" untuk membuat artikel contoh

### Langkah 4: Akses Aplikasi
Buka di browser: **http://localhost/portal_berita/**

---

## 📋 Fitur Aplikasi

| Fitur | URL/File | Keterangan |
|-------|----------|-----------|
| **Beranda** | index.php | Lihat semua berita, search, grid layout |
| **Tambah Berita** | tambah.php | Form tambah dengan editor teks kaya |
| **Edit Berita** | edit.php | Form edit berita yang sudah ada |
| **Detail Berita** | detail.php | Baca berita lengkap + berita terkait |
| **Hapus Berita** | process.php | Delete via AJAX |
| **Simpan/Update** | process.php | Save & Update ke MongoDB |
| **Cari Berita** | index.php | Search by judul & konten |
| **Setup** | setup.php | Tes koneksi & tambah sample data |

---

## 🎯 Cara Menggunakan Setiap Fitur

### 1️⃣ BERANDA (HOME)
**File:** `index.php`

```
Fitur:
✓ Lihat semua berita dalam grid card
✓ Hover effect & smooth animation
✓ Badge kategori dengan warna gradient
✓ Tampilkan penulis & tanggal
✓ Search/cari berita
✓ Quick actions: Selengkapnya, Edit, Hapus
```

**Tombol Aksi:**
- 👁️ **Selengkapnya** → Baca detail lengkap
- ✏️ **Edit** → Edit berita
- 🗑️ **Hapus** → Hapus berita

### 2️⃣ TAMBAH BERITA (ADD)
**File:** `tambah.php`

```
Form Fields:
1. Judul Berita (required)
   - Judul menarik dan deskriptif
   
2. Kategori (required)
   - Nasional, Internasional, Olahraga, Teknologi, dll
   
3. Penulis (required)
   - Nama penulis/author
   
4. URL Gambar (optional)
   - Paste URL gambar dari internet
   - Live preview image
   
5. Konten (required)
   - Rich text editor (Summernote)
   - Format text, list, table, link, image
```

**Tombol:**
- 💾 **Simpan Berita** → Save ke MongoDB
- ❌ **Batal** → Kembali ke beranda

### 3️⃣ EDIT BERITA (EDIT)
**File:** `edit.php`

```
Fungsi:
✓ Pre-fill form dengan data existing
✓ Lihat info: dibuat, diupdate
✓ Edit semua field
✓ Update image URL dengan preview
✓ Rich text editor untuk konten
✓ Auto update tanggal_diupdate
```

**Tombol:**
- 💾 **Update Berita** → Update ke MongoDB
- ❌ **Batal** → Kembali

### 4️⃣ DETAIL BERITA (DETAIL)
**File:** `detail.php`

```
Tampilan:
✓ Judul besar + metadata lengkap
✓ Gambar berita full width
✓ Konten HTML yang terformat
✓ Info kategori, penulis, tanggal
✓ Sidebar: Info berita & Berita terkait
✓ Action buttons: Edit, Hapus, Kembali
```

### 5️⃣ CARI BERITA (SEARCH)
**File:** `index.php` + `process.php`

```
Cara Cari:
1. Ke halaman beranda (index.php)
2. Ketik kata kunci di search box
3. Klik tombol "Cari"
4. Hasil filter by judul & konten (case-insensitive)
5. Klik "Cari" lagi atau refresh untuk lihat semua
```

---

## 🛠️ Teknologi & Tools

| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| PHP | 7.4+ | Backend server |
| MongoDB | Latest | Database NoSQL |
| Bootstrap | 5.3 | CSS Framework |
| Summernote | 0.8.18 | Rich text editor |
| Font Awesome | 6.4 | Icons |
| jQuery | 3.6 | DOM manipulation |
| Composer | Latest | Package manager |

---

## 📊 Database Schema

MongoDB Collection: `berita`

```json
{
  "_id": ObjectId("507f1f77bcf86cd799439011"),
  "judul": "Judul Berita",
  "kategori": "Nasional",
  "penulis": "Nama Penulis",
  "gambar": "https://example.com/image.jpg",
  "konten": "<p>HTML content...</p>",
  "tanggal_dibuat": "2026-05-30 10:30:45",
  "tanggal_diupdate": "2026-05-30 11:00:00",
  "status": "published"
}
```

---

## 🔧 Konfigurasi

### Edit Koneksi MongoDB
**File:** `config.php`

```php
// Ubah connection string jika MongoDB tidak di localhost
$mongoUri = 'mongodb://localhost:27017';

// Ubah nama database jika ingin berbeda
$database = $mongoClient->portal_berita;

// Ubah nama collection jika ingin berbeda
$collection = $database->berita;
```

### Edit Kategori Berita
**File:** `tambah.php` dan `edit.php`

```html
<!-- Tambah kategori baru di select option -->
<option value="Kategori Baru">Kategori Baru</option>
```

---

## 🎨 Customization Tips

### 1. Ubah Warna Gradient
**File:** `css/style.css` dan `index.php`, `tambah.php`, dll

```css
/* Temukan --primary-gradient dan ubah warna */
--primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

### 2. Ubah Judul & Logo
**File:** Semua file `.php`

```html
<!-- Ubah teks -->
<a class="navbar-brand" href="index.php">
    <i class="fas fa-newspaper"></i> Portal Berita Anda
</a>
```

### 3. Ubah Font
**File:** `css/style.css`

```css
font-family: 'Font Anda', sans-serif;
```

### 4. Ubah Kategori
**File:** `tambah.php` baris ~90-100

```html
<option value="Kategori Baru">Kategori Baru</option>
```

---

## 🧪 Testing

### Test 1: Setup & Koneksi
```bash
# Buka di browser
http://localhost/portal_berita/setup.php

# Harus terlihat:
✓ MongoDB connected
✓ Database connected
✓ Articles: 0
```

### Test 2: Tambah Data Sample
```bash
# Di halaman setup.php
# Klik tombol "Tambah Data Sample"
# Harus terlihat: Articles: 4
```

### Test 3: Beranda
```bash
# Buka di browser
http://localhost/portal_berita/

# Harus terlihat:
✓ 4 artikel dalam grid
✓ Gambar preview
✓ Info kategori, penulis, tanggal
```

### Test 4: Tambah Berita
```bash
# Klik "Tambah Berita" di navbar
# Isi form dengan data:
  - Judul: "Test Berita"
  - Kategori: "Nasional"
  - Penulis: "Anda"
  - Konten: "Test content"
# Klik "Simpan Berita"
# Harus redirect ke index.php dengan 5 artikel
```

### Test 5: Edit Berita
```bash
# Di beranda, klik tombol "Edit" pada salah satu berita
# Ubah judul menjadi "Test Edit"
# Klik "Update Berita"
# Verifikasi perubahan di beranda
```

### Test 6: Detail Berita
```bash
# Di beranda, klik "Selengkapnya"
# Harus menampilkan:
  ✓ Judul lengkap
  ✓ Gambar
  ✓ Konten
  ✓ Metadata (kategori, penulis, tanggal)
  ✓ Berita terkait di sidebar
```

### Test 7: Hapus Berita
```bash
# Di detail atau beranda, klik tombol "Hapus"
# Konfirmasi delete
# Harus kembali ke beranda dengan artikel berkurang 1
```

### Test 8: Cari Berita
```bash
# Di beranda, masukkan kata kunci di search
# Misal: "Nasional"
# Klik "Cari"
# Harus menampilkan hanya artikel dengan kata kunci tersebut
```

---

## 🐛 Troubleshooting

### Problem: "Failed to connect to MongoDB"
```
Solusi:
1. Pastikan MongoDB service berjalan
2. Periksa koneksi string di config.php
3. Verifikasi port 27017 tidak terblokir firewall
4. Coba: mongod dari command line
```

### Problem: Database tidak tercipta
```
Solusi:
1. Database otomatis tercipta saat insert pertama
2. Klik setup.php → "Tambah Data Sample"
3. Verifikasi di MongoDB Compass
```

### Problem: Gambar tidak tampil
```
Solusi:
1. Gunakan URL gambar yang valid (http/https)
2. Cek CORS jika dari external source
3. Gunakan placeholder: https://via.placeholder.com/400x200
```

### Problem: Rich text editor tidak muncul
```
Solusi:
1. Refresh page (Ctrl + F5)
2. Periksa console untuk error
3. Verifikasi CDN Summernote accessible
4. Pastikan jQuery loaded sebelum Summernote
```

### Problem: Perubahan tidak tersimpan
```
Solusi:
1. Periksa console browser (F12)
2. Verifikasi MongoDB running
3. Check process.php response
4. Lihat error di XAMPP error log
```

---

## 📚 File Dokumentasi

| File | Isi |
|------|-----|
| `README.md` | Dokumentasi lengkap aplikasi |
| `API.md` | API endpoints dan requests |
| `INSTALLATION.md` | File ini - Installation guide |

---

## 🎓 Belajar Lebih Lanjut

### MongoDB Documentation
- https://docs.mongodb.com/manual/

### Bootstrap 5 Documentation
- https://getbootstrap.com/docs/5.0/

### Summernote Rich Editor
- https://summernote.org/

### PHP MongoDB Driver
- https://www.php.net/manual/en/set.mongodb.php

---

## 📞 Support & Help

### Common Questions

**Q: Bagaimana cara backup database?**
```bash
# Export data
mongoexport --db portal_berita --collection berita --out backup.json

# Import data
mongoimport --db portal_berita --collection berita --file backup.json
```

**Q: Bagaimana cara menambah user authentication?**
```
Add di config.php:
- Session management
- Login form
- Password hashing
- Admin check di setiap page
```

**Q: Bagaimana cara deploy ke production?**
```
1. Setup server dengan PHP 7.4+ & MongoDB
2. Upload semua files ke server
3. Update config.php dengan MongoDB Atlas URI
4. Setup HTTPS certificate
5. Backup database secara berkala
```

---

## ✅ Checklist Before Going Live

- [ ] MongoDB running & accessible
- [ ] Apache/Web server running
- [ ] All files uploaded to server
- [ ] config.php configured correctly
- [ ] Database connection tested
- [ ] Sample data added & verified
- [ ] All CRUD operations working
- [ ] Search functionality tested
- [ ] Images loading correctly
- [ ] Responsive design tested on mobile
- [ ] Error handling verified
- [ ] Security review done

---

## 🎉 Selamat!

Aplikasi Portal Berita Anda siap digunakan! 

Berikutnya:
1. ✅ Setup MongoDB & Apache
2. ✅ Buka http://localhost/portal_berita/setup.php
3. ✅ Verifikasi koneksi
4. ✅ Tambah data sample
5. ✅ Akses http://localhost/portal_berita/
6. ✅ Mulai gunakan aplikasi!

---

**Version:** 1.0  
**Created:** May 30, 2026  
**Status:** ✅ Ready to Use

Happy Blogging! 📰✍️
