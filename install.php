<?php
/**
 * INSTALLER DATABASE OTOMATIS
 * Untuk membuat database secara otomatis
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_diagnosis_domba');

// Fungsi untuk menjalankan query
function executeSQL($connection, $sql) {
    $queries = explode(';', $sql);
    $results = array();
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            if (!$connection->query($query)) {
                $results[] = array(
                    'status' => 'error',
                    'query' => substr($query, 0, 50) . '...',
                    'error' => $connection->error
                );
            } else {
                $results[] = array(
                    'status' => 'success',
                    'query' => substr($query, 0, 50) . '...'
                );
            }
        }
    }
    return $results;
}

// Cek apakah sudah di-install
$installed = false;
$connection = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($connection->connect_error) {
    $install_status = 'error_connect: ' . $connection->connect_error;
} else {
    // Cek apakah database sudah ada
    $result = $connection->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
    if ($result->num_rows > 0) {
        $installed = true;
    }
}

// Proses install jika belum
$install_messages = array();
if (!$installed && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['install'])) {
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($connection->connect_error) {
        $install_messages[] = array('status' => 'error', 'msg' => 'Gagal koneksi: ' . $connection->connect_error);
    } else {
        // Baca file SQL
        $sql_file = file_get_contents('setup_database.sql');
        
        // Jalankan SQL
        $results = executeSQL($connection, $sql_file);
        $install_messages = $results;
        
        // Check apakah berhasil
        $check = $connection->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
        if ($check->num_rows > 0) {
            $installed = true;
            $install_messages[] = array('status' => 'success', 'msg' => '✅ Database berhasil dibuat!');
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installer Database - Sistem Diagnosis Domba</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #2d5016 0%, #1a3009 100%);
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .installer-box {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 600px;
            margin: auto;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            color: #2d5016;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .logo p {
            color: #666;
            margin: 0;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .status-installed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .btn-install {
            background-color: #2d5016;
            border: none;
            font-weight: bold;
            padding: 12px 30px;
            font-size: 16px;
        }
        .btn-install:hover {
            background-color: #1a3009;
            color: white;
        }
        .message-box {
            margin-top: 20px;
            max-height: 300px;
            overflow-y: auto;
        }
        .message-item {
            padding: 10px;
            margin: 5px 0;
            border-left: 4px solid #ccc;
            background-color: #f9f9f9;
            font-size: 13px;
            font-family: monospace;
        }
        .message-success {
            border-left-color: #28a745;
            background-color: #d4edda;
            color: #155724;
        }
        .message-error {
            border-left-color: #dc3545;
            background-color: #f8d7da;
            color: #721c24;
        }
        .next-steps {
            background-color: #e7f3ff;
            border: 2px solid #2d5016;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .next-steps h5 {
            color: #2d5016;
            margin-bottom: 15px;
        }
        .next-steps ol {
            margin-bottom: 0;
        }
        .next-steps li {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="installer-box">
        <!-- Logo -->
        <div class="logo">
            <h1>🐑 Diagnosis Domba</h1>
            <p>Sistem Diagnosis Penyakit Domba - Fuzzy Mamdani</p>
        </div>

        <!-- Status -->
        <div style="text-align: center;">
            <?php if ($installed): ?>
                <span class="status-badge status-installed">✅ DATABASE SUDAH TERINSTALL</span>
            <?php else: ?>
                <span class="status-badge status-pending">⏳ DATABASE BELUM TERINSTALL</span>
            <?php endif; ?>
        </div>

        <!-- Informasi Database -->
        <div class="alert alert-info mb-4">
            <strong>Informasi Database:</strong><br>
            Host: <code><?php echo DB_HOST; ?></code><br>
            User: <code><?php echo DB_USER; ?></code><br>
            Database: <code><?php echo DB_NAME; ?></code>
        </div>

        <!-- Tombol Install -->
        <?php if (!$installed): ?>
            <form method="POST" action="">
                <button type="submit" name="install" class="btn btn-install btn-lg w-100 text-white">
                    <i class="bi bi-download"></i> IMPORT DATABASE SEKARANG
                </button>
            </form>
        <?php else: ?>
            <a href="index.php" class="btn btn-success btn-lg w-100">
                ✅ Lanjut ke Website
            </a>
        <?php endif; ?>

        <!-- Messages -->
        <?php if (!empty($install_messages)): ?>
            <div class="message-box">
                <?php foreach ($install_messages as $msg): ?>
                    <div class="message-item message-<?php echo $msg['status']; ?>">
                        <?php if (isset($msg['msg'])): ?>
                            <?php echo htmlspecialchars($msg['msg']); ?>
                        <?php else: ?>
                            [<?php echo strtoupper($msg['status']); ?>] <?php echo htmlspecialchars($msg['query']); ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Next Steps -->
        <?php if ($installed): ?>
            <div class="next-steps">
                <h5>📋 Langkah Selanjutnya:</h5>
                <ol>
                    <li>Buka halaman utama: <a href="index.php">Klik di sini</a></li>
                    <li>Coba fitur Diagnosis di menu</li>
                    <li>Login Admin: username=<code>admin</code>, password=<code>admin123</code></li>
                    <li>Kelola data gejala, penyakit, dan rules</li>
                </ol>
                <p style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #2d5016;">
                    <strong>⚠️ PENTING:</strong> Segera ubah password admin dari "admin123" ke password yang aman!
                </p>
            </div>
        <?php endif; ?>

        <!-- Footer -->
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;">
            <p>Sistem Diagnosis Penyakit Domba menggunakan Algoritma Fuzzy Mamdani<br>
            Garum Farm © 2024</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
