<?php
require 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    redirect('index.php');
}

try {
    $objectId = new MongoDB\BSON\ObjectId($id);
    $article = $collection->findOne(['_id' => $objectId]);
    
    if (!$article) {
        redirect('index.php');
    }
} catch (Exception $e) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['judul']) ?> - Portal Berita</title>
    <!-- Fonts and Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Premium Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Top Bar (Utility Bar) -->
    <div class="top-bar">
        <div class="container top-bar-content">
            <div class="top-bar-left">
                <span class="top-bar-welcome"><i class="fas fa-bullhorn text-warning me-1"></i> Selamat datang di Portal Berita Terkini & Terpercaya</span>
                <span id="digitalClock" class="top-bar-time"></span>
            </div>
            <div class="top-bar-right">
                <div class="top-bar-social d-flex align-items-center">
                    <?php if (isLoggedIn()): ?>
                        <span class="text-white me-2 small">
                            <i class="fas fa-user-circle me-1 text-warning"></i> Halo, <strong><?= htmlspecialchars(getUserNameLengkap()) ?></strong> (<?= ucfirst(getUserRole()) ?>)
                        </span>
                        <a href="logout.php" class="text-warning small ms-2 fw-bold" title="Keluar Sesi"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                    <?php else: ?>
                        <a href="login.php" class="text-white small me-2 fw-bold" title="Masuk Akun"><i class="fas fa-sign-in-alt"></i> Masuk</a>
                        <span class="text-white-50">|</span>
                        <a href="register.php" class="text-white small ms-2 fw-bold" title="Daftar Akun Baru"><i class="fas fa-user-plus"></i> Daftar</a>
                    <?php endif; ?>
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
                    <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="tambah.php"><i class="fas fa-plus-circle me-1"></i> Tambah Berita</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb Section -->
    <div class="container breadcrumb-container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-1"></i> Beranda</a></li>
                <li class="breadcrumb-item"><a href="index.php">Berita</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= substr(htmlspecialchars($article['judul']), 0, 40) ?>...</li>
            </ol>
        </nav>
    </div>

    <!-- Main Content Container -->
    <main class="container mb-5 main-content-area">
        <div class="row">
            <!-- Left Side: Main Article -->
            <div class="col-lg-8">
                
                <!-- Article Header Container -->
                <div class="article-detail-header">
                    <h1 class="article-detail-title"><?= htmlspecialchars($article['judul']) ?></h1>
                    
                    <div class="article-detail-meta">
                        <span><i class="fas fa-tag"></i> <strong>Kategori:</strong> <span class="badge bg-danger rounded-pill"><?= htmlspecialchars($article['kategori'] ?? 'Lainnya') ?></span></span>
                        <span><i class="fas fa-user"></i> <strong>Penulis:</strong> <?= htmlspecialchars($article['penulis'] ?? 'Redaksi') ?></span>
                        <span><i class="fas fa-calendar-alt"></i> <?= date('d M Y H:i', strtotime($article['tanggal_dibuat'])) ?></span>
                        <?php if (isset($article['tanggal_diupdate']) && $article['tanggal_diupdate']): ?>
                            <span><i class="fas fa-sync-alt"></i> Diupdate: <?= date('d M Y H:i', strtotime($article['tanggal_diupdate'])) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Article Body Container -->
                <div class="article-detail-body">
                    <!-- Article Banner Image -->
                    <?php if (isset($article['gambar']) && $article['gambar']): ?>
                        <img src="<?= $article['gambar'] ?>" alt="<?= htmlspecialchars($article['judul']) ?>" class="article-detail-img">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center article-detail-img" style="height: 300px;">
                            <i class="fas fa-image" style="font-size: 5rem; opacity: 0.5;"></i>
                        </div>
                    <?php endif; ?>

                    <!-- Content (Rendered HTML) -->
                    <div class="article-detail-content">
                        <?= $article['konten'] ?>
                    </div>

                    <!-- Action Buttons Panel -->
                    <div class="article-detail-actions">
                        <?php if (isAdmin()): ?>
                            <a href="edit.php?id=<?= $article['_id'] ?>" class="btn-premium-solid py-2">
                                <i class="fas fa-edit"></i> Edit Artikel
                            </a>
                            <button class="btn-premium-solid py-2 bg-danger border-danger" onclick="hapusBerita('<?= $article['_id'] ?>')">
                                <i class="fas fa-trash"></i> Hapus Artikel
                            </button>
                        <?php endif; ?>
                        <a href="index.php" class="btn-premium-outline py-2 <?= isAdmin() ? 'ms-auto' : 'w-100' ?>">
                            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Side: Sidebar -->
            <div class="col-lg-4">
                <!-- Sidebar Info Box -->
                <div class="sidebar-info">
                    <h5 class="sidebar-info-title"><i class="fas fa-info-circle text-danger me-2"></i> Informasi Publikasi</h5>
                    <ul class="sidebar-info-list">
                        <li><strong>Kategori:</strong> <?= htmlspecialchars($article['kategori'] ?? 'Lainnya') ?></li>
                        <li><strong>Kontributor:</strong> <?= htmlspecialchars($article['penulis'] ?? 'Redaksi') ?></li>
                        <li><strong>Status Post:</strong> <span class="badge bg-success">Published</span></li>
                        <li><strong>ID Dokumen:</strong> <code class="small text-danger"><?= $article['_id'] ?></code></li>
                    </ul>
                </div>

                <!-- Sidebar Related Articles -->
                <div class="sidebar-widget">
                    <div class="sidebar-widget-header">
                        <i class="fas fa-newspaper"></i>
                        <h5>ARTIKEL TERKAIT</h5>
                    </div>
                    <ul class="sidebar-list">
                        <?php
                        $related = $collection->find(
                            ['kategori' => $article['kategori'], '_id' => ['$ne' => $article['_id']]],
                            ['limit' => 3, 'sort' => ['tanggal_dibuat' => -1]]
                        );
                        $relatedList = iterator_to_array($related);
                        ?>
                        <?php if (!empty($relatedList)): ?>
                            <?php foreach ($relatedList as $rel): ?>
                                <li class="sidebar-item">
                                    <div class="sidebar-icon-wrapper">
                                        <i class="fas fa-link"></i>
                                    </div>
                                    <div class="sidebar-item-content">
                                        <div class="sidebar-item-meta">
                                            <span class="date"><?= date('d M Y H:i', strtotime($rel['tanggal_dibuat'])) ?></span>
                                        </div>
                                        <h6 class="sidebar-item-title">
                                            <a href="detail.php?id=<?= $rel['_id'] ?>"><?= substr(htmlspecialchars($rel['judul']), 0, 70) ?>...</a>
                                        </h6>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="p-4 text-center text-muted">
                                <i class="fas fa-info-circle mb-2 d-block fs-3"></i>
                                Tidak ada berita terkait untuk kategori ini.
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <!-- Floating Actions Panel -->
    <button class="btn-floating-contact" id="btnFloatingContact" title="Hubungi Kami / Pengaduan">
        <i class="fas fa-comments"></i>
        <span class="btn-floating-label">Kontak</span>
    </button>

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

    <!-- Contact Mock Modal -->
    <div class="contact-modal-overlay" id="contactModal">
        <div class="contact-modal-box animate-slide-up">
            <div class="contact-modal-header">
                <h5><i class="fas fa-envelope me-2"></i> Hubungi Kami & Layanan Pengaduan</h5>
                <button class="contact-modal-close" id="contactModalClose">&times;</button>
            </div>
            <div class="contact-modal-body">
                <p class="text-muted small mb-4">Punya saran, keluhan, atau pertanyaan mengenai informasi berita? Kirimkan aduan Anda langsung kepada kami.</p>
                <form id="contactForm">
                    <div class="mb-3">
                        <label for="contactNama" class="form-label fw-bold small text-dark">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-premium" id="contactNama" placeholder="Masukkan nama Anda..." required>
                    </div>
                    <div class="mb-3">
                        <label for="contactPesan" class="form-label fw-bold small text-dark">Pesan / Pengaduan</label>
                        <textarea class="form-control form-control-premium" id="contactPesan" rows="4" placeholder="Tulis pesan atau saran Anda di sini..." required></textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-premium-outline btn-sm" id="contactCancel">Batal</button>
                        <button type="submit" class="btn btn-premium-solid btn-sm bg-danger border-danger">Kirim Pesan</button>
                    </div>
                </form>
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

    <!-- Bootstrap Bundle and Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        function hapusBerita(id) {
            if (confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
                fetch('process.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=delete&id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Berita berhasil dihapus!');
                        window.location.href = 'index.php';
                    } else {
                        alert('Gagal menghapus berita: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>
