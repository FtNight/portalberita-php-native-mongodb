<?php
require 'config.php';
requireAdmin(); // Protect page: Only administrators can edit news articles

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
    <title>Edit Berita - Portal Berita Premium</title>
    <!-- Fonts and Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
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
                    <li class="nav-item">
                        <a class="nav-link" href="tambah.php"><i class="fas fa-plus-circle me-1"></i> Tambah Berita</a>
                    </li>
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
                <li class="breadcrumb-item active" aria-current="page">Edit Berita</li>
            </ol>
        </nav>
    </div>

    <!-- Main Content Container -->
    <main class="container mb-5 main-content-area">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <!-- Premium Styled Form Section -->
                <div class="form-section-premium animate-slide-up">
                    <h2 class="form-title-premium">
                        <i class="fas fa-edit text-danger me-2"></i> Edit Artikel Berita
                    </h2>

                    <!-- Informational Banner -->
                    <div class="info-box mb-4 p-3 rounded bg-light border-start border-4 border-danger small text-dark d-flex flex-wrap gap-3">
                        <span><i class="fas fa-calendar-alt text-danger me-1"></i> <strong>Dibuat:</strong> <?= date('d M Y H:i', strtotime($article['tanggal_dibuat'])) ?></span>
                        <span><i class="fas fa-history text-danger me-1"></i> <strong>Diupdate:</strong> <?= isset($article['tanggal_diupdate']) ? date('d M Y H:i', strtotime($article['tanggal_diupdate'])) : 'Belum pernah' ?></span>
                    </div>

                    <form id="formEdit" method="POST" action="process.php">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= $article['_id'] ?>">

                        <!-- Judul Berita -->
                        <div class="form-group-premium">
                            <label for="judul">Judul Berita</label>
                            <input type="text" class="form-control form-control-premium" id="judul" name="judul" value="<?= htmlspecialchars($article['judul']) ?>" required>
                        </div>

                        <!-- Kategori & Penulis Row -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-premium">
                                    <label for="kategori">Kategori</label>
                                    <select class="form-select form-control-premium" id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Nasional" <?= $article['kategori'] === 'Nasional' ? 'selected' : '' ?>>Nasional</option>
                                        <option value="Internasional" <?= $article['kategori'] === 'Internasional' ? 'selected' : '' ?>>Internasional</option>
                                        <option value="Olahraga" <?= $article['kategori'] === 'Olahraga' ? 'selected' : '' ?>>Olahraga</option>
                                        <option value="Teknologi" <?= $article['kategori'] === 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                                        <option value="Bisnis" <?= $article['kategori'] === 'Bisnis' ? 'selected' : '' ?>>Bisnis</option>
                                        <option value="Hiburan" <?= $article['kategori'] === 'Hiburan' ? 'selected' : '' ?>>Hiburan</option>
                                        <option value="Kesehatan" <?= $article['kategori'] === 'Kesehatan' ? 'selected' : '' ?>>Kesehatan</option>
                                        <option value="Lainnya" <?= $article['kategori'] === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-premium">
                                    <label for="penulis">Penulis / Jurnalis</label>
                                    <input type="text" class="form-control form-control-premium" id="penulis" name="penulis" value="<?= htmlspecialchars($article['penulis']) ?>" required>
                                </div>
                            </div>
                        </div>

                        <!-- URL Gambar -->
                        <div class="form-group-premium">
                            <label for="gambar">URL Gambar Banner</label>
                            <input type="url" class="form-control form-control-premium" id="gambar" name="gambar" value="<?= htmlspecialchars($article['gambar'] ?? '') ?>">
                            <div class="mt-3 text-center">
                                <?php if (isset($article['gambar']) && $article['gambar']): ?>
                                    <img id="previewGambar" class="img-thumbnail rounded shadow-sm" src="<?= $article['gambar'] ?>" alt="Preview Gambar" style="max-height: 220px;">
                                <?php else: ?>
                                    <img id="previewGambar" class="img-thumbnail rounded shadow-sm" alt="Preview Gambar" style="max-height: 220px; display: none;">
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Konten Berita -->
                        <div class="form-group-premium">
                            <label for="konten">Konten Artikel</label>
                            <div class="summernote-wrapper">
                                <textarea class="form-control summernote" id="konten" name="konten" required><?= $article['konten'] ?></textarea>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 mt-4 pt-3 border-top border-light">
                            <button type="submit" class="btn btn-premium-solid px-4 py-2.5">
                                <i class="fas fa-save me-1"></i> Perbarui Artikel
                            </button>
                            <a href="detail.php?id=<?= $article['_id'] ?>" class="btn btn-premium-outline px-4 py-2.5">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                        </div>
                    </form>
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                placeholder: 'Tulis isi konten berita Anda secara detail di sini...',
                height: 320,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
</body>
</html>
