<?php
/**
 * Halaman Gejala - Menampilkan daftar gejala penyakit domba
 */
require_once 'config/koneksi.php';
$page_title = 'Daftar Gejala';
include 'includes/header.php';

// Ambil data gejala dari database
$query = "SELECT * FROM gejala ORDER BY kode_gejala";
$result = $koneksi->query($query);
$gejala_list = array();
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $gejala_list[] = $row;
    }
}
?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-gradient text-white">
    <div class="container">
        <div class="row align-items-center py-3">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Daftar Gejala Penyakit Domba</h1>
                <p class="lead">Database lengkap gejala-gejala yang digunakan dalam sistem diagnosis</p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Search dan Filter -->
                <div class="card card-custom border-0 shadow mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" id="searchGejala" class="form-control" 
                                       placeholder="Cari gejala...">
                            </div>
                            <div class="col-md-6">
                                <select class="form-select" id="filterKategori">
                                    <option value="">Semua Kategori</option>
                                    <option value="Suhu">Suhu</option>
                                    <option value="Nafsu Makan">Nafsu Makan</option>
                                    <option value="Aktivitas">Aktivitas</option>
                                    <option value="Kondisi Bulu">Kondisi Bulu</option>
                                    <option value="Pencernaan">Pencernaan</option>
                                    <option value="Mulut">Mulut</option>
                                    <option value="Kulit">Kulit</option>
                                    <option value="Berat Badan">Berat Badan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Gejala -->
                <div class="card card-custom border-0 shadow" data-aos="fade-up">
                    <div class="card-header bg-gradient text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-list-check"></i> Data Gejala</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="tabelGejala">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Kode</th>
                                        <th>Nama Gejala</th>
                                        <th>Kategori</th>
                                        <th>Deskripsi</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if (!empty($gejala_list)): 
                                        foreach ($gejala_list as $gejala): 
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge bg-success"><?php echo $gejala['kode_gejala']; ?></span>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($gejala['nama_gejala']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($gejala['kategori']); ?></span>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?php echo htmlspecialchars(substr($gejala['deskripsi'], 0, 50)); ?>...</small>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                                    data-bs-target="#detailGejalaModal" 
                                                    onclick="showDetailGejala(<?php echo htmlspecialchars(json_encode($gejala)); ?>)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php 
                                        endforeach;
                                    else: 
                                    ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data gejala</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mt-5">
                    <div class="col-md-3 mb-4" data-aos="zoom-in">
                        <div class="card card-custom border-0 shadow text-center">
                            <div class="card-body p-4">
                                <div class="text-success mb-2" style="font-size: 2rem;">
                                    <i class="bi bi-list-check"></i>
                                </div>
                                <h5 class="card-title">Total Gejala</h5>
                                <h3 class="text-success fw-bold"><?php echo count($gejala_list); ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="100">
                        <div class="card card-custom border-0 shadow text-center">
                            <div class="card-body p-4">
                                <div class="text-info mb-2" style="font-size: 2rem;">
                                    <i class="bi bi-bookmark"></i>
                                </div>
                                <h5 class="card-title">Kategori</h5>
                                <h3 class="text-info fw-bold">8</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="200">
                        <div class="card card-custom border-0 shadow text-center">
                            <div class="card-body p-4">
                                <div class="text-warning mb-2" style="font-size: 2rem;">
                                    <i class="bi bi-virus2"></i>
                                </div>
                                <h5 class="card-title">Penyakit</h5>
                                <h3 class="text-warning fw-bold">5</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <div class="card card-custom border-0 shadow text-center">
                            <div class="card-body p-4">
                                <div class="text-danger mb-2" style="font-size: 2rem;">
                                    <i class="bi bi-file-text"></i>
                                </div>
                                <h5 class="card-title">Rule</h5>
                                <h3 class="text-danger fw-bold">5</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Detail Gejala Modal -->
<div class="modal fade" id="detailGejalaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-gradient text-white border-0">
                <h5 class="modal-title">Detail Gejala</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="detailContent"></div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi menampilkan detail gejala
    function showDetailGejala(gejala) {
        const html = `
            <div class="mb-3">
                <label class="form-label fw-bold">Kode Gejala</label>
                <p class="text-muted">${gejala.kode_gejala}</p>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Gejala</label>
                <p class="text-muted">${gejala.nama_gejala}</p>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Kategori</label>
                <p class="text-muted"><span class="badge bg-info">${gejala.kategori}</span></p>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <p class="text-muted">${gejala.deskripsi}</p>
            </div>
            <div class="row">
                <div class="col-6">
                    <label class="form-label fw-bold">Nilai Fuzzy Rendah</label>
                    <p class="text-muted">${gejala.nilai_fuzzy_rendah}</p>
                </div>
                <div class="col-6">
                    <label class="form-label fw-bold">Nilai Fuzzy Sedang</label>
                    <p class="text-muted">${gejala.nilai_fuzzy_sedang}</p>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nilai Fuzzy Tinggi</label>
                <p class="text-muted">${gejala.nilai_fuzzy_tinggi}</p>
            </div>
        `;
        document.getElementById('detailContent').innerHTML = html;
    }

    // Search gejala
    document.getElementById('searchGejala').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelGejala tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Filter kategori
    document.getElementById('filterKategori').addEventListener('change', function() {
        const filterTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelGejala tbody tr');
        
        rows.forEach(row => {
            if (filterTerm === '') {
                row.style.display = '';
            } else {
                const kategoriCell = row.cells[2].textContent.toLowerCase();
                row.style.display = kategoriCell.includes(filterTerm) ? '' : 'none';
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
