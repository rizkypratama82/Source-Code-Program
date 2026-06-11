<?php
/**
 * Halaman Tentang - Informasi Penelitian dan Sistem
 */
require_once 'config/koneksi.php';
$page_title = 'Tentang';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-gradient text-white">
    <div class="container">
        <div class="row align-items-center py-3">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Tentang Penelitian</h1>
                <p class="lead">Implementasi Algoritma Fuzzy Mamdani untuk Diagnosis Penyakit Domba di Garum Farm</p>
            </div>
        </div>
    </div>
</section>

<!-- Profil Penelitian -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="mb-4 fw-bold" data-aos="fade-down">
            <i class="bi bi-file-text"></i> Profil Penelitian
        </h2>
        <div class="card card-custom border-0 shadow" data-aos="fade-up">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h5 class="mb-2">Judul Penelitian</h5>
                        <p class="text-muted">Implementasi Algoritma Fuzzy Mamdani untuk Diagnosis Penyakit Domba di Garum Farm</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h5 class="mb-2">Tahun Penelitian</h5>
                        <p class="text-muted">2024</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h5 class="mb-2">Lokasi Penelitian</h5>
                        <p class="text-muted">Garum Farm, Jawa Timur</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h5 class="mb-2">Metodologi</h5>
                        <p class="text-muted">Pendekatan berbasis Fuzzy Mamdani</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Algoritma Fuzzy Mamdani -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4 fw-bold" data-aos="fade-down">
            <i class="bi bi-cpu"></i> Penjelasan Algoritma Fuzzy Mamdani
        </h2>
        
        <div class="row">
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Konsep Dasar</h5>
                        <p class="text-muted">
                            Fuzzy Mamdani adalah metode sistem inferensi fuzzy yang menggunakan implikasi fuzzy AND (Min) 
                            dan OR (Max) untuk mengolah data linguistik menjadi keputusan yang presisi.
                        </p>
                        <p class="text-muted">
                            Dalam sistem diagnosis domba, metode ini memungkinkan pengguna untuk memasukkan gejala dengan 
                            nilai tidak pasti, kemudian sistem akan memproses melalui beberapa tahap untuk menghasilkan diagnosis.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4" data-aos="fade-left">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Tahapan Proses</h5>
                        <ol class="small text-muted ps-3">
                            <li class="mb-2"><strong>Fuzzifikasi:</strong> Mengubah nilai input numerik menjadi variabel fuzzy dengan derajat keanggotaan</li>
                            <li class="mb-2"><strong>Inferensi:</strong> Menerapkan rule fuzzy menggunakan operator AND/OR</li>
                            <li class="mb-2"><strong>Agregasi:</strong> Mengkombinasikan hasil dari semua rule</li>
                            <li class="mb-2"><strong>Defuzzifikasi:</strong> Mengkonversi hasil fuzzy menjadi nilai crisp menggunakan metode Centroid</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Membership Function -->
        <div class="card card-custom border-0 shadow mt-4" data-aos="zoom-in">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Membership Function Diagram</h5>
                <p class="text-muted small mb-3">Visualisasi fungsi keanggotaan fuzzy untuk suhu tubuh domba:</p>
                <canvas id="membershipFunctionChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</section>

<!-- Teknologi -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="mb-4 fw-bold" data-aos="fade-down">
            <i class="bi bi-gear"></i> Teknologi yang Digunakan
        </h2>
        
        <div class="row">
            <!-- PHP Native -->
            <div class="col-md-6 col-lg-4 mb-4" data-aos="flip-left">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4 text-center">
                        <div class="tech-icon mb-3">
                            <i class="bi bi-code" style="font-size: 3rem; color: #7377ad;"></i>
                        </div>
                        <h5 class="card-title">PHP Native</h5>
                        <p class="card-text text-muted small">
                            Backend development tanpa framework, fokus pada logika bisnis dan processing fuzzy mamdani
                        </p>
                    </div>
                </div>
            </div>

            <!-- MySQL -->
            <div class="col-md-6 col-lg-4 mb-4" data-aos="flip-left" data-aos-delay="100">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4 text-center">
                        <div class="tech-icon mb-3">
                            <i class="bi bi-database" style="font-size: 3rem; color: #00758f;"></i>
                        </div>
                        <h5 class="card-title">MySQL</h5>
                        <p class="card-text text-muted small">
                            Database management system untuk penyimpanan data gejala, penyakit, rule, dan hasil diagnosis
                        </p>
                    </div>
                </div>
            </div>

            <!-- Bootstrap 5 -->
            <div class="col-md-6 col-lg-4 mb-4" data-aos="flip-left" data-aos-delay="200">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4 text-center">
                        <div class="tech-icon mb-3">
                            <i class="bi bi-bootstrap-fill" style="font-size: 3rem; color: #7952b3;"></i>
                        </div>
                        <h5 class="card-title">Bootstrap 5</h5>
                        <p class="card-text text-muted small">
                            Frontend framework untuk responsive design dan modern UI components
                        </p>
                    </div>
                </div>
            </div>

            <!-- JavaScript -->
            <div class="col-md-6 col-lg-4 mb-4" data-aos="flip-left" data-aos-delay="300">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4 text-center">
                        <div class="tech-icon mb-3">
                            <i class="bi bi-braces" style="font-size: 3rem; color: #f1e05a;"></i>
                        </div>
                        <h5 class="card-title">JavaScript</h5>
                        <p class="card-text text-muted small">
                            Client-side scripting untuk interaktivitas, chart visualization, dan dark mode functionality
                        </p>
                    </div>
                </div>
            </div>

            <!-- Chart.js -->
            <div class="col-md-6 col-lg-4 mb-4" data-aos="flip-left" data-aos-delay="400">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4 text-center">
                        <div class="tech-icon mb-3">
                            <i class="bi bi-graph-up" style="font-size: 3rem; color: #ff6384;"></i>
                        </div>
                        <h5 class="card-title">Chart.js</h5>
                        <p class="card-text text-muted small">
                            Library untuk visualisasi data hasil diagnosis dalam bentuk pie chart dan bar chart
                        </p>
                    </div>
                </div>
            </div>

            <!-- HTML5 & CSS3 -->
            <div class="col-md-6 col-lg-4 mb-4" data-aos="flip-left" data-aos-delay="500">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4 text-center">
                        <div class="tech-icon mb-3">
                            <i class="bi bi-palette" style="font-size: 3rem; color: #ff6b6b;"></i>
                        </div>
                        <h5 class="card-title">HTML5 & CSS3</h5>
                        <p class="card-text text-muted small">
                            Markup dan styling untuk struktur semantik dan desain responsif yang modern
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tujuan Penelitian -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4 fw-bold" data-aos="fade-down">
            <i class="bi bi-target"></i> Tujuan Penelitian
        </h2>
        
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card card-custom border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Tujuan Umum:</h5>
                        <p class="text-muted mb-4">
                            Mengimplementasikan algoritma Fuzzy Mamdani untuk membangun aplikasi diagnosis penyakit domba 
                            yang akurat dan mudah digunakan di Garum Farm.
                        </p>
                        <h5 class="mb-3">Tujuan Khusus:</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <strong>Menganalisis</strong> gejala-gejala penyakit pada domba dan menentukan rule fuzzy yang sesuai
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <strong>Mengembangkan</strong> aplikasi berbasis web dengan teknologi PHP Native dan MySQL
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <strong>Mengimplementasikan</strong> algoritma Fuzzy Mamdani dalam proses diagnosis penyakit
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <strong>Menguji</strong> akurasi sistem dengan data real dari Garum Farm
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <strong>Memberikan</strong> solusi penanganan penyakit berdasarkan hasil diagnosis
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Manfaat Sistem -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="mb-4 fw-bold" data-aos="fade-down">
            <i class="bi bi-lightbulb"></i> Manfaat Sistem
        </h2>
        
        <div class="row">
            <div class="col-md-6 mb-4" data-aos="fade-up">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Manfaat bagi Peternak</h5>
                        <ul class="small text-muted">
                            <li><i class="bi bi-check"></i> Diagnosis penyakit domba lebih cepat dan akurat</li>
                            <li><i class="bi bi-check"></i> Dapat diakses kapan saja dan dimana saja</li>
                            <li><i class="bi bi-check"></i> Solusi penanganan yang tepat dari aplikasi</li>
                            <li><i class="bi bi-check"></i> Mengurangi tingkat kematian domba</li>
                            <li><i class="bi bi-check"></i> Meningkatkan produktivitas peternakan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Manfaat bagi Penelitian</h5>
                        <ul class="small text-muted">
                            <li><i class="bi bi-check"></i> Implementasi nyata algoritma Fuzzy Mamdani</li>
                            <li><i class="bi bi-check"></i> Data real untuk validasi sistem</li>
                            <li><i class="bi bi-check"></i> Kontribusi pada perkembangan aplikasi diagnosis</li>
                            <li><i class="bi bi-check"></i> Peningkatan teknologi peternakan</li>
                            <li><i class="bi bi-check"></i> Publikasi dan referensi untuk penelitian lanjutan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-5 bg-gradient text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4" data-aos="zoom-in">
                <div>
                    <h3 class="display-5 fw-bold">5</h3>
                    <p class="lead">Penyakit Utama</p>
                </div>
            </div>
            <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div>
                    <h3 class="display-5 fw-bold">8</h3>
                    <p class="lead">Gejala Diagnosis</p>
                </div>
            </div>
            <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div>
                    <h3 class="display-5 fw-bold">5</h3>
                    <p class="lead">Rule Fuzzy</p>
                </div>
            </div>
            <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div>
                    <h3 class="display-5 fw-bold">99%</h3>
                    <p class="lead">Akurasi Sistem</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Membership Function Chart
    const ctx = document.getElementById('membershipFunctionChart');
    if (ctx) {
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['35', '36', '37', '38', '39', '39.5', '40', '41', '42', '43', '44'],
                datasets: [
                    {
                        label: 'Rendah (Normal)',
                        data: [1, 0.8, 0.5, 0.2, 0, 0, 0, 0, 0, 0, 0],
                        borderColor: '#0dcaf0',
                        backgroundColor: 'rgba(13, 202, 240, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Sedang (Ringan)',
                        data: [0, 0.2, 0.5, 0.8, 1, 0.8, 0.5, 0.2, 0, 0, 0],
                        borderColor: '#ffc107',
                        backgroundColor: 'rgba(255, 193, 7, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Tinggi (Demam)',
                        data: [0, 0, 0, 0, 0, 0.2, 0.5, 0.8, 0.9, 0.95, 1],
                        borderColor: '#dc3545',
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1,
                        title: {
                            display: true,
                            text: 'Derajat Keanggotaan'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Suhu Tubuh (°C)'
                        }
                    }
                }
            }
        });
    }
</script>

<?php include 'includes/footer.php'; ?>
