<?php
/**
 * Portal Berita Setup & Test Script
 * This script helps verify installation and can create sample data
 */

require 'vendor/autoload.php';
use MongoDB\Client as MongoClient;

// Check if this is a test request
$action = $_GET['action'] ?? 'check';
$output = [];

try {
    // Test MongoDB Connection (MongoDB Atlas)
    $mongoUri = 'mongodb+srv://if0224024_gandi:123gandi@cluster0.ppjugo7.mongodb.net/?retryWrites=true&w=majority';
    $mongoClient = new MongoClient($mongoUri);
    
    // Ping MongoDB
    $mongoClient->admin->command(['ping' => 1]);
    $output['mongodb'] = [
        'status' => 'connected',
        'message' => 'MongoDB connection successful',
        'uri' => $mongoUri
    ];
} catch (Exception $e) {
    $output['mongodb'] = [
        'status' => 'failed',
        'message' => 'MongoDB connection failed: ' . $e->getMessage()
    ];
}

try {
    // Test Database and Collection
    $database = $mongoClient->portal_berita;
    $collection = $database->berita;
    $usersCollection = $database->users;
    
    // Count existing articles and users
    $count = $collection->countDocuments();
    $userCount = $usersCollection->countDocuments();
    $output['database'] = [
        'status' => 'connected',
        'database' => 'portal_berita',
        'collection_berita' => 'berita',
        'articles' => $count,
        'collection_users' => 'users',
        'users' => $userCount
    ];
} catch (Exception $e) {
    $output['database'] = [
        'status' => 'failed',
        'message' => 'Database error: ' . $e->getMessage()
    ];
}

// Handle actions
if ($action === 'sample') {
    try {
        // Upsert default users (creates if not exists, updates if password changed)
        $usersCollection = $database->users;
        
        $usersCollection->updateOne(
            ['username' => 'admin'],
            ['$set' => [
                'nama_lengkap' => 'Administrator Portal',
                'password' => password_hash('admin', PASSWORD_DEFAULT), // New password 'admin'
                'role' => 'admin',
                'tanggal_dibuat' => date('Y-m-d H:i:s')
            ]],
            ['upsert' => true]
        );

        $usersCollection->updateOne(
            ['username' => 'user'],
            ['$set' => [
                'nama_lengkap' => 'Warga Denpasar',
                'password' => password_hash('user123', PASSWORD_DEFAULT), // Default user password
                'role' => 'user',
                'tanggal_dibuat' => date('Y-m-d H:i:s')
            ]],
            ['upsert' => true]
        );

        $sampleArticles = [
            [
                'judul' => 'Indonesia Raih Emas di Ajang Internasional',
                'kategori' => 'Nasional',
                'penulis' => 'John Doe',
                'gambar' => 'https://via.placeholder.com/400x200?text=Nasional',
                'konten' => '<p>Prestasi gemilang diraih oleh atlet Indonesia pada kompetisi internasional. Tim yang solid dan persiapan matang menjadi kunci kesuksesan ini.</p><p>Medali emas ini merupakan bukti dedikasi dan kerja keras seluruh tim. Kami bangga dengan pencapaian ini dan berharap dapat meraih lebih banyak prestasi di masa depan.</p>',
                'tanggal_dibuat' => date('Y-m-d H:i:s'),
                'status' => 'published'
            ],
            [
                'judul' => 'Teknologi AI Terbaru Mengubah Industri',
                'kategori' => 'Teknologi',
                'penulis' => 'Jane Smith',
                'gambar' => 'https://via.placeholder.com/400x200?text=Teknologi',
                'konten' => '<p>Perkembangan teknologi kecerdasan buatan (AI) terus menunjukkan inovasi yang mengagumkan. Perusahaan-perusahaan besar mulai mengimplementasikan AI dalam berbagai sektor industri.</p><p>Efisiensi yang dihasilkan oleh AI tidak tertandingi. Otomasi proses bisnis menjadi lebih mudah dan cepat dengan teknologi ini.</p>',
                'tanggal_dibuat' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'status' => 'published'
            ],
            [
                'judul' => 'Pasar Saham Menunjukkan Tren Positif',
                'kategori' => 'Bisnis',
                'penulis' => 'Michael Johnson',
                'gambar' => 'https://via.placeholder.com/400x200?text=Bisnis',
                'konten' => '<p>Indeks harga saham menunjukkan peningkatan signifikan di minggu terakhir. Investor optimis dengan prospek ekonomi yang membaik.</p><p>Sektor keuangan dan teknologi menjadi fokus utama investasi saat ini. Analisis pasar menunjukkan momentum positif akan berlanjut.</p>',
                'tanggal_dibuat' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'status' => 'published'
            ],
            [
                'judul' => 'Kesehatan Mental: Pentingnya Perhatian Sejak Dini',
                'kategori' => 'Kesehatan',
                'penulis' => 'Dr. Sarah Wilson',
                'gambar' => 'https://via.placeholder.com/400x200?text=Kesehatan',
                'konten' => '<p>Kesadaran tentang pentingnya kesehatan mental mulai meningkat di kalangan masyarakat. Para ahli menekankan pentingnya deteksi dini gangguan mental.</p><p>Dukungan keluarga dan lingkungan yang positif sangat membantu dalam proses pemulihan. Jangan ragu untuk mencari bantuan profesional ketika membutuhkan.</p>',
                'tanggal_dibuat' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'status' => 'published'
            ]
        ];

        // Insert sample articles
        $result = $collection->insertMany($sampleArticles);
        $output['sample_data'] = [
            'status' => 'success',
            'message' => 'Sample articles and users created successfully',
            'articles_inserted' => count($sampleArticles),
            'users_seeded' => $insertedUsers,
            'ids' => array_map(function($id) { return (string)$id; }, $result->getInsertedIds())
        ];
    } catch (Exception $e) {
        $output['sample_data'] = [
            'status' => 'failed',
            'message' => 'Error creating sample data: ' . $e->getMessage()
        ];
    }
}

if ($action === 'clear') {
    try {
        $result = $collection->deleteMany([]);
        $output['clear_data'] = [
            'status' => 'success',
            'message' => 'All articles deleted successfully',
            'articles_deleted' => $result->getDeletedCount()
        ];
    } catch (Exception $e) {
        $output['clear_data'] = [
            'status' => 'failed',
            'message' => 'Error clearing data: ' . $e->getMessage()
        ];
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita - Setup & Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,.2);
            padding: 40px;
            max-width: 800px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .status-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        
        .status-box.success {
            border-left-color: #28a745;
            background: #f0fff4;
        }
        
        .status-box.failed {
            border-left-color: #dc3545;
            background: #fff5f5;
        }
        
        .status-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status-icon {
            font-size: 1.2rem;
        }
        
        .status-success .status-icon {
            color: #28a745;
        }
        
        .status-failed .status-icon {
            color: #dc3545;
        }
        
        .btn-group-custom {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn-custom {
            flex: 1;
            min-width: 150px;
            padding: 12px 20px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-check {
            background: #667eea;
            color: white;
        }
        
        .btn-check:hover {
            background: #764ba2;
            transform: translateY(-2px);
        }
        
        .btn-sample {
            background: #28a745;
            color: white;
        }
        
        .btn-sample:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .btn-clear {
            background: #dc3545;
            color: white;
        }
        
        .btn-clear:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        
        .btn-home {
            background: #6c757d;
            color: white;
        }
        
        .btn-home:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .info-text {
            color: #666;
            font-size: 0.9rem;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-cogs"></i> Portal Berita Setup</h1>
            <p class="text-muted">Verifikasi instalasi dan kelola data aplikasi</p>
        </div>

        <!-- Status Information -->
        <div>
            <?php foreach ($output as $key => $item): ?>
                <div class="status-box <?= ($item['status'] === 'success' || $item['status'] === 'connected') ? 'status-success' : 'status-failed' ?>">
                    <div class="status-title">
                        <span class="status-icon">
                            <?php if ($item['status'] === 'success' || $item['status'] === 'connected'): ?>
                                <i class="fas fa-check-circle"></i>
                            <?php else: ?>
                                <i class="fas fa-times-circle"></i>
                            <?php endif; ?>
                        </span>
                        <span><?= ucfirst(str_replace('_', ' ', $key)) ?></span>
                    </div>
                    
                    <?php if ($item['status'] === 'connected' || $item['status'] === 'success'): ?>
                        <p class="mb-0 text-success"><strong><?= $item['message'] ?? 'OK' ?></strong></p>
                    <?php else: ?>
                        <p class="mb-0 text-danger"><strong><?= $item['message'] ?? 'Error' ?></strong></p>
                    <?php endif; ?>
                    
                    <?php foreach ($item as $field => $value): ?>
                        <?php if ($field !== 'status' && $field !== 'message'): ?>
                            <p class="info-text mb-1">
                                <strong><?= ucfirst($field) ?>:</strong> 
                                <?php if (is_array($value)): ?>
                                    <?= implode(', ', array_slice($value, 0, 3)) ?>
                                <?php else: ?>
                                    <?= $value ?>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Action Buttons -->
        <div class="btn-group-custom">
            <a href="setup.php?action=check" class="btn btn-custom btn-check">
                <i class="fas fa-sync"></i> Refresh Status
            </a>
            <a href="setup.php?action=sample" class="btn btn-custom btn-sample" onclick="return confirm('Tambahkan 4 artikel sample?')">
                <i class="fas fa-database"></i> Tambah Data Sample
            </a>
            <a href="setup.php?action=clear" class="btn btn-custom btn-clear" onclick="return confirm('Hapus semua artikel? Tindakan ini tidak dapat dibatalkan!')">
                <i class="fas fa-trash"></i> Hapus Semua Data
            </a>
            <a href="index.php" class="btn btn-custom btn-home">
                <i class="fas fa-home"></i> Ke Beranda
            </a>
        </div>

        <!-- Instructions -->
        <div style="margin-top: 40px; padding-top: 30px; border-top: 1px solid #eee;">
            <h5 style="color: #333; font-weight: 700; margin-bottom: 15px;">
                <i class="fas fa-info-circle"></i> Petunjuk Setup
            </h5>
            <ol style="color: #666; line-height: 1.8;">
                <li>Pastikan MongoDB sudah berjalan di localhost:27017</li>
                <li>Klik "Refresh Status" untuk memverifikasi koneksi</li>
                <li>Klik "Tambah Data Sample" untuk membuat artikel contoh</li>
                <li>Akses <strong>index.php</strong> untuk mulai menggunakan aplikasi</li>
                <li>Baca <strong>README.md</strong> untuk dokumentasi lengkap</li>
            </ol>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
