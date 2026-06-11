# Sistem Diagnosis Penyakit Domba - Fuzzy Mamdani

## Implementasi Algoritma Fuzzy Mamdani untuk Diagnosis Penyakit Domba di Garum Farm

### Deskripsi Sistem
Sistem ini merupakan aplikasi web berbasis PHP Native dan MySQL yang mengimplementasikan algoritma Fuzzy Mamdani untuk diagnosis penyakit pada domba. Sistem ini dirancang khusus untuk Garum Farm dan dapat membantu peternak dalam mengidentifikasi penyakit pada domba dengan akurasi tinggi.

---

## Fitur Utama

✅ **Diagnosis Penyakit Otomatis**
- Menggunakan algoritma Fuzzy Mamdani
- Input 5 parameter kesehatan domba
- Hasil diagnosis dengan persentase akurasi

✅ **Admin Panel Lengkap**
- CRUD Gejala, Penyakit, dan Rule Fuzzy
- Lihat Hasil Diagnosis
- Statistik Diagnosis
- Export Data

✅ **User Interface Modern**
- Responsive Design
- Dark Mode Toggle
- Visualisasi Data dengan Chart.js
- Animasi AOS

✅ **Database Management**
- 6 Tabel utama (admin, gejala, penyakit, rule_fuzzy, hasil_diagnosis, users)
- Backup dan Recovery
- Query optimization dengan index

---

## Spesifikasi Teknis

### Teknologi yang Digunakan
- **Backend**: PHP Native (7.4+)
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5.1.3
- **Library Tambahan**:
  - Chart.js 3.7.0
  - Bootstrap Icons 1.7.2
  - AOS (Animate On Scroll) 2.3.1
  - Google Fonts (Poppins)

### Kompatibilitas
- XAMPP compatible (Apache + MySQL)
- LocalHost development
- Cross-browser compatible
- Mobile responsive

---

## Struktur Folder

```
WEBSITE_DOMBA/
├── assets/
│   ├── css/
│   │   ├── style.css          # Styling utama
│   │   └── admin.css          # Styling admin
│   ├── js/
│   │   └── script.js          # JavaScript utama
│   └── images/                # Folder gambar
├── config/
│   └── koneksi.php            # Koneksi database
├── admin/
│   ├── dashboard.php          # Dashboard admin
│   ├── gejala.php             # Kelola gejala
│   ├── penyakit.php           # Kelola penyakit
│   ├── rules.php              # Kelola rules
│   ├── diagnosis.php          # Lihat diagnosis
│   ├── statistik.php          # Statistik
│   └── logout.php             # Logout
├── fuzzy/
│   └── fuzzy_logic.php        # Implementasi Fuzzy Mamdani
├── includes/
│   ├── header.php             # Header template
│   └── footer.php             # Footer template
├── index.php                  # Halaman beranda
├── tentang.php                # Halaman tentang
├── gejala.php                 # Halaman daftar gejala
├── diagnosis.php              # Halaman form diagnosis
├── proses_diagnosis.php       # Proses diagnosis
├── hasil_diagnosis.php        # Halaman hasil diagnosis
├── login.php                  # Halaman login admin
├── setup_database.sql         # SQL setup database
└── README.md                  # File ini
```

---

## Instalasi & Setup

### 1. Prasyarat
- XAMPP terpasang (atau Apache + MySQL + PHP)
- Text Editor (VS Code, Sublime Text, dll)
- Browser modern (Chrome, Firefox, Edge)

### 2. Langkah-Langkah Setup

#### Step 1: Clone/Copy Project
```bash
# Copy folder WEBSITE_DOMBA ke folder htdocs XAMPP
cp -r WEBSITE_DOMBA C:\xampp\htdocs\
```

#### Step 2: Setup Database
```bash
# Buka phpMyAdmin
# Akses: http://localhost/phpmyadmin

# Pilih "Import" dan upload file setup_database.sql
# Atau jalankan query di SQL editor:

```

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Import file `setup_database.sql`:
   - Klik tab "Import"
   - Pilih file `setup_database.sql`
   - Klik "Go"

Atau jalankan perintah SQL secara manual:
```sql
-- Copy isi dari setup_database.sql dan jalankan di phpMyAdmin SQL editor
```

#### Step 3: Konfigurasi Koneksi Database
Edit file `config/koneksi.php`:
```php
define('DB_HOST', 'localhost');      // Host database
define('DB_USER', 'root');           // Username
define('DB_PASS', '');               // Password (kosong jika tidak ada)
define('DB_NAME', 'db_diagnosis_domba'); // Nama database
```

#### Step 4: Jalankan Aplikasi
```bash
# Akses di browser:
http://localhost/WEBSITE_DOMBA/

# Atau akses langsung halaman tertentu:
http://localhost/WEBSITE_DOMBA/index.php       # Beranda
http://localhost/WEBSITE_DOMBA/diagnosis.php   # Diagnosis
http://localhost/WEBSITE_DOMBA/login.php       # Admin Login
```

---

## Akun Default Admin

**Username**: `admin`
**Password**: `admin123`

⚠️ **PENTING**: Ganti password default setelah login pertama kali!

---

## Panduan Penggunaan

### Untuk Pengguna Umum

1. **Buka Halaman Beranda**
   - Akses `http://localhost/WEBSITE_DOMBA/`
   - Baca penjelasan tentang sistem

2. **Pelajari tentang Fuzzy Mamdani**
   - Klik menu "Tentang"
   - Pahami konsep dan teknologi yang digunakan

3. **Lihat Daftar Gejala**
   - Klik menu "Gejala"
   - Lihat 8 gejala yang digunakan untuk diagnosis

4. **Lakukan Diagnosis**
   - Klik menu "Diagnosis"
   - Isi form dengan parameter kesehatan domba
   - Klik tombol "Proses Diagnosis"
   - Lihat hasil dengan visualisasi dan rekomendasi

5. **Print Hasil**
   - Di halaman hasil diagnosis
   - Klik tombol "Print Hasil" untuk mencetak atau save sebagai PDF

### Untuk Admin

1. **Login Admin**
   - Akses `http://localhost/WEBSITE_DOMBA/login.php`
   - Masukkan username dan password
   - Klik "Login"

2. **Dashboard**
   - Lihat statistik diagnosisdan data
   - Akses menu navigasi di sidebar

3. **Kelola Gejala**
   - Klik "Kelola Gejala" di menu
   - Tambah, Edit, Hapus gejala
   - Update informasi gejala

4. **Kelola Penyakit**
   - Klik "Kelola Penyakit" di menu
   - Tambah, Edit, Hapus penyakit
   - Tambahkan solusi penanganan dan saran

5. **Kelola Rule Fuzzy**
   - Klik "Kelola Rules" di menu
   - Tentukan rule untuk diagnosis
   - Sesuaikan operator (AND/OR) dan bobot

6. **Lihat Hasil Diagnosis**
   - Klik "Hasil Diagnosis" di menu
   - Lihat histori diagnosis yang telah dilakukan
   - Lihat detail hasil dan proses fuzzy

7. **Statistik**
   - Klik "Statistik" di menu
   - Lihat grafik diagnosis berdasarkan penyakit
   - Export data jika diperlukan

8. **Logout**
   - Klik username di navbar
   - Pilih "Logout"

---

## Data Gejala & Penyakit

### Gejala yang Didukung
| Kode | Nama Gejala | Kategori |
|------|-------------|----------|
| G01 | Suhu tubuh meningkat | Suhu |
| G02 | Nafsu makan menurun | Nafsu Makan |
| G03 | Aktivitas menurun | Aktivitas |
| G04 | Bulu kusam | Kondisi Bulu |
| G05 | Feses cair | Pencernaan |
| G06 | Luka pada mulut | Mulut |
| G07 | Domba menggaruk tubuh | Kulit |
| G08 | Berat badan menurun | Berat Badan |

### Penyakit yang Dapat Didiagnosis
1. **PMK** (Penyakit Mulut dan Kuku)
2. **Kudis** (Parasit Kulit)
3. **Cacingan** (Infeksi Cacing)
4. **Gangguan Pencernaan** (Masalah Digestion)
5. **Orf** (Contagious Ecthyma)

---

## Rule Fuzzy

### Rule yang Diimplementasikan
```
R1: IF suhu tinggi AND nafsu makan rendah AND aktivitas lemah
    THEN PMK (bobot: 1.0)

R2: IF bulu buruk AND domba menggaruk
    THEN Kudis (bobot: 0.9)

R3: IF nafsu makan rendah AND feses cair
    THEN Gangguan Pencernaan (bobot: 0.85)

R4: IF luka mulut
    THEN Orf (bobot: 1.0)

R5: IF berat badan turun AND bulu kusam
    THEN Cacingan (bobot: 0.9)
```

---

## Implementasi Fuzzy Mamdani

### Tahapan Proses
1. **Fuzzifikasi**: Konversi nilai input ke fuzzy set dengan membership function
2. **Inferensi**: Aplikasi rule dengan operator AND (MIN) dan OR (MAX)
3. **Agregasi**: Kombinasi hasil dari semua rule dengan MAX
4. **Defuzzifikasi**: Konversi hasil fuzzy ke nilai crisp dengan metode Centroid

### Membership Function
- **Trapesoid**: Untuk parameter numerik (suhu, nafsu makan, aktivitas)
- **Segitiga**: Alternative untuk parameter categoris

---

## API Endpoints (untuk Future Development)

```
GET    /api/gejala              # List semua gejala
GET    /api/gejala/:id          # Detail gejala
POST   /api/gejala              # Tambah gejala
PUT    /api/gejala/:id          # Update gejala
DELETE /api/gejala/:id          # Hapus gejala

GET    /api/penyakit            # List penyakit
POST   /api/penyakit            # Tambah penyakit
PUT    /api/penyakit/:id        # Update penyakit
DELETE /api/penyakit/:id        # Hapus penyakit

POST   /api/diagnosis           # Buat diagnosis baru
GET    /api/diagnosis/:id       # Detail diagnosis

GET    /api/statistik           # Statistik diagnosis
```

---

## Troubleshooting

### Error: "Koneksi Database Gagal"
- Pastikan XAMPP MySQL sedang berjalan
- Cek konfigurasi di `config/koneksi.php`
- Verifikasi nama database: `db_diagnosis_domba`

### Error: "Table doesn't exist"
- Import ulang file `setup_database.sql`
- Pastikan database sudah dibuat
- Cek apakah import berhasil

### Error: "Access Denied" Login Admin
- Pastikan akun admin ada di database
- Cek password di tabel admin
- Reset password melalui phpMyAdmin jika lupa

### Page tidak responsive
- Clear browser cache (Ctrl+Shift+Delete)
- Reload halaman (Ctrl+F5)
- Coba dengan browser lain

---

## Maintenance & Backup

### Backup Database
```bash
# Export database melalui phpMyAdmin
# Atau gunakan command line:
mysqldump -u root -p db_diagnosis_domba > backup.sql
```

### Restore Database
```bash
# Import backup:
mysql -u root -p db_diagnosis_domba < backup.sql
```

### Clear Cache
- Hapus folder cache jika ada
- Clear browser cache secara berkala

---

## Security Tips

⚠️ **PENTING untuk Production**

1. Ganti password admin default
2. Gunakan HTTPS (SSL Certificate)
3. Implement input validation lebih ketat
4. Use prepared statements untuk query
5. Hash password dengan bcrypt atau argon2
6. Implement rate limiting
7. Setup firewall rules
8. Regular backup database
9. Update PHP, MySQL, dan library terbaru
10. Disable directory listing

---

## Performance Tips

- Enable query caching di MySQL
- Optimize database indexes
- Minify CSS dan JavaScript
- Implement lazy loading untuk images
- Use CDN untuk library eksternal
- Optimize image size
- Enable gzip compression

---

## License
Proyek Skripsi - Garum Farm 2024

---

## Kontak & Support

**Garum Farm**
- 📍 Jl. Peternakan No. 1, Jawa Timur
- 📧 info@garum-farm.com
- 📱 +62 XXX-XXXX-XXXX

---

## Changelog

### Version 1.0.0 (2024-05-22)
- ✅ Implementasi Fuzzy Mamdani lengkap
- ✅ Admin Panel dengan CRUD operations
- ✅ Responsive design
- ✅ Dark mode toggle
- ✅ Chart visualization
- ✅ Database dengan 5 tabel utama
- ✅ 5 Rule Fuzzy untuk diagnosis
- ✅ User-friendly interface

---

## Credits

Developed with ❤️ for Garum Farm
Using PHP, MySQL, Bootstrap 5, dan Chart.js

---

**Happy Farming & Accurate Diagnosis! 🐑**
