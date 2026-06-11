<?php
/**
 * Halaman Hasil Diagnosis - Menampilkan Hasil Analisis Fuzzy Mamdani
 */
require_once 'config/koneksi.php';
$page_title = 'Hasil Diagnosis';
include 'includes/header.php';

// Validasi parameter ID
$diagnosis_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($diagnosis_id <= 0) {
    redirect(SITE_URL . 'diagnosis.php');
}

// Ambil data diagnosis dari database
$query = "SELECT hd.*, p.nama_penyakit, p.deskripsi as deskripsi_penyakit
          FROM hasil_diagnosis hd
          LEFT JOIN penyakit p ON hd.penyakit_id = p.id
          WHERE hd.id = $diagnosis_id";

$result = $koneksi->query($query);
if (!$result || $result->num_rows == 0) {
    redirect(SITE_URL . 'diagnosis.php');
}

$diagnosis = $result->fetch_assoc();

// Parse JSON data
$input_gejala = json_decode($diagnosis['gejala_input'], true);
$hasil_fuzzifikasi = json_decode($diagnosis['hasil_fuzzifikasi'], true);
$hasil_inferensi = json_decode($diagnosis['hasil_inferensi'], true);
$nilai_centroid = json_decode($diagnosis['nilai_centroid'], true);

// Ambil semua penyakit untuk chart comparison
$penyakit_query = "SELECT * FROM penyakit ORDER BY id";
$penyakit_result = $koneksi->query($penyakit_query);
$semua_penyakit = array();
while ($row = $penyakit_result->fetch_assoc()) {
    $semua_penyakit[] = $row;
}

// Siapkan daftar penyakit kandidat berurutan berdasarkan nilai inferensi
$inference_map = array();
if ($hasil_inferensi) {
    foreach ($hasil_inferensi as $item) {
        $inference_map[$item['penyakit_id']] = $item;
    }
}

$combined_list = array();
foreach ($semua_penyakit as $penyakit) {
    $penyakit_id = $penyakit['id'];
    if (isset($inference_map[$penyakit_id])) {
        $combined_list[] = $inference_map[$penyakit_id];
    } else {
        $combined_list[] = [
            'penyakit_id' => $penyakit_id,
            'penyakit_nama' => $penyakit['nama_penyakit'],
            'rule_strength' => 0,
        ];
    }
}
usort($combined_list, function ($a, $b) {
    return $b['rule_strength'] <=> $a['rule_strength'];
});

$top_candidates = array_slice($combined_list, 0, 3);
?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-gradient text-white">
    <div class="container">
        <div class="row align-items-center py-3">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Hasil Diagnosis</h1>
                <p class="lead">Nomor Diagnosis: <strong><?php echo $diagnosis['nomor_diagnosis']; ?></strong></p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="py-5 bg-white">
    <div class="container">
        <!-- Hasil Utama -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="card card-custom border-0 shadow-lg mb-4" data-aos="zoom-in">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="mb-3" style="font-size: 4rem; color: #2d5016;">
                                <i class="bi bi-list-check"></i>
                            </div>
                            <h3 class="mb-2">Penyakit Teratas</h3>
                            <h2 class="text-success fw-bold mb-3">
                                <?php echo htmlspecialchars($diagnosis['nama_penyakit']); ?>
                            </h2>
                            <p class="text-muted mb-0">
                                Hasil utama ini menunjukkan penyakit dengan nilai inferensi tertinggi. Selain itu, sistem juga mengidentifikasi kemungkinan penyakit lain yang dapat dibandingkan di bawah.
                            </p>
                        </div>
                        
                        <?php if (count($top_candidates) > 1): ?>
                        <div class="mb-4">
                            <h6 class="mb-3">Top 3 Kemungkinan Penyakit</h6>
                            <div class="list-group mb-3">
                                <?php foreach ($top_candidates as $index => $candidate): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <div>
                                        <strong><?php echo ($index + 1) . '. ' . htmlspecialchars($candidate['penyakit_nama']); ?></strong>
                                        <div class="text-muted small">Rule strength: <?php echo round($candidate['rule_strength'], 3); ?></div>
                                    </div>
                                    <span class="badge bg-secondary rounded-pill">
                                        <?php echo round($candidate['rule_strength'] * 100, 2); ?>%
                                    </span>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <?php $other_candidates = array_slice($combined_list, 1); ?>
                            <?php if (!empty($other_candidates)): ?>
                            <h6 class="mb-3">Kemungkinan Penyakit Lain</h6>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($other_candidates as $candidate): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <?php echo htmlspecialchars($candidate['penyakit_nama']); ?>
                                    <span class="badge bg-light text-dark rounded-pill border">
                                        <?php echo round($candidate['rule_strength'] * 100, 2); ?>%
                                    </span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>

                            <p class="text-muted small mt-2 mb-0">
                                Persentase menunjukkan kekuatan inferensi fuzzy untuk masing-masing penyakit. Nilai ini dapat digunakan sebagai urutan kemungkinan diagnosis.
                            </p>
                        </div>
                        <?php endif; ?>

                        <!-- Persentase Kepercayaan -->
                        <div class="mb-4">
                            <h5 class="mb-3">Tingkat Kepercayaan Diagnosis</h5>
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: <?php echo $diagnosis['persentase_kemungkinan']; ?>%" 
                                     aria-valuenow="<?php echo $diagnosis['persentase_kemungkinan']; ?>" 
                                     aria-valuemin="0" aria-valuemax="100">
                                    <strong><?php echo round($diagnosis['persentase_kemungkinan'], 2); ?>%</strong>
                                </div>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                Akurasi diagnosis berdasarkan algoritma Fuzzy Mamdani
                            </small>
                        </div>

                        <!-- Info Penyakit -->
                        <div class="bg-light p-4 rounded mt-4">
                            <h5 class="mb-3">Deskripsi Penyakit</h5>
                            <p class="text-muted">
                                <?php echo htmlspecialchars($diagnosis['deskripsi_penyakit']); ?>
                            </p>
                        </div>
                    </div>
                </div>


                <!-- Saran Peternakan -->
                <div class="card card-custom border-0 shadow mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-header bg-gradient text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-lightbulb"></i> Saran Peternakan</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-muted" style="line-height: 2;">
                            <?php 
                            $saran = nl2br(htmlspecialchars($diagnosis['saran']));
                            echo $saran;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Kemungkinan Penyakit -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-12">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-header bg-light py-3 border-0">
                        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Kemungkinan Penyakit</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Penyakit</th>
                                        <th>Strength</th>
                                        <th>Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $rank = 1;
                                    foreach ($combined_list as $data):
                                        $percentage = round($data['rule_strength'] * 100, 2);
                                    ?>
                                    <tr<?php echo $data['penyakit_id'] == $diagnosis['penyakit_id'] ? ' class="table-success"' : ''; ?>>
                                        <td><?php echo $rank++; ?></td>
                                        <td><?php echo htmlspecialchars($data['penyakit_nama']); ?></td>
                                        <td><?php echo round($data['rule_strength'], 3); ?></td>
                                        <td><?php echo $percentage; ?>%</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small mb-0">
                            Daftar menunjukkan semua penyakit kandidat beserta persentase kemungkinannya berdasarkan kekuatan inferensi fuzzy.
                            Jika beberapa penyakit memiliki nilai tinggi, artikan sebagai urutan kemungkinan diagnosis.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visualisasi Data -->
        <div class="row mb-5">
            <!-- Pie Chart -->
            <div class="col-lg-6 mb-4" data-aos="zoom-in">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-header bg-light py-3 border-0">
                        <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Perbandingan Penyakit</h5>
                    </div>
                    <div class="card-body p-4">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Bar Chart Inferensi -->
            <div class="col-lg-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="card card-custom border-0 shadow h-100">
                    <div class="card-header bg-light py-3 border-0">
                        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Hasil Inferensi Fuzzy</h5>
                    </div>
                    <div class="card-body p-4">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Proses Fuzzy Mamdani -->
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card card-custom border-0 shadow" data-aos="fade-up">
                    <div class="card-header bg-gradient text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-diagram-3"></i> Detail Proses Fuzzy Mamdani</h5>
                    </div>
                    <div class="card-body p-4">
                        <ul class="nav nav-tabs mb-4" id="fuzzyTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="fuzzifikasi-tab" data-bs-toggle="tab" 
                                        data-bs-target="#fuzzifikasi" type="button" role="tab">
                                    <i class="bi bi-1-circle"></i> Fuzzifikasi
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="inferensi-tab" data-bs-toggle="tab" 
                                        data-bs-target="#inferensi" type="button" role="tab">
                                    <i class="bi bi-2-circle"></i> Inferensi
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="centroid-tab" data-bs-toggle="tab" 
                                        data-bs-target="#centroid" type="button" role="tab">
                                    <i class="bi bi-3-circle"></i> Centroid
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="fuzzyTabContent">
                            <!-- Fuzzifikasi Tab -->
                            <div class="tab-pane fade show active" id="fuzzifikasi" role="tabpanel">
                                <h6 class="mb-3">Hasil Fuzzifikasi - Derajat Keanggotaan</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Gejala</th>
                                                <th>Nilai Input</th>
                                                <th>Kategori Fuzzy</th>
                                                <th>Derajat Keanggotaan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($hasil_fuzzifikasi): foreach ($hasil_fuzzifikasi as $gejala => $fuzzy_values): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($gejala); ?></strong></td>
                                                <td>
                                                    <?php 
                                                    if (isset($input_gejala[$gejala])) {
                                                        $value = $input_gejala[$gejala];
                                                        echo is_numeric($value) ? round($value, 2) : htmlspecialchars($value);
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    foreach ($fuzzy_values as $kategori => $nilai) {
                                                        echo htmlspecialchars($kategori) . ' ';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    foreach ($fuzzy_values as $kategori => $nilai) {
                                                        echo round($nilai, 3) . ' ';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Inferensi Tab -->
                            <div class="tab-pane fade" id="inferensi" role="tabpanel">
                                <h6 class="mb-3">Hasil Inferensi - Rule Strength</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Penyakit</th>
                                                <th>Rule Strength</th>
                                                <th>Persentase</th>
                                                <th>Visualisasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($hasil_inferensi): foreach ($hasil_inferensi as $data): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($data['penyakit_nama']); ?></strong></td>
                                                <td><?php echo round($data['rule_strength'], 3); ?></td>
                                                <td><?php echo round($data['rule_strength'] * 100, 2); ?>%</td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar" role="progressbar" 
                                                             style="width: <?php echo round($data['rule_strength'] * 100, 2); ?>%">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Centroid Tab -->
                            <div class="tab-pane fade" id="centroid" role="tabpanel">
                                <h6 class="mb-3">Hasil Defuzzifikasi - Metode Centroid</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <h6>Nilai Centroid</h6>
                                                <p class="text-muted mb-0">
                                                    <?php echo round($nilai_centroid['centroid'], 2); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <h6>Total Strength</h6>
                                                <p class="text-muted mb-0">
                                                    <?php echo round($nilai_centroid['total_strength'], 3); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Action -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button class="btn btn-success" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print Hasil
                    </button>
                    <a href="diagnosis.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Diagnosis Baru
                    </a>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-house"></i> Kembali Ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Data untuk Chart
    <?php
    $penyakit_labels = array();
    $penyakit_values = array();
    $penyakit_colors = array();
    $color_palette = ['#2d5016', '#0dcaf0', '#ffc107', '#dc3545', '#6f42c1', '#198754', '#6610f2', '#fd7e14', '#0d6efd', '#20c997'];

    foreach ($combined_list as $index => $data) {
        $penyakit_labels[] = $data['penyakit_nama'];
        $penyakit_values[] = round($data['rule_strength'] * 100, 2);
        $penyakit_colors[] = $color_palette[$index % count($color_palette)];
    }
    ?>

    // Pie Chart
    const pieCtx = document.getElementById('pieChart');
    if (pieCtx) {
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($penyakit_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($penyakit_values); ?>,
                    backgroundColor: <?php echo json_encode($penyakit_colors); ?>,
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Bar Chart
    const barCtx = document.getElementById('barChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($penyakit_labels); ?>,
                datasets: [{
                    label: 'Rule Strength (%)',
                    data: <?php echo json_encode($penyakit_values); ?>,
                    backgroundColor: <?php echo json_encode($penyakit_colors); ?>,
                    borderColor: 'rgba(0,0,0,0.1)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'x',
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    }
</script>

<?php include 'includes/footer.php'; ?>
