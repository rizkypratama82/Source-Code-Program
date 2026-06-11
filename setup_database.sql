-- ========================================
-- Database: db_diagnosis_domba
-- Sistem Diagnosis Penyakit Domba Menggunakan Fuzzy Mamdani
-- Garum Farm
-- ========================================

-- Buat Database
CREATE DATABASE IF NOT EXISTS db_diagnosis_domba;
USE db_diagnosis_domba;

-- ========================================
-- Tabel Admin
-- ========================================
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL,
  nama_lengkap VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel Gejala
-- ========================================
CREATE TABLE IF NOT EXISTS gejala (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_gejala VARCHAR(10) NOT NULL UNIQUE,
  nama_gejala VARCHAR(255) NOT NULL,
  kategori VARCHAR(100),
  deskripsi TEXT,
  nilai_fuzzy_rendah FLOAT DEFAULT 0,
  nilai_fuzzy_sedang FLOAT DEFAULT 0.5,
  nilai_fuzzy_tinggi FLOAT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel Penyakit
-- ========================================
CREATE TABLE IF NOT EXISTS penyakit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_penyakit VARCHAR(10) NOT NULL UNIQUE,
  nama_penyakit VARCHAR(255) NOT NULL,
  deskripsi TEXT,
  gejala_umum TEXT,
  penanganan TEXT,
  saran_peternakan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel Rule Fuzzy
-- ========================================
CREATE TABLE IF NOT EXISTS rule_fuzzy (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_rule VARCHAR(10) NOT NULL UNIQUE,
  nama_rule VARCHAR(255) NOT NULL,
  gejala_ids TEXT NOT NULL,
  operator VARCHAR(20) DEFAULT 'AND',
  penyakit_id INT NOT NULL,
  bobot FLOAT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (penyakit_id) REFERENCES penyakit(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel Hasil Diagnosis
-- ========================================
CREATE TABLE IF NOT EXISTS hasil_diagnosis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_diagnosis VARCHAR(50) NOT NULL UNIQUE,
  gejala_input TEXT NOT NULL,
  nilai_input TEXT NOT NULL,
  hasil_fuzzifikasi TEXT,
  hasil_inferensi TEXT,
  nilai_centroid TEXT,
  penyakit_id INT,
  persentase_kemungkinan FLOAT,
  solusi_penanganan TEXT,
  saran TEXT,
  ip_address VARCHAR(50),
  user_agent TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (penyakit_id) REFERENCES penyakit(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Tabel User (untuk tracking)
-- ========================================
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(100),
  nomor_telepon VARCHAR(20),
  lokasi VARCHAR(100),
  tanggal_akses TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Insert Data Admin Default
-- ========================================
INSERT INTO admin (username, password, email, nama_lengkap) 
VALUES ('admin', '$2y$10$NjjJfqvqkP5.q6Z5q0V7fuJ8qvjqk3jqk3jqk3j', 'admin@garum-farm.com', 'Administrator');

-- ========================================
-- Insert Data Gejala
-- ========================================
INSERT INTO gejala (kode_gejala, nama_gejala, kategori, deskripsi) VALUES
('G01', 'Suhu tubuh meningkat', 'Suhu', 'Temperatur tubuh domba lebih tinggi dari normal (>39.5°C)'),
('G02', 'Nafsu makan menurun', 'Nafsu Makan', 'Domba menolak atau mengurangi asupan pakan'),
('G03', 'Aktivitas menurun', 'Aktivitas', 'Domba tampak lemas dan kurang aktif bergerak'),
('G04', 'Bulu kusam', 'Kondisi Bulu', 'Bulu terlihat kusam, kasar, dan tidak mengkilat'),
('G05', 'Feses cair', 'Pencernaan', 'Kotoran domba berbentuk cair atau encer'),
('G06', 'Luka pada mulut', 'Mulut', 'Terdapat luka atau vesikula pada mulut domba'),
('G07', 'Domba menggaruk tubuh', 'Kulit', 'Domba sering menggaruk bagian tubuh tertentu'),
('G08', 'Berat badan menurun', 'Berat Badan', 'Terjadi penurunan berat badan yang signifikan');

-- ========================================
-- Insert Data Penyakit
-- ========================================
INSERT INTO penyakit (kode_penyakit, nama_penyakit, deskripsi, penanganan, saran_peternakan) VALUES
('P01', 'PMK (Penyakit Mulut dan Kuku)', 'Penyakit viral yang menyerang hewan ternak ruminansia', 
'1. Isolasi domba yang terinfeksi\n2. Berikan vaksin PMK\n3. Konsultasi dengan dokter hewan\n4. Desinfeksi kandang secara berkala',
'Lakukan vaksinasi rutin setiap 6 bulan, jaga kebersihan kandang, dan segera lapor ke dinas peternakan'),

('P02', 'Kudis', 'Penyakit parasit pada kulit yang disebabkan oleh tungau', 
'1. Isolasi domba yang sakit\n2. Mandikan dengan akarisida\n3. Perbaiki nutrisi pakan\n4. Kebersihan kandang ditingkatkan',
'Berikan mineral dan vitamin berkualitas, jaga kebersihan kandang, pemeriksaan rutin'),

('P03', 'Cacingan', 'Infeksi cacing parasit internal yang menghambat pertumbuhan', 
'1. Berikan obat cacing (anthelmintik)\n2. Perbaiki manajemen pemberian pakan\n3. Kebersihan kandang dan tempat minum\n4. Rotasi padang rumput',
'Lakukan pemberian obat cacing rutin setiap 3 bulan, jaga kebersihan kandang, hindari tempat lembab'),

('P04', 'Gangguan Pencernaan', 'Masalah pada sistem pencernaan domba', 
'1. Ubah pakan secara bertahap\n2. Berikan probiotik\n3. Jamin ketersediaan air minum\n4. Berikan pakan mudah dicerna',
'Berikan pakan berkualitas, hindari perubahan pakan mendadak, sediakan air minum yang bersih'),

('P05', 'Orf (Contagious Ecthyma)', 'Penyakit virus pada mulut dan kaki domba', 
'1. Isolasi domba yang terinfeksi\n2. Desinfeksi lesi dengan antiseptik\n3. Pemberian antibiotik untuk infeksi sekunder\n4. Vaksinasi untuk pencegahan',
'Vaksinasi rutin, jaga kebersihan kandang, hindari kontak dengan domba sakit');

-- ========================================
-- Insert Data Rule Fuzzy
-- ========================================
INSERT INTO rule_fuzzy (kode_rule, nama_rule, gejala_ids, operator, penyakit_id, bobot) VALUES
('R01', 'IF suhu tinggi AND nafsu makan rendah AND aktivitas lemah THEN PMK', '1,2,3', 'AND', 1, 1.0),
('R02', 'IF bulu buruk AND domba menggaruk THEN Kudis', '4,7', 'AND', 2, 0.9),
('R03', 'IF nafsu makan rendah AND feses cair THEN Gangguan Pencernaan', '2,5', 'AND', 4, 0.85),
('R04', 'IF luka mulut THEN Orf', '6', 'AND', 5, 1.0),
('R05', 'IF berat badan turun AND bulu kusam THEN Cacingan', '8,4', 'AND', 3, 0.9);

-- ========================================
-- Buat Index untuk Performa
-- ========================================
CREATE INDEX idx_gejala_kode ON gejala(kode_gejala);
CREATE INDEX idx_penyakit_kode ON penyakit(kode_penyakit);
CREATE INDEX idx_hasil_diagnosis_nomor ON hasil_diagnosis(nomor_diagnosis);
CREATE INDEX idx_hasil_diagnosis_penyakit ON hasil_diagnosis(penyakit_id);
CREATE INDEX idx_hasil_diagnosis_created ON hasil_diagnosis(created_at);

-- ========================================
-- Selesai Setup Database
-- ========================================
