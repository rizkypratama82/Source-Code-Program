<?php
/**
 * Halaman Utama - Index
 * Menampilkan pengenalan sistem dan langkah diagnosis
 */
require_once 'config/koneksi.php';
$page_title = 'Beranda';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-gradient text-white position-relative overflow-hidden">
    <div class="container-fluid position-relative" style="z-index: 2;">
        <div class="container">
            <div class="row align-items-center py-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="bi bi-herd text-success"></i> Diagnosis Penyakit Domba
                    </h1>
                    <p class="lead mb-3 text-light">
                        Aplikasi Diagnosis Berbasis Algoritma Fuzzy Mamdani untuk Deteksi Penyakit Domba di Garum Farm
                    </p>
                    <p class="text-light mb-4 fs-5">
                        Teknologi kecerdasan buatan untuk membantu identifikasi penyakit pada domba dengan akurasi tinggi.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="diagnosis.php" class="btn btn-lg btn-success btn-custom">
                            <i class="bi bi-play-circle"></i> Mulai Diagnosis
                        </a>
                        <a href="tentang.php" class="btn btn-lg btn-outline-light">
                            <i class="bi bi-info-circle"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="card card-custom border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <i class="bi bi-herd" style="font-size: 5rem; color: #2d5016;"></i>
                            </div>
                            <h5 class="card-title text-center mb-3">Garum Farm</h5>
                            <p class="card-text text-muted">
                                Garum Farm adalah peternakan domba modern yang menggunakan teknologi terkini untuk meningkatkan kesehatan dan produktivitas ternak.
                            </p>
                            <div class="d-flex justify-content-around text-center mt-4">
                                <div>
                                    <h6 class="text-success fw-bold">500+</h6>
                                    <small class="text-muted">Populasi Domba</small>
                                </div>
                                <div>
                                    <h6 class="text-success fw-bold">99%</h6>
                                    <small class="text-muted">Akurasi Diagnosis</small>
                                </div>
                                <div>
                                    <h6 class="text-success fw-bold">24/7</h6>
                                    <small class="text-muted">Layanan Tersedia</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="position-absolute top-0 end-0 w-50 h-100 bg-opacity-10" style="background: url('assets/images/pattern.svg'); z-index: 1;"></div>
</section>

<!-- Tentang Fuzzy Mamdani -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" data-aos="zoom-in">
            <i class="bi bi-cpu"></i> Apa Itu Fuzzy Mamdani?
        </h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card card-custom border-0 shadow">
                    <div class="card-body p-4">
                        <p class="mb-3" data-aos="fade-up">
                            <strong>Fuzzy Mamdani</strong> adalah salah satu metode sistem inferensi fuzzy yang diperkenalkan oleh Ebrahim Mamdani. 
                            Metode ini menggunakan logika fuzzy untuk menangani ketidakpastian dalam pengambilan keputusan.
                        </p>
                        <p class="mb-3" data-aos="fade-up" data-aos-delay="100">
                            Dalam konteks diagnosis penyakit domba, Fuzzy Mamdani membantu mengidentifikasi penyakit berdasarkan gejala-gejala 
                            yang diamati dengan memberikan nilai kepercayaan atau derajat keanggotaan terhadap setiap kemungkinan penyakit.
                        </p>
                        <h5 class="mt-4 mb-3">Keunggulan Fuzzy Mamdani:</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Dapat menangani data yang tidak pasti dan samar</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Mudah dipahami dan diimplementasikan</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Hasil diagnosis yang akurat dan dapat dipercaya</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Dapat dikombinasikan dengan pengetahuan pakar</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proses Diagnosis -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" data-aos="zoom-in">
            <i class="bi bi-diagram-3"></i> Proses Diagnosis Sistem
        </h2>
        <div class="row">
            <div class="col-lg-12">
                <div class="process-timeline">
                    <div class="row text-center">
                        <!-- Tahap 1 -->
                        <div class="col-md-2 mb-4" data-aos="fade-up">
                            <div class="process-step">
                                <div class="process-circle bg-success text-white">
                                    <i class="bi bi-1-circle-fill" style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="mt-3 mb-2">Input Gejala</h5>
                                <p class="small text-muted">Pengguna memasukkan gejala yang diamati pada domba</p>
                            </div>
                        </div>

                        <!-- Arrow -->
                        <div class="col-md-1 d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-arrow-right text-muted" style="font-size: 2rem;"></i>
                        </div>

                        <!-- Tahap 2 -->
                        <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="process-step">
                                <div class="process-circle bg-info text-white">
                                    <i class="bi bi-2-circle-fill" style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="mt-3 mb-2">Fuzzifikasi</h5>
                                <p class="small text-muted">Konversi nilai input ke fuzzy set</p>
                            </div>
                        </div>

                        <!-- Arrow -->
                        <div class="col-md-1 d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-arrow-right text-muted" style="font-size: 2rem;"></i>
                        </div>

                        <!-- Tahap 3 -->
                        <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="process-step">
                                <div class="process-circle bg-warning text-white">
                                    <i class="bi bi-3-circle-fill" style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="mt-3 mb-2">Inferensi</h5>
                                <p class="small text-muted">Aplikasi rule fuzzy untuk mendapat hasil</p>
                            </div>
                        </div>

                        <!-- Arrow -->
                        <div class="col-md-1 d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-arrow-right text-muted" style="font-size: 2rem;"></i>
                        </div>

                        <!-- Tahap 4 -->
                        <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="process-step">
                                <div class="process-circle bg-danger text-white">
                                    <i class="bi bi-4-circle-fill" style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="mt-3 mb-2">Defuzzifikasi</h5>
                                <p class="small text-muted">Konversi hasil fuzzy ke nilai nyata (Centroid)</p>
                            </div>
                        </div>

                        <!-- Arrow -->
                        <div class="col-md-1 d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-arrow-right text-muted" style="font-size: 2rem;"></i>
                        </div>

                        <!-- Tahap 5 -->
                        <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="process-step">
                                <div class="process-circle bg-primary text-white">
                                    <i class="bi bi-5-circle-fill" style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="mt-3 mb-2">Hasil Diagnosis</h5>
                                <p class="small text-muted">Penyakit dominan & solusi penanganan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur-Fitur -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" data-aos="zoom-in">
            <i class="bi bi-star-fill text-warning"></i> Fitur Unggulan
        </h2>
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4" data-aos="zoom-in">
                <div class="card card-custom border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-success text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-lightning-fill" style="font-size: 1.5rem;"></i>
                        </div>
                        <h5 class="card-title">Cepat & Akurat</h5>
                        <p class="card-text text-muted small">Proses diagnosis yang cepat dengan akurasi tinggi</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="card card-custom border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-info text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-phone" style="font-size: 1.5rem;"></i>
                        </div>
                        <h5 class="card-title">Mobile Friendly</h5>
                        <p class="card-text text-muted small">Dapat diakses dari berbagai perangkat</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="card card-custom border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-warning text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-shield-check" style="font-size: 1.5rem;"></i>
                        </div>
                        <h5 class="card-title">Keamanan Terjaga</h5>
                        <p class="card-text text-muted small">Data pengguna tersimpan dengan aman</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="card card-custom border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-danger text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-bar-chart" style="font-size: 1.5rem;"></i>
                        </div>
                        <h5 class="card-title">Laporan Lengkap</h5>
                        <p class="card-text text-muted small">Hasil diagnosis dengan visualisasi lengkap</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-gradient text-white">
    <div class="container text-center" data-aos="zoom-in">
        <h2 class="mb-3 fw-bold">Siap Melakukan Diagnosis?</h2>
        <p class="lead mb-4">Dapatkan diagnosis penyakit domba Anda sekarang dengan teknologi Fuzzy Mamdani</p>
        <a href="diagnosis.php" class="btn btn-lg btn-light btn-custom">
            <i class="bi bi-stethoscope"></i> Mulai Diagnosis Sekarang
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
