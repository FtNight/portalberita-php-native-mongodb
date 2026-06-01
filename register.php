<?php
require 'config.php';

// If already logged in, redirect to home
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = sanitizeInput($_POST['nama_lengkap'] ?? '');
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = 'user'; // Hardcode role to 'user' for security - only regular users can self-register

    if (empty($nama_lengkap) || empty($username) || empty($password)) {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal harus 6 karakter.';
    } else {
        try {
            // Check if username already exists in MongoDB
            $existingUser = $usersCollection->findOne(['username' => $username]);
            
            if ($existingUser) {
                $error = 'Username sudah digunakan. Silakan pilih username lain.';
            } else {
                // Insert new user
                $result = $usersCollection->insertOne([
                    'nama_lengkap' => $nama_lengkap,
                    'username' => $username,
                    'password' => password_hash($password, PASSWORD_DEFAULT), // Cryptographically secure hash
                    'role' => $role,
                    'tanggal_dibuat' => getDateTime()
                ]);
                
                if ($result->getInsertedId()) {
                    $success = 'Pendaftaran berhasil! Mengalihkan ke halaman masuk...';
                    header("Refresh: 1.5; url=login.php");
                } else {
                    $error = 'Gagal menyimpan data pengguna baru.';
                }
            }
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Portal Berita Premium</title>
    <!-- Fonts and Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Premium Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        .register-card-container {
            min-height: calc(100vh - 260px);
            display: flex;
            padding: 40px 0;
        }
        .register-card {
            background-color: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow-premium);
            border: 1px solid var(--border-color);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
            margin: auto; /* Perfect centering without flex clipping on small screens */
        }
        .register-card-header {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 30px 25px;
            text-align: center;
            border-bottom: 4px solid var(--accent-red);
        }
        .register-card-body {
            padding: 40px 35px;
        }
    </style>
</head>
<body>
    <!-- Top Bar (Utility Bar) -->
    <div class="top-bar">
        <div class="container top-bar-content">
            <div class="top-bar-left">
                <span class="top-bar-welcome"><i class="fas fa-bullhorn text-warning me-1"></i> Portal Berita Terkini & Terpercaya</span>
                <span id="digitalClock" class="top-bar-time"></span>
            </div>
            <div class="top-bar-right">
                <div class="top-bar-social">
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-main">
        <div class="container">
            <div class="brand-wrapper">
                <button class="btn-accessibility" id="btnAccessibility" title="Pilihan Aksesibilitas">
                    <i class="fas fa-universal-access"></i>
                </button>
                <a class="navbar-brand-premium" href="index.php">
                    <span class="brand-title"><i class="fas fa-newspaper text-danger"></i> PORTAL BERITA</span>
                    <span class="brand-subtitle">Informasi Terkini Kita</span>
                </a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Beranda</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container register-card-container my-5">
        <div class="register-card animate-slide-up">
            <div class="register-card-header">
                <h4 class="fw-bold mb-1"><i class="fas fa-user-plus me-2 text-warning"></i> DAFTAR AKUN BARU</h4>
                <p class="small text-white-50 mb-0">Lengkapi data di bawah ini untuk membuat akun Anda</p>
            </div>
            
            <div class="register-card-body">
                <!-- Success / Error Alerts -->
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-lg small" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success rounded-lg small" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <!-- Nama Lengkap -->
                    <div class="form-group-premium mb-3">
                        <label for="nama_lengkap" class="form-label small fw-bold">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                            <input type="text" class="form-control form-control-premium border-start-0 ps-1" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda..." required>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="form-group-premium mb-3">
                        <label for="username" class="form-label small fw-bold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control form-control-premium border-start-0 ps-1" id="username" name="username" placeholder="Buat username unik..." required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group-premium mb-3">
                        <label for="password" class="form-label small fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control form-control-premium border-start-0 ps-1" id="password" name="password" placeholder="Minimal 6 karakter..." required>
                        </div>
                    </div>


                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-premium-solid w-100 py-2.5 mb-3 bg-danger border-danger">
                        Daftar Sekarang <i class="fas fa-user-plus ms-1"></i>
                    </button>

                    <div class="text-center small">
                        <span class="text-muted">Sudah punya akun? </span>
                        <a href="login.php" class="fw-bold text-danger">Masuk di Sini</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Off-Canvas Accessibility Settings Slider Panel -->
    <div class="accessibility-panel" id="accessibilityPanel">
        <div class="acc-panel-header">
            <h6><i class="fas fa-universal-access me-2"></i> Pengaturan Aksesibilitas</h6>
            <button class="acc-panel-close" id="accPanelClose"><i class="fas fa-times"></i></button>
        </div>
        <div class="acc-panel-body">
            <div class="acc-option-group">
                <div class="acc-option-label">Ukuran Teks</div>
                <div class="acc-buttons">
                    <button class="acc-btn" data-acc-size="small">Kecil</button>
                    <button class="acc-btn active" data-acc-size="medium">Sedang</button>
                    <button class="acc-btn" data-acc-size="large">Besar</button>
                </div>
            </div>
            <div class="acc-option-group">
                <div class="acc-option-label">Tema Kontras</div>
                <div class="acc-buttons">
                    <button class="acc-btn active" data-acc-contrast="normal">Normal</button>
                    <button class="acc-btn" data-acc-contrast="dark">Gelap</button>
                    <button class="acc-btn" data-acc-contrast="high">Kontras Tinggi</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <h5 class="fw-bold mb-3"><i class="fas fa-newspaper me-2"></i> Portal Berita Terpercaya</h5>
            <p class="mb-2">&copy; 2026 Portal Berita. Semua Hak Cipta Dilindungi.</p>
            <p class="small text-white-50">Terinspirasi oleh Desain Pemerintah Kota Denpasar - Dibuat Lebih Premium</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
