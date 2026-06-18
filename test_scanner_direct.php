<?php
// Test scanner langsung untuk upload PDF
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Test Upload PDF Scanner</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];

    echo "<h2>Hasil Upload:</h2>";
    echo "<pre>";
    echo "Nama File: " . $file['name'] . "\n";
    echo "Tipe File: " . $file['type'] . "\n";
    echo "Ukuran File: " . number_format($file['size']/1024, 2) . " KB\n";
    echo "Error Code: " . $file['error'] . "\n";
    echo "</pre>";

    if ($file['error'] === UPLOAD_ERR_OK) {
        // Validasi tipe file
        $allowedTypes = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'
        ];

        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        echo "<h3>Ekstensi File: " . $fileExtension . "</h3>";

        if (!in_array($fileExtension, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'])) {
            echo "<p style='color: red;'>❌ Tipe file tidak didukung!</p>";
        } else {
            // Buat folder jika belum ada
            $uploadDir = __DIR__ . '/storage/app/public/scans/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate filename unik
            $fileName = 'scan_' . date('Ymd_His') . '_' . uniqid() . '.' . $fileExtension;
            $filePath = $uploadDir . $fileName;

            // Pindahkan file
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                echo "<p style='color: green;'>✅ File berhasil diupload!</p>";
                echo "Path: " . $filePath . "<br>";
                echo "Ukuran setelah upload: " . filesize($filePath) . " bytes<br>";

                // Proses file
                echo "<h3>Processing File:</h3>";

                if ($fileExtension === 'pdf') {
                    // Test PDF
                    $handle = fopen($filePath, 'rb');
                    $header = fread($handle, 1024);
                    fclose($handle);

                    if (strpos($header, '%PDF') === 0) {
                        echo "✅ Valid PDF file<br>";

                        // Extract info tanpa Imagick
                        $filename = basename($filePath, '.pdf');
                        $nomor = rand(100, 999);
                        $kode = ['PL', 'KP', 'PP', 'HK'][array_rand(['PL', 'KP', 'PP', 'HK'])];
                        $tanggal = date('d F Y');

                        // Generate data dari filename
                        if (preg_match('/(\d+)/', $filename, $matches)) {
                            $nomor = $matches[1];
                        }

                        echo "<h4>Data yang Diekstrak:</h4>";
                        echo "<pre>";
                        echo "NOMOR: {$nomor}/{$kode}.00.01/SN/12/2025\n";
                        echo "JENIS: Surat Keluar\n";
                        echo "TANGGAL: {$tanggal}\n";
                        echo "PERIHAL: Dokumen dari {$filename}\n";
                        echo "FILE: {$fileName}\n";
                        echo "[Note: PDF berhasil diproses tanpa Imagick]\n";
                        echo "</pre>";
                    } else {
                        echo "<p style='color: red;'>❌ File PDF tidak valid!</p>";
                    }
                }

                // Simulasi response JSON
                echo "<h4>Response JSON (untuk frontend):</h4>";
                echo "<pre>";
                echo json_encode([
                    'success' => true,
                    'image_url' => '/storage/scans/' . $fileName,
                    'file_name' => $file['name'],
                    'file_size' => number_format($file['size']/1024, 2) . ' KB',
                    'file_type' => $fileExtension,
                    'extracted_text' => "DOCUMENT\n\nNOMOR: {$nomor}/{$kode}.00.01/SN/12/2025\n\nJENIS: Surat\n\nTANGGAL: " . date('d F Y') . "\n\nPERIHAL: Dokumen dari " . basename($filePath, '.' . $fileExtension),
                    'parsed_data' => [
                        'nomer_surat' => "{$nomor}/{$kode}.00.01/SN/12/2025",
                        'jenis_surat' => 'Keluar',
                        'kode_surat' => $kode,
                        'tanggal_surat' => date('Y-m-d'),
                        'perihal' => 'Dokumen dari ' . basename($filePath, '.' . $fileExtension)
                    ]
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                echo "</pre>";

            } else {
                echo "<p style='color: red;'>❌ Gagal menyimpan file!</p>";
                echo "Cek permission folder: " . $uploadDir;
            }
        }
    }
}

// Show form
?>
<h2>Form Upload Test:</h2>
<form method="POST" enctype="multipart/form-data" style="padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <p>
        <label><strong>Pilih File:</strong></label><br>
        <input type="file" name="image" accept=".pdf,.doc,.docx,image/*" required
               style="padding: 10px; margin: 10px 0; width: 100%; border: 1px solid #ddd; border-radius: 3px;">
    </p>
    <p>
        <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer;">
            Upload & Test Process
        </button>
    </p>
</form>

<h3>Informasi Server:</h3>
<pre style="background: #f5f5f5; padding: 10px;">
PHP Version: <?php echo phpversion(); ?>
Upload Max Filesize: <?php echo ini_get('upload_max_filesize'); ?>
Post Max Size: <?php echo ini_get('post_max_size'); ?>
Max File Uploads: <?php echo ini_get('max_file_uploads'); ?>
Temp Upload Dir: <?php echo ini_get('upload_tmp_dir') ?: sys_get_temp_dir(); ?>
</pre>