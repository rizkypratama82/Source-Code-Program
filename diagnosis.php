<?php
/**
 * Halaman Diagnosis - Form Input Gejala
 */
require_once 'config/koneksi.php';
$page_title = 'Mulai Diagnosis';
include 'includes/header.php';

// Ambil daftar gejala dari database
$query = "SELECT * FROM gejala ORDER BY kode_gejala";
$result = $koneksi->query($query);
$gejala_options = array();
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $gejala_options[] = $row;
    }
}
?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-gradient text-white">
    <div class="container">
        <div class="row align-items-center py-3">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Mulai Diagnosis</h1>
                <p class="lead">Silakan isi gejala-gejala yang diamati pada domba Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Informasi -->
                <div class="alert alert-info border-0 mb-4" data-aos="fade-up">
                    <i class="bi bi-info-circle-fill"></i>
                    <strong>Petunjuk:</strong> Silakan isi parameter kesehatan domba dengan teliti. Semakin akurat data yang Anda 
                    masukkan, semakin akurat hasil diagnosis yang diperoleh.
                </div>

                <!-- Form Diagnosis -->
                <div class="card card-custom border-0 shadow" data-aos="fade-up">
                    <div class="card-header bg-gradient text-white py-4">
                        <h5 class="mb-0"><i class="bi bi-stethoscope"></i> Form Diagnosis Penyakit Domba</h5>
                    </div>
                    <div class="card-body p-4">
                        <form id="formDiagnosis" method="POST" action="proses_diagnosis.php">
                            <!-- Suhu Tubuh -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-thermometer-high"></i> Suhu Tubuh (°C)
                                </label>
                                <div class="row align-items-center">
                                    <div class="col">
                                        <input type="range" id="suhuInput" name="suhu_tubuh" class="form-range" 
                                               min="35" max="44" step="0.5" value="39.5">
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-success fs-6" id="suhuValue">39.5°C</span>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-2">Normal: 37-39.5°C | Demam: > 40°C</small>
                            </div>

                            <!-- Nafsu Makan -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-cup"></i> Nafsu Makan (%)
                                </label>
                                <div class="row align-items-center">
                                    <div class="col">
                                        <input type="range" id="nafsuInput" name="nafsu_makan" class="form-range" 
                                               min="0" max="100" step="5" value="80">
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-info fs-6" id="nafsuValue">80%</span>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-2">Normal: > 70% | Menurun: < 40%</small>
                            </div>

                            <!-- Aktivitas -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-activity"></i> Aktivitas Gerakan (%)
                                </label>
                                <div class="row align-items-center">
                                    <div class="col">
                                        <input type="range" id="aktivitasInput" name="aktivitas" class="form-range" 
                                               min="0" max="100" step="5" value="80">
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-warning fs-6" id="aktivitasValue">80%</span>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-2">Normal: > 70% | Lemah: < 40%</small>
                            </div>

                            <!-- Kondisi Bulu -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-droplet"></i> Kondisi Bulu
                                </label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="kondisi_bulu" id="buluBaik" value="baik" checked>
                                    <label class="btn btn-outline-success" for="buluBaik">
                                        <i class="bi bi-check-circle"></i> Baik
                                    </label>

                                    <input type="radio" class="btn-check" name="kondisi_bulu" id="buluSedang" value="sedang">
                                    <label class="btn btn-outline-warning" for="buluSedang">
                                        <i class="bi bi-exclamation-circle"></i> Sedang
                                    </label>

                                    <input type="radio" class="btn-check" name="kondisi_bulu" id="buluBuruk" value="buruk">
                                    <label class="btn btn-outline-danger" for="buluBuruk">
                                        <i class="bi bi-x-circle"></i> Buruk
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-2">Pilih kondisi bulu domba Anda</small>
                            </div>

                            <!-- Kondisi Feses -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-circle-fill"></i> Kondisi Feses (Kotoran)
                                </label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="kondisi_feses" id="fesesNormal" value="normal" checked>
                                    <label class="btn btn-outline-success" for="fesesNormal">
                                        <i class="bi bi-check-circle"></i> Normal
                                    </label>

                                    <input type="radio" class="btn-check" name="kondisi_feses" id="fesesLembek" value="lembek">
                                    <label class="btn btn-outline-warning" for="fesesLembek">
                                        <i class="bi bi-exclamation-circle"></i> Lembek
                                    </label>

                                    <input type="radio" class="btn-check" name="kondisi_feses" id="fesesCair" value="cair">
                                    <label class="btn btn-outline-danger" for="fesesCair">
                                        <i class="bi bi-x-circle"></i> Cair
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-2">Pilih kondisi kotoran domba Anda</small>
                            </div>

                            <!-- Berat Badan -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-speedometer2"></i> Tren Berat Badan
                                </label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="berat_badan" id="beratNaik" value="naik" checked>
                                    <label class="btn btn-outline-success" for="beratNaik">
                                        <i class="bi bi-graph-up"></i> Naik
                                    </label>

                                    <input type="radio" class="btn-check" name="berat_badan" id="beratStabil" value="stabil">
                                    <label class="btn btn-outline-warning" for="beratStabil">
                                        <i class="bi bi-graph"></i> Stabil
                                    </label>

                                    <input type="radio" class="btn-check" name="berat_badan" id="beratTurun" value="turun">
                                    <label class="btn btn-outline-danger" for="beratTurun">
                                        <i class="bi bi-graph-down"></i> Turun
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-2">Pilih tren berat badan domba dalam beberapa hari terakhir</small>
                            </div>

                            <!-- Gejala Tambahan (Checkboxes) -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-list-check"></i> Gejala Tambahan
                                </label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="gejala_tambahan[]" 
                                           id="lukaMultut" value="luka_mulut">
                                    <label class="form-check-label" for="lukaMultut">
                                        <i class="bi bi-exclamation"></i> Luka pada mulut
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="gejala_tambahan[]" 
                                           id="menggaruk" value="menggaruk">
                                    <label class="form-check-label" for="menggaruk">
                                        <i class="bi bi-exclamation"></i> Domba sering menggaruk tubuh
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-2">Centang gejala tambahan yang Anda amati (opsional)</small>
                            </div>

                            <!-- Tombol Submit -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                                <button type="reset" class="btn btn-secondary btn-lg">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-success btn-lg btn-custom">
                                    <i class="bi bi-play-circle"></i> Proses Diagnosis
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Instruksi -->
                <div class="card card-custom border-0 shadow mt-4" data-aos="fade-up">
                    <div class="card-header bg-light border-0 py-3">
                        <h5 class="mb-0"><i class="bi bi-book"></i> Instruksi Pengisian Form</h5>
                    </div>
                    <div class="card-body p-4">
                        <ol class="small text-muted">
                            <li class="mb-2">Suhu tubuh normal domba adalah 37-39.5°C. Gunakan termometer untuk pengukuran akurat.</li>
                            <li class="mb-2">Nafsu makan diukur dari persentase pakan yang dikonsumsi dibanding target normal.</li>
                            <li class="mb-2">Aktivitas diukur dari tingkat gerakan dan kewaspadaan domba dalam persentase.</li>
                            <li class="mb-2">Kondisi bulu mencerminkan kualitas dan kilau bulu domba.</li>
                            <li class="mb-2">Kondisi feses penting untuk mendeteksi gangguan pencernaan.</li>
                            <li class="mb-2">Klik "Proses Diagnosis" untuk mendapatkan hasil analisis Fuzzy Mamdani.</li>
                            <li class="mb-2">Hasil akan ditampilkan dengan visualisasi lengkap dan rekomendasi penanganan.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Update nilai suhu secara real-time
    document.getElementById('suhuInput').addEventListener('input', function() {
        document.getElementById('suhuValue').textContent = this.value + '°C';
    });

    // Update nilai nafsu makan secara real-time
    document.getElementById('nafsuInput').addEventListener('input', function() {
        document.getElementById('nafsuValue').textContent = this.value + '%';
    });

    // Update nilai aktivitas secara real-time
    document.getElementById('aktivitasInput').addEventListener('input', function() {
        document.getElementById('aktivitasValue').textContent = this.value + '%';
    });

    // Validasi form sebelum submit
    document.getElementById('formDiagnosis').addEventListener('submit', function(e) {
        // Bisa tambahkan validasi khusus di sini jika diperlukan
        console.log('Form diagnosis siap diproses');
    });
</script>

<?php include 'includes/footer.php'; ?>
