<?php
/**
 * Halaman Login Admin
 */
require_once 'config/koneksi.php';

// Jika sudah login, redirect ke dashboard
if (sudahLogin()) {
    redirect(SITE_URL . 'admin/dashboard.php');
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? sanitizeInput($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($username) || empty($password)) {
        showAlert('Username dan password harus diisi', 'warning');
    } else {
        // Cek di database
        $query = "SELECT * FROM admin WHERE username = '" . escapeSql($username) . "'";
        $result = $koneksi->query($query);
        
        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            
            // Verifikasi password
            if (password_verify($password, $admin['password']) || $password === $admin['password']) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama_lengkap'];
                
                showAlert('Login berhasil! Selamat datang ' . $admin['nama_lengkap'], 'success');
                redirect(SITE_URL . 'admin/dashboard.php');
            } else {
                showAlert('Password salah', 'danger');
            }
        } else {
            showAlert('Username tidak ditemukan', 'danger');
        }
    }
}

$page_title = 'Login Admin';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-gradient text-white">
    <div class="container">
        <div class="row align-items-center py-3">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Area Admin</h1>
                <p class="lead">Login untuk mengakses panel administrasi</p>
            </div>
        </div>
    </div>
</section>

<!-- Login Form -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-5 mx-auto">
                <div class="card card-custom border-0 shadow-lg" data-aos="zoom-in">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div style="font-size: 3rem; color: #2d5016;" class="mb-3">
                                <i class="bi bi-lock"></i>
                            </div>
                            <h3 class="fw-bold">Login Admin</h3>
                            <p class="text-muted">Masukkan kredensial Anda</p>
                        </div>

                        <form method="POST">
                            <!-- Username -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" name="username" class="form-control border-start-0" 
                                           placeholder="Masukkan username" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control border-start-0" 
                                           placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        Ingat saya
                                    </label>
                                </div>
                            </div>

                            <!-- Login Button -->
                            <button type="submit" class="btn btn-success w-100 btn-lg btn-custom mb-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>

                            <!-- Link kembali -->
                            <div class="text-center">
                                <a href="<?php echo SITE_URL; ?>" class="text-decoration-none">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                                </a>
                            </div>
                        </form>

                        <!-- Demo Credentials -->
                        <div class="alert alert-info mt-4 mb-0 small">
                            <i class="bi bi-info-circle"></i>
                            <strong>Demo Akun:</strong><br>
                            Username: <code>admin</code><br>
                            Password: <code>admin123</code>
                        </div>
                    </div>
                </div>

                <!-- Fitur Admin -->
                <div class="card card-custom border-0 shadow mt-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <h6 class="card-title mb-3">Fitur Admin Panel:</h6>
                        <ul class="small text-muted">
                            <li><i class="bi bi-check"></i> Kelola Data Gejala</li>
                            <li><i class="bi bi-check"></i> Kelola Data Penyakit</li>
                            <li><i class="bi bi-check"></i> Kelola Rule Fuzzy</li>
                            <li><i class="bi bi-check"></i> Lihat Hasil Diagnosis</li>
                            <li><i class="bi bi-check"></i> Statistik Diagnosis</li>
                            <li><i class="bi bi-check"></i> Export Data</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
