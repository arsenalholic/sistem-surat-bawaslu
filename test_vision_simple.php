<?php
require __DIR__.'/vendor/autoload.php';

echo "Testing Google Vision API - Simple Test\n\n";

try {
    // Cek file credentials
    $credentialsPath = __DIR__ . '/storage/app/google-credentials.json';

    if (!file_exists($credentialsPath)) {
        throw new Exception("File google-credentials.json tidak ditemukan");
    }

    echo "✓ File credentials ditemukan\n";
    echo "✓ Ukuran file: " . filesize($credentialsPath) . " bytes\n";

    // Baca dan validasi JSON
    $jsonContent = file_get_contents($credentialsPath);
    $credentials = json_decode($jsonContent, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("File credentials bukan JSON valid");
    }

    echo "✓ JSON format valid\n";
    echo "✓ Project ID: " . ($credentials['project_id'] ?? 'N/A') . "\n";
    echo "✓ Type: " . ($credentials['type'] ?? 'N/A') . "\n";

    // Test koneksi dasar ke Vision API
    putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);

    // Coba inisialisasi ImageAnnotator
    $imageAnnotator = new Google\Cloud\Vision\V1\ImageAnnotatorClient();
    echo "✓ Vision API client berhasil diinisialisasi\n";

    // Test dengan gambar kosong (hanya mengecek koneksi)
    $imageContent = '';
    try {
        $response = $imageAnnotator->textDetection($imageContent);
        echo "✓ Koneksi ke Vision API berhasil\n";
    } catch (Google\ApiCore\ApiException $e) {
        if (strpos($e->getMessage(), 'Empty image content') !== false) {
            echo "✓ Koneksi ke Vision API berhasil (empty image error adalah normal)\n";
        } else {
            throw $e;
        }
    }

    $imageAnnotator->close();

    echo "\n🎉 Semua test berhasil! Google Vision API siap digunakan.\n";
    echo "\nCara menggunakan scanner:\n";
    echo "1. Buka: http://127.0.0.1:8000/admin/scanner\n";
    echo "2. Upload gambar (JPG/PNG)\n";
    echo "3. Klik 'Proses File'\n";
    echo "4. OCR akan otomatis mengekstrak teks\n";

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";

    if (strpos($e->getMessage(), 'Could not load') !== false) {
        echo "Solusi:\n";
        echo "1. Pastikan file google-credentials.json valid\n";
        echo "2. Coba download lagi service account key dari Google Cloud Console\n";
        echo "3. Pastikan Vision API sudah aktif di proyek\n";
    } elseif (strpos($e->getMessage(), 'JSON') !== false) {
        echo "Solusi: Download ulang file credentials dari Google Cloud Console\n";
    } else {
        echo "Solusi: Cek koneksi internet dan pastikan API sudah aktif\n";
    }
}