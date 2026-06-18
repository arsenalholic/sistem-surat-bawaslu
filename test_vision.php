<?php
require __DIR__.'/vendor/autoload.php';

use Google\Cloud\Vision\V1\ImageAnnotatorClient;

echo "Testing Google Vision API...\n\n";

try {
    // Cek apakah credentials file ada
    $credentialsPath = __DIR__ . '/storage/app/google-credentials.json';

    if (!file_exists($credentialsPath)) {
        throw new Exception("File google-credentials.json tidak ditemukan di storage/app/");
    }

    echo "✓ File credentials ditemukan\n";

    // Set environment variable untuk credentials
    putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);

    // Inisialisasi Vision API
    $imageAnnotator = new ImageAnnotatorClient();

    echo "✓ Google Vision API berhasil terkoneksi!\n";

    // Test dengan sample base64 image (1x1 pixel transparent PNG)
    $imageContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8/5+hHgAHggJ/PchI7wAAAABJRU5ErkJggg==');

    // Perform text detection
    $response = $imageAnnotator->textDetection($imageContent);
    $text = $response->getTextAnnotations();

    echo "✓ OCR test berhasil\n";
    echo "  - Total text annotations found: " . count($text) . "\n";

    if (count($text) > 0) {
        echo "  - First annotation: " . substr($text[0]->getDescription(), 0, 50) . "...\n";
    }

    $imageAnnotator->close();

    echo "\n🎉 Semua test berhasil! Scanner siap digunakan.\n";
    echo "\nLangkah selanjutnya:\n";
    echo "1. Buka browser ke http://127.0.0.1:8000/admin/scanner\n";
    echo "2. Upload gambar surat (JPG/PNG)\n";
    echo "3. Klik 'Proses File' untuk mengekstrak teks\n";

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";

    echo "Solusi:\n";
    if (strpos($e->getMessage(), 'google-credentials.json tidak ditemukan') !== false) {
        echo "- Upload file google-credentials.json ke folder storage/app/\n";
        echo "- Ikuti panduan di GOOGLE_CLOUD_SETUP.md\n";
    } elseif (strpos($e->getMessage(), 'Could not load') !== false) {
        echo "- Pastikan file google-credentials.json valid\n";
        echo "- Cek apakah service account sudah dibuat dengan benar\n";
    } else {
        echo "- Pastikan Google Cloud Vision API sudah diaktifkan\n";
        echo "- Cek koneksi internet\n";
    }
}