# Panduan Setup Google Cloud Vision API

## Langkah 1: Buat Proyek Google Cloud Platform

1. **Buka Google Cloud Console**
   - Kunjungi: https://console.cloud.google.com/
   - Login dengan akun Google Anda

2. **Buat Proyek Baru**
   - Klik pada dropdown proyek di bagian atas
   - Klik "NEW PROJECT"
   - Beri nama proyek: `sistem-surat-scanner`
   - Klik "CREATE"

## Langkah 2: Aktifkan Vision API

1. **Menuju Vision API**
   - Di menu navigasi (☰), pilih "APIs & Services" > "Library"
   - Cari "Vision API"
   - Klik pada "Cloud Vision API"

2. **Aktifkan API**
   - Klik tombol "ENABLE"
   - Tunggu hingga proses selesai

## Langkah 3: Buat Service Account

1. **Buat Service Account**
   - Di menu navigasi, pilih "IAM & Admin" > "Service Accounts"
   - Klik "+ CREATE SERVICE ACCOUNT"
   - Isi form:
     - Service account name: `vision-api-service`
     - Service account ID: `vision-api-service@[PROJECT_ID].iam.gserviceaccount.com` (otomatis)
     - Description: `Service account untuk Vision API sistem surat`
   - Klik "CREATE AND CONTINUE"

2. **Beri Role/Permission**
   - Pilih role: "Cloud Vision AI User" atau "Viewer"
   - Klik "CONTINUE"
   - Skip bagian "Grant users access to this service account"
   - Klik "DONE"

3. **Buat Key JSON**
   - Klik pada service account yang baru dibuat
   - Pergi ke tab "KEYS"
   - Klik "ADD KEY" > "Create new key"
   - Pilih "JSON"
   - Klik "CREATE"
   - File JSON akan otomatis diunduh dengan nama seperti `[PROJECT_ID]-[RANDOM].json`

## Langkah 4: Setup di Project Laravel

1. **Rename File Credentials**
   - Rename file JSON yang didownload menjadi `google-credentials.json`

2. **Upload ke Server**
   - Copy file `google-credentials.json` ke folder:
     ```
     C:\xampp\htdocs\sistem-surat\storage\app\google-credentials.json
     ```

## Langkah 5: Install Google Cloud Vision Library

```bash
composer require google/cloud-vision --ignore-platform-reqs
```

## Langkah 6: Test Konfigurasi

1. **Buat File Test**
   - Buat file: `test_vision.php` di root project
   ```php
   <?php
   require __DIR__.'/vendor/autoload.php';

   use Google\Cloud\Vision\V1\ImageAnnotatorClient;

   try {
       $imageAnnotator = new ImageAnnotatorClient();
       echo "Google Vision API berhasil terkoneksi!";
       $imageAnnotator->close();
   } catch (Exception $e) {
       echo "Error: " . $e->getMessage();
   }
   ```

2. **Jalankan Test**
   ```bash
   php test_vision.php
   ```

## Langkah 7: Reset Cache Laravel

```bash
php artisan config:clear
php artisan cache:clear
```

## Troubleshooting

### Error "Could not load credentials from file"
- Pastikan file `google-credentials.json` ada di lokasi yang benar
- Pastikan permission file cukup (readable)

### Error "API key expired"
- Service account key mungkin perlu dibuat ulang
- Pastikan Vision API sudah aktif di proyek

### Error "Permission denied"
- Pastikan service account memiliki role yang tepat
- Cek billing account apakah sudah aktif (untuk production)

## Monitoring Usage

1. **Dashboard Vision API**
   - Kunjungi: https://console.cloud.google.com/apis/dashboard
   - Pilih proyek Anda
   - Monitor penggunaan API

2. **Billing**
   - Vision API memiliki kuota gratis 1000 unit/bulan
   - Setelah itu, akan dikenakan biaya sesuai pemakaian

## Security Notes

- Jangan pernah mengupload `google-credentials.json` ke Git/GitHub
- Tambahkan ke `.gitignore`:
  ```
  /storage/app/google-credentials.json
  ```
- Hanya berikan akses minimal yang diperlukan ke service account