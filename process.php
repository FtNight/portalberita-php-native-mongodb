<?php
require 'config.php';

header('Content-Type: application/json');

// Protect endpoints: Only administrators can do CRUD operations
if (!isAdmin()) {
    echo json_encode([
        'success' => false,
        'message' => 'Akses ditolak: Hanya Administrator yang diizinkan untuk mengelola artikel berita.'
    ]);
    exit;
}

$action = $_POST['action'] ?? null;

try {
    if ($action === 'save') {
        // Insert new article
        $result = $collection->insertOne([
            'judul' => sanitizeInput($_POST['judul']),
            'kategori' => sanitizeInput($_POST['kategori']),
            'penulis' => sanitizeInput($_POST['penulis']),
            'gambar' => sanitizeInput($_POST['gambar'] ?? ''),
            'konten' => $_POST['konten'], // Keep HTML for rich text editor
            'tanggal_dibuat' => getDateTime(),
            'status' => 'published'
        ]);

        if ($result->getInsertedId()) {
            echo json_encode([
                'success' => true,
                'message' => 'Berita berhasil disimpan!',
                'id' => $result->getInsertedId()
            ]);
            
            // Redirect after 2 seconds
            header("Refresh: 1; url=index.php");
            exit;
        }
    } 
    else if ($action === 'update') {
        // Update existing article
        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            exit;
        }

        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            $result = $collection->updateOne(
                ['_id' => $objectId],
                [
                    '$set' => [
                        'judul' => sanitizeInput($_POST['judul']),
                        'kategori' => sanitizeInput($_POST['kategori']),
                        'penulis' => sanitizeInput($_POST['penulis']),
                        'gambar' => sanitizeInput($_POST['gambar'] ?? ''),
                        'konten' => $_POST['konten'],
                        'tanggal_diupdate' => getDateTime()
                    ]
                ]
            );

            if ($result->getModifiedCount() > 0 || $result->getMatchedCount() > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Berita berhasil diupdate!'
                ]);
                
                // Redirect after 2 seconds
                header("Refresh: 1; url=index.php");
                exit;
            } else {
                echo json_encode(['success' => false, 'message' => 'Tidak ada perubahan']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    } 
    else if ($action === 'delete') {
        // Delete article
        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            exit;
        }

        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            $result = $collection->deleteOne(['_id' => $objectId]);

            if ($result->getDeletedCount() > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Berita berhasil dihapus!'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Berita tidak ditemukan']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    } 
    else {
        echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
