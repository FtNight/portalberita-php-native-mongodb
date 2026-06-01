<?php
require 'config.php';

$search = '';
$filter = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cari'])) {
    $search = sanitizeInput($_POST['cari']);
    $filter = [
        '$or' => [
            ['judul' => ['$regex' => $search, '$options' => 'i']],
            ['konten' => ['$regex' => $search, '$options' => 'i']]
        ]
    ];
}

// Get all articles or search results
$articles = $collection->find($filter, ['sort' => ['tanggal_dibuat' => -1]]);
$articleList = iterator_to_array($articles);
$totalArticles = count($articleList);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita - Beranda Premium</title>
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
                <!-- Red Accessibility Button (Similar to government website wheelchair red button) -->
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
                        <a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i> Beranda</a>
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
                <li class="breadcrumb-item active" aria-current="page">Berita</li>
            </ol>
        </nav>
    </div>

    <!-- Main Container -->
    <main class="container mb-5 main-content-area">
        
        <!-- Search Section -->
        <div class="search-box-premium">
            <h5 class="mb-3 text-dark fw-bold"><i class="fas fa-search me-2 text-danger"></i> Temukan Berita</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-9">
                    <input type="text" name="cari" class="form-control form-control-premium" placeholder="Cari berita berdasarkan judul atau isi konten..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-premium-solid w-100 py-2.5">
                        <i class="fas fa-search"></i> Cari Berita
                    </button>
                </div>
            </form>
        </div>

        <!-- Results Info -->
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <h5 class="section-title-premium mb-0">
                <?php if ($search): ?>
                    Hasil Pencarian: <strong><?= $totalArticles ?></strong> artikel ditemukan
                <?php else: ?>
                    Semua Berita Terkini
                <?php endif; ?>
            </h5>
            <span class="badge bg-secondary px-3 py-2 fs-6 rounded-pill">Total: <strong><?= $totalArticles ?></strong> Artikel</span>
        </div>

        <!-- Articles Sections -->
        <?php if (!empty($articleList)): ?>
            
            <?php 
            // Segmenting the articles:
            // 1. Featured (the 1st article)
            // 2. Sidebar (the next 3 articles)
            // 3. Grid (the rest)
            $featuredArticle = $articleList[0];
            $sidebarArticles = array_slice($articleList, 1, 3);
            $gridArticles = array_slice($articleList, 4);
            ?>

            <div class="row mb-5">
                <!-- Left: Featured Article (Inspired by government site but modern & different) -->
                <div class="col-lg-8">
                    <div class="featured-article-card">
                        <div class="featured-img-container">
                            <?php if (isset($featuredArticle['gambar']) && $featuredArticle['gambar']): ?>
                                <img src="<?= $featuredArticle['gambar'] ?>" alt="<?= htmlspecialchars($featuredArticle['judul']) ?>">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100">
                                    <i class="fas fa-image" style="font-size: 5rem; opacity: 0.5;"></i>
                                </div>
                            <?php endif; ?>
                            <span class="featured-badge"><?= htmlspecialchars($featuredArticle['kategori'] ?? 'Berita') ?></span>
                        </div>
                        <div class="featured-card-body">
                            <div class="featured-meta">
                                <span><i class="fas fa-calendar-alt"></i> <?= date('d M Y H:i', strtotime($featuredArticle['tanggal_dibuat'])) ?></span>
                                <span><i class="fas fa-user"></i> Oleh: <?= htmlspecialchars($featuredArticle['penulis'] ?? 'Redaksi') ?></span>
                            </div>
                            <h2 class="featured-article-title">
                                <a href="detail.php?id=<?= $featuredArticle['_id'] ?>"><?= htmlspecialchars($featuredArticle['judul']) ?></a>
                            </h2>
                            <p class="featured-excerpt">
                                <?= substr(strip_tags($featuredArticle['konten']), 0, 220) ?>...
                            </p>
                            
                            <div class="featured-actions">
                                <a href="detail.php?id=<?= $featuredArticle['_id'] ?>" class="btn-premium-solid">
                                    Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                </a>
                                <?php if (isAdmin()): ?>
                                    <div class="d-flex gap-2">
                                        <a href="edit.php?id=<?= $featuredArticle['_id'] ?>" class="btn-premium-action btn-premium-edit" title="Edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button class="btn-premium-action btn-premium-delete" onclick="hapusBerita('<?= $featuredArticle['_id'] ?>')" title="Hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Latest Articles List (Inspired by the sidebar box in the image) -->
                <div class="col-lg-4">
                    <div class="sidebar-widget">
                        <div class="sidebar-widget-header">
                            <i class="fas fa-bolt"></i>
                            <h5>BERITA TERBARU LAINNYA</h5>
                        </div>
                        <ul class="sidebar-list">
                            <?php if (!empty($sidebarArticles)): ?>
                                <?php foreach ($sidebarArticles as $sidebarArt): ?>
                                    <li class="sidebar-item">
                                        <div class="sidebar-icon-wrapper">
                                            <i class="fas fa-paper-plane"></i>
                                        </div>
                                        <div class="sidebar-item-content">
                                            <div class="sidebar-item-meta">
                                                <span><?= htmlspecialchars($sidebarArt['kategori'] ?? 'Umum') ?></span>
                                                <span class="date"><?= date('d M H:i', strtotime($sidebarArt['tanggal_dibuat'])) ?></span>
                                            </div>
                                            <h6 class="sidebar-item-title">
                                                <a href="detail.php?id=<?= $sidebarArt['_id'] ?>"><?= substr(htmlspecialchars($sidebarArt['judul']), 0, 70) ?><?= strlen($sidebarArt['judul']) > 70 ? '...' : '' ?></a>
                                            </h6>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="p-4 text-center text-muted">
                                    <i class="fas fa-info-circle mb-2 d-block fs-3"></i>
                                    Belum ada berita terbaru tambahan.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Remaining Articles Grid (Shows below the hero section) -->
            <?php if (!empty($gridArticles)): ?>
                <h4 class="section-title-premium mb-4"><i class="fas fa-th-large me-2 text-danger"></i> Arsip Berita Lainnya</h4>
                <div class="row g-4">
                    <?php foreach ($gridArticles as $article): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="article-card-premium">
                                <div class="card-img-container">
                                    <?php if (isset($article['gambar']) && $article['gambar']): ?>
                                        <img src="<?= $article['gambar'] ?>" alt="<?= htmlspecialchars($article['judul']) ?>">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100">
                                            <i class="fas fa-image" style="font-size: 3rem; opacity: 0.5;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="card-badge"><?= htmlspecialchars($article['kategori'] ?? 'Lainnya') ?></span>
                                </div>
                                <div class="card-body-premium">
                                    <div class="card-meta-premium">
                                        <span><i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($article['tanggal_dibuat'])) ?></span>
                                        <span><i class="fas fa-user"></i> By: <?= htmlspecialchars($article['penulis'] ?? 'Redaksi') ?></span>
                                    </div>
                                    <h5 class="card-title-premium">
                                        <a href="detail.php?id=<?= $article['_id'] ?>"><?= substr(htmlspecialchars($article['judul']), 0, 50) ?>...</a>
                                    </h5>
                                    <p class="card-excerpt-premium">
                                        <?= substr(strip_tags($article['konten']), 0, 100) ?>...
                                    </p>
                                    <div class="card-footer-actions">
                                        <a href="detail.php?id=<?= $article['_id'] ?>" class="btn-premium-solid w-100 btn-sm">
                                            <i class="fas fa-eye"></i> Selengkapnya
                                        </a>
                                        <?php if (isAdmin()): ?>
                                            <div class="d-flex gap-2">
                                                <a href="edit.php?id=<?= $article['_id'] ?>" class="btn-premium-action btn-premium-edit flex-grow-1">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button class="btn-premium-action btn-premium-delete flex-grow-1" onclick="hapusBerita('<?= $article['_id'] ?>')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Beautiful Empty State -->
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3 class="fw-bold">Belum Ada Artikel Berita</h3>
                <p class="text-muted col-md-6 mx-auto mb-4">Kami belum menemukan artikel berita yang dapat ditampilkan. Silakan buat artikel pertama Anda sekarang.</p>
                <a href="tambah.php" class="btn btn-premium-solid px-4 py-2.5">
                    <i class="fas fa-plus"></i> Tambah Artikel Pertama
                </a>
            </div>
        <?php endif; ?>
    </main>

    <!-- Floating Actions Panel (Red circle at bottom right like "Kontak" button in the image) -->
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
            <!-- Text Size Options -->
            <div class="acc-option-group">
                <div class="acc-option-label">Ukuran Teks</div>
                <div class="acc-buttons">
                    <button class="acc-btn" data-acc-size="small">Kecil</button>
                    <button class="acc-btn active" data-acc-size="medium">Sedang</button>
                    <button class="acc-btn" data-acc-size="large">Besar</button>
                </div>
            </div>
            <!-- Contrast Options -->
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
                        location.reload();
                    } else {
                        alert('Gagal menghapus berita: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>
