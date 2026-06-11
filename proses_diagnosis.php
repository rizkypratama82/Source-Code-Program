<?php
/**
 * File Proses Diagnosis - Memproses Input dan Menjalankan Fuzzy Mamdani
 */
require_once 'config/koneksi.php';
require_once 'fuzzy/fuzzy_logic.php';

// Validasi request POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    redirect(SITE_URL . 'diagnosis.php');
}

// Ambil data dari form
$suhu_tubuh = isset($_POST['suhu_tubuh']) ? floatval($_POST['suhu_tubuh']) : 38;
$nafsu_makan = isset($_POST['nafsu_makan']) ? floatval($_POST['nafsu_makan']) : 80;
$aktivitas = isset($_POST['aktivitas']) ? floatval($_POST['aktivitas']) : 80;
$kondisi_bulu = isset($_POST['kondisi_bulu']) ? sanitizeInput($_POST['kondisi_bulu']) : 'baik';
$kondisi_feses = isset($_POST['kondisi_feses']) ? sanitizeInput($_POST['kondisi_feses']) : 'normal';
$berat_badan = isset($_POST['berat_badan']) ? sanitizeInput($_POST['berat_badan']) : 'stabil';
$gejala_tambahan = isset($_POST['gejala_tambahan']) ? (array) $_POST['gejala_tambahan'] : array();

// Konversi kategori ke nilai numerik untuk Fuzzy Mamdani
$nilai_bulu = 90;
if ($kondisi_bulu === 'sedang') {
    $nilai_bulu = 55;
} elseif ($kondisi_bulu === 'buruk') {
    $nilai_bulu = 20;
}

$nilai_feses = 90;
if ($kondisi_feses === 'lembek') {
    $nilai_feses = 55;
} elseif ($kondisi_feses === 'cair') {
    $nilai_feses = 20;
}

$nilai_berat = 90;
if ($berat_badan === 'stabil') {
    $nilai_berat = 55;
} elseif ($berat_badan === 'turun') {
    $nilai_berat = 20;
}

// Persiapkan input untuk Fuzzy Mamdani
$input_gejala = array(
    'G01' => $suhu_tubuh,           // Suhu tubuh
    'G02' => (100 - $nafsu_makan),  // Nafsu makan (inverse karena rendah = sakit)
    'G03' => (100 - $aktivitas),    // Aktivitas (inverse karena lemah = sakit)
    'G04' => $nilai_bulu,           // Kondisi bulu
    'G05' => $nilai_feses,          // Kondisi feses
    'G08' => $nilai_berat           // Berat badan
);

// Tambahkan gejala tambahan
if (in_array('luka_mulut', $gejala_tambahan)) {
    $input_gejala['G06'] = 100;  // Luka mulut = pasti ada
}
if (in_array('menggaruk', $gejala_tambahan)) {
    $input_gejala['G07'] = 100;  // Menggaruk = pasti ada
}

try {
    // Inisialisasi Fuzzy Mamdani
    $fuzzy = new FuzzyMamdani($koneksi);
    
    // Jalankan proses diagnosis
    $hasil_diagnosis = $fuzzy->diagnosa($input_gejala);
    
    // Validasi hasil diagnosis
    if (empty($hasil_diagnosis['diagnosis_terbaik'])) {
        throw new Exception("Tidak dapat mengidentifikasi penyakit berdasarkan gejala yang diberikan");
    }
    
    // Ambil diagnosis terbaik
    $penyakit_id = $hasil_diagnosis['diagnosis_terbaik']['penyakit_id'];
    $persentase = $hasil_diagnosis['persentase_kepercayaan'];
    
    // Ambil solusi penanganan
    $solusi = $fuzzy->getSolusiPenanganan($penyakit_id);
    
    // Generate nomor diagnosis unik
    $nomor_diagnosis = 'DX-' . date('YmdHis') . '-' . rand(1000, 9999);
    
    // Siapkan data untuk disimpan
    $gejala_input_json = json_encode($input_gejala);
    $nilai_input_json = json_encode(array(
        'suhu_tubuh' => $suhu_tubuh,
        'nafsu_makan' => $nafsu_makan,
        'aktivitas' => $aktivitas,
        'kondisi_bulu' => $kondisi_bulu,
        'kondisi_feses' => $kondisi_feses,
        'berat_badan' => $berat_badan,
        'nilai_bulu' => $nilai_bulu,
        'nilai_feses' => $nilai_feses,
        'nilai_berat' => $nilai_berat,
        'gejala_tambahan' => $gejala_tambahan
    ));
    $fuzzifikasi_json = json_encode($hasil_diagnosis['fuzzifikasi']);
    $inferensi_json = json_encode($hasil_diagnosis['inferensi']);
    $defuzzifikasi_json = json_encode($hasil_diagnosis['defuzzifikasi']);
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    // Escape untuk database
    $gejala_input_json = $koneksi->real_escape_string($gejala_input_json);
    $nilai_input_json = $koneksi->real_escape_string($nilai_input_json);
    $fuzzifikasi_json = $koneksi->real_escape_string($fuzzifikasi_json);
    $inferensi_json = $koneksi->real_escape_string($inferensi_json);
    $defuzzifikasi_json = $koneksi->real_escape_string($defuzzifikasi_json);
    $solusi_penanganan = $koneksi->real_escape_string($solusi['solusi_penanganan']);
    $saran = $koneksi->real_escape_string($solusi['saran_peternakan']);
    
    // Simpan hasil diagnosis ke database
    $query = "INSERT INTO hasil_diagnosis 
              (nomor_diagnosis, gejala_input, nilai_input, hasil_fuzzifikasi, 
               hasil_inferensi, nilai_centroid, penyakit_id, persentase_kemungkinan, 
               solusi_penanganan, saran, ip_address, user_agent) 
              VALUES 
              ('$nomor_diagnosis', '$gejala_input_json', '$nilai_input_json', '$fuzzifikasi_json', 
               '$inferensi_json', '$defuzzifikasi_json', $penyakit_id, $persentase, 
               '$solusi_penanganan', '$saran', '$ip_address', '$user_agent')";
    
    if (!$koneksi->query($query)) {
        throw new Exception("Error menyimpan hasil diagnosis: " . $koneksi->error);
    }
    
    // Ambil ID diagnosis yang baru dibuat
    $diagnosis_id = $koneksi->insert_id;
    
    // Simpan ke session
    $_SESSION['diagnosis_id'] = $diagnosis_id;
    $_SESSION['nomor_diagnosis'] = $nomor_diagnosis;
    
    // Redirect ke halaman hasil
    redirect(SITE_URL . 'hasil_diagnosis.php?id=' . $diagnosis_id);
    
} catch (Exception $e) {
    // Jika terjadi error, simpan pesan error dan redirect
    showAlert('Error: ' . $e->getMessage(), 'danger');
    redirect(SITE_URL . 'diagnosis.php');
}

?>
