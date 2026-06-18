<?php
require_once 'vendor/autoload.php';

use Smalot\PdfParser\Parser as PdfParser;

// Create sample PDF content
$parser = new PdfParser();

// Sample surat text
$sampleText = "
BADAN PENGAWAS PEMILIHAN UMUM
PROVINSI SULAWESI SELATAN

Nomor: 456/PL.00.01/SN/12/2025

Perihal: Pengaduan Pelanggaran Administrasi Pemilu

Tanggal: 19 Desember 2025

Kepada Yth,
Bapak Ketua KPU Provinsi Sulawesi Selatan
di Makassar

Dengan hormat,

Berdasarkan laporan yang kami terima dari masyarakat, terdapat dugaan pelanggaran administrasi pemilihan umum yang terjadi di beberapa wilayah. Sehubungan dengan hal tersebut, kami mohon agar Bapak dapat melakukan tindak lanjut atas laporan ini.

Demikian surat ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.

Hormat kami,
Ketua Bawaslu Provinsi Sulawesi Selatan
";

// Try to create a simple PDF
try {
    // For now, just display the sample text
    echo "Sample Surat Text (for testing PDF parser):\n\n";
    echo $sampleText;

    // Save to file for testing
    file_put_contents('sample_surat_text.txt', $sampleText);
    echo "\n\nSample text saved to: sample_surat_text.txt";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}