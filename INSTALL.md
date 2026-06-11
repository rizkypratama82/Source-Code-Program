# PANDUAN INSTALASI SISTEM DIAGNOSIS PENYAKIT DOMBA

## Prasyarat

### Software yang Diperlukan
1. **XAMPP** (versi 7.4 atau lebih tinggi)
   - Download dari: https://www.apachefriends.org/
   - Berisi: Apache, MySQL, PHP, phpMyAdmin

2. **Text Editor** (pilih salah satu)
   - VS Code: https://code.visualstudio.com/
   - Sublime Text: https://www.sublimetext.com/
   - Notepad++: https://notepad-plus-plus.org/

3. **Browser Modern** (pilih salah satu)
   - Google Chrome
   - Mozilla Firefox
   - Microsoft Edge

### Hardware Minimum
- CPU: Intel i3 atau equivalent
- RAM: 2GB
- Storage: 500MB
- Internet: Untuk download library (bisa offline setelah didownload)

---

## Langkah-Langkah Instalasi

### LANGKAH 1: Install XAMPP

1. Download XAMPP dari https://www.apachefriends.org/
2. Pilih versi untuk Windows (sesuaikan 32-bit atau 64-bit)
3. Jalankan installer dan ikuti wizard
4. Pilih folder instalasi (default: `C:\xampp`)
5. Klik "Install" dan tunggu proses selesai
6. Jangan jalankan XAMPP Control Panel sekarang

### LANGKAH 2: Persiapkan Project

1. **Extract/Copy project folder**
   - Temukan folder `WEBSITE_DOMBA`
   - Copy ke folder `C:\xampp\htdocs\`
   - Pastikan path menjadi: `C:\xampp\htdocs\WEBSITE_DOMBA`

2. **Verifikasi struktur folder**
   ```
   C:\xampp\htdocs\WEBSITE_DOMBA\
   ├── assets/
   ├── admin/
   ├── config/
   ├── fuzzy/
   ├── includes/
   ├── index.php
   ├── login.php
   ├── setup_database.sql
   └── README.md
   ```

### LANGKAH 3: Jalankan XAMPP Services

1. **Buka XAMPP Control Panel**
   - Klik Start > All Programs > XAMPP > XAMPP Control Panel
   - Atau buka langsung: `C:\xampp\xampp-control.exe`

2. **Jalankan Services**
   - Klik tombol **"Start"** untuk **Apache**
   - Klik tombol **"Start"** untuk **MySQL**
   - Tunggu sampai text berubah menjadi hijau (running)

3. **Verifikasi**
   - Apache: Seharusnya running di port 80
   - MySQL: Seharusnya running di port 3306

### LANGKAH 4: Setup Database

#### Method 1: Menggunakan phpMyAdmin (Recommended)

1. **Buka phpMyAdmin**
   - Buka browser dan akses: `http://localhost/phpmyadmin`
   - Login dengan username: `root` (password kosong)

2. **Create Database**
   - Klik tab **"SQL"** di toolbar atas
   - Copy seluruh isi file `setup_database.sql` dari folder project
   - Paste ke text area di phpMyAdmin
   - Klik tombol **"Go"** untuk execute

3. **Verifikasi**
   - Di sebelah kiri, klik menu **"Databases"**
   - Cari `db_diagnosis_domba`
   - Klik untuk membuka database
   - Verifikasi tabel-tabel sudah dibuat:
     - `admin`
     - `gejala`
     - `penyakit`
     - `rule_fuzzy`
     - `hasil_diagnosis`
     - `users`

#### Method 2: Command Line (Advanced)

```bash
# Buka Command Prompt/Terminal
# Navigate ke folder XAMPP
cd C:\xampp\mysql\bin

# Jalankan MySQL
mysql -u root -p

# Di MySQL prompt, jalankan:
SOURCE C:/xampp/htdocs/WEBSITE_DOMBA/setup_database.sql;

# Verifikasi
SHOW DATABASES;
```

### LANGKAH 5: Konfigurasi Koneksi Database

1. **Edit file koneksi**
   - Buka file: `C:\xampp\htdocs\WEBSITE_DOMBA\config\koneksi.php`
   - Edit dengan text editor (VS Code)

2. **Perhatikan konfigurasi ini**
   ```php
   define('DB_HOST', 'localhost');      // Host (default: localhost)
   define('DB_USER', 'root');           // Username (default: root)
   define('DB_PASS', '');               // Password (kosong jika tidak ada)
   define('DB_NAME', 'db_diagnosis_domba'); // Nama database
   ```

3. **Sesuaikan jika diperlukan**
   - Jika MySQL pakai password, ubah `DB_PASS`
   - Jika database nama beda, ubah `DB_NAME`

4. **Save file**

### LANGKAH 6: Test Koneksi

1. **Buka browser dan akses**
   ```
   http://localhost/WEBSITE_DOMBA/
   ```

2. **Verifikasi halaman beranda muncul**
   - Logo dan title terlihat
   - Menu navigasi terlihat
   - Tidak ada error message

3. **Test Diagnosis Form**
   - Klik menu **"Diagnosis"**
   - Isi form dan klik **"Proses Diagnosis"**
   - Seharusnya hasil diagnosis muncul

4. **Test Admin Login**
   - Klik menu **"Admin"**
   - Masukkan username: `admin`
   - Masukkan password: `admin123`
   - Seharusnya dashboard admin terbuka

---

## Troubleshooting

### Error: "Koneksi Database Gagal"

**Penyebab & Solusi:**

1. **MySQL tidak running**
   - Buka XAMPP Control Panel
   - Pastikan MySQL "Start" button menjadi hijau
   - Jika masih error, klik "Stop" lalu "Start" lagi

2. **Konfigurasi database salah**
   - Edit `config/koneksi.php`
   - Verifikasi DB_HOST, DB_USER, DB_PASS, DB_NAME
   - Test dengan phpMyAdmin apakah bisa login

3. **Database belum dibuat**
   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Import file `setup_database.sql`
   - Verifikasi database dan tabel sudah ada

### Error: "Table 'db_diagnosis_domba.gejala' doesn't exist"

**Solusi:**
1. Buka phpMyAdmin
2. Klik database `db_diagnosis_domba`
3. Re-import file `setup_database.sql`
4. Refresh halaman

### Error: "Cannot modify header information"

**Solusi:**
- Hapus BOM (Byte Order Mark) di file PHP
- Buka file dengan text editor
- Pastikan tidak ada whitespace sebelum `<?php`
- Save dengan encoding UTF-8 without BOM

### Error: "Access Denied" saat Login Admin

**Solusi:**
1. Buka phpMyAdmin
2. Buka tabel `admin`
3. Cek apakah ada record
4. Jika tidak ada, insert record baru:
   - username: `admin`
   - password: `admin123`
   - email: `admin@garum-farm.com`
   - nama_lengkap: `Administrator`

### Halaman Putih/Blank

**Solusi:**
1. Check browser console untuk error (F12)
2. Check Apache error log di `C:\xampp\apache\logs\error.log`
3. Pastikan PHP syntax benar (tidak ada typo)
4. Restart Apache

---

## Konfigurasi Tambahan

### Ubah Password Admin

1. Login ke admin panel
2. Buka phpMyAdmin: `http://localhost/phpmyadmin`
3. Buka tabel `admin`
4. Edit record admin
5. Ubah password field
6. Save

### Mengaktifkan SSL (HTTPS)

1. Generate self-signed certificate
2. Edit file `httpd-ssl.conf` di XAMPP
3. Restart Apache

(Detail lebih lanjut lihat dokumentasi XAMPP)

### Mengubah Port Apache

1. Edit file `C:\xampp\apache\conf\httpd.conf`
2. Cari `Listen 80`
3. Ubah menjadi port yang diinginkan
4. Restart Apache

---

## Development Setup

### Setup di VS Code

1. **Install Extensions**
   - PHP Intelephense
   - MySQL (untuk syntax highlighting)
   - Bootstrap 5 Quick Snippets

2. **Create Workspace**
   - Buka folder `WEBSITE_DOMBA` di VS Code
   - Setup launch.json untuk debugging

3. **Enable PHP Debug** (Optional)
   - Install XDebug di PHP
   - Configure VS Code
   - Set breakpoints di PHP files

### Git Repository

1. **Initialize Git** (jika menggunakan version control)
   ```bash
   cd C:\xampp\htdocs\WEBSITE_DOMBA
   git init
   git add .
   git commit -m "Initial commit"
   ```

2. **Add Remote** (jika ada GitHub)
   ```bash
   git remote add origin https://github.com/username/repo.git
   git branch -M main
   git push -u origin main
   ```

---

## Maintenance

### Regular Backups

**Backup Database:**
```bash
# Menggunakan phpMyAdmin
1. Buka phpMyAdmin
2. Klik database `db_diagnosis_domba`
3. Klik tab "Export"
4. Pilih "Quick (display only the necessary options)"
5. Klik "Go" untuk download

# Atau command line:
mysqldump -u root db_diagnosis_domba > backup_$(date +%Y%m%d).sql
```

**Backup Files:**
- Copy seluruh folder `C:\xampp\htdocs\WEBSITE_DOMBA` ke folder backup

### Clear Cache & Logs

```bash
# Hapus cache (jika ada)
rm -rf C:\xampp\htdocs\WEBSITE_DOMBA\cache\*

# Clear logs
rm C:\xampp\apache\logs\error.log
```

### Update Libraries

1. Check untuk update Chart.js, Bootstrap, AOS di CDN
2. Update link di `includes/header.php` jika ada version baru

---

## Performance Optimization

### Enable MySQL Query Cache

Edit `C:\xampp\mysql\bin\my.ini`:
```ini
[mysqld]
query_cache_type=1
query_cache_size=32M
```

### Optimize Database

1. Buka phpMyAdmin
2. Buka database `db_diagnosis_domba`
3. Select semua tabel
4. Klik "With selected" > "Optimize table"

### Enable Gzip Compression

Edit `C:\xampp\apache\conf\httpd.conf`, tambahkan:
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/javascript text/css application/javascript
</IfModule>
```

---

## Security Checklist

- [ ] Ganti password admin default
- [ ] Setup HTTPS/SSL certificate
- [ ] Disable directory listing
- [ ] Backup database secara berkala
- [ ] Update PHP, MySQL, Apache ke versi terbaru
- [ ] Gunakan prepared statements untuk semua query
- [ ] Implement rate limiting untuk login
- [ ] Regular security audit
- [ ] Monitor error logs
- [ ] Restrict file permissions

---

## Support & Contact

**Jika ada pertanyaan atau masalah:**

1. Cek README.md di folder project
2. Baca error message dengan teliti
3. Check browser console (F12)
4. Check server logs di XAMPP
5. Kontak admin: info@garum-farm.com

---

## Dokumentasi Lebih Lanjut

- [README.md](README.md) - Dokumentasi lengkap sistem
- [setup_database.sql](setup_database.sql) - Database structure
- [config/koneksi.php](config/koneksi.php) - Database configuration

---

**Happy Installation! 🐑**

Jika ada pertanyaan, jangan ragu untuk bertanya pada admin Garum Farm.
