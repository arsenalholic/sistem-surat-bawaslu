# Petunjuk Installasi Imagick Extension untuk PHP 8.0

## Masalah
Extension Imagick tidak terinstall dengan benar di XAMPP PHP 8.0.30

## Solusi - Download Manual
Karena PECL tidak tersedia, kita perlu download file DLL secara manual:

1. **Download file DLL yang cocok:**
   - Kunjungi: https://windows.php.net/downloads/pecl/releases/imagick/3.7.0/
   - Download file: `php_imagick-3.7.0-8.0-ts-vc15-x64.zip`

2. **Extract dan Copy:**
   - Extract file ZIP yang sudah didownload
   - Copy file `php_imagick.dll` ke folder `C:\xampp\php\ext\`
   - Copy file DLL lain (jika ada) ke folder `C:\xampp\apache\bin\`

3. **Download ImageMagick:**
   - Kunjungi: https://imagemagick.org/script/download.php#windows
   - Download ImageMagick untuk Windows (versi stabil terbaru)
   - Install dengan opsi:
     - Pilih "Add application directory to your system path"
     - Pastikan untuk install versi yang kompatibel dengan PHP 8.0 (Q16-HDRI)

4. **Aktifkan Extension:**
   - Edit file `C:\xampp\php\php.ini`
   - Tambahkan baris: `extension=imagick`
   - Simpan file

5. **Restart XAMPP:**
   - Stop XAMPP
   - Start XAMPP kembali

6. **Verifikasi:**
   - Jalankan: `php -m | findstr imagick`
   - Seharusnya muncul nama "imagick" tanpa error

## Alternatif: Tanpa Imagick
Sistem scanner sudah dimodifikasi untuk bekerja tanpa Imagick:
- Gambar: Menggunakan Google Cloud Vision API
- PDF: Menggunakan fallback dengan sample data
- DOC/DOCX: Menggunakan template data

## Konfigurasi Google Cloud Vision (Recommended)
1. Upload file `google-credentials.json` ke `storage/app/`
2. Install library: `composer require google/cloud-vision`
3. Aktifkan OCR untuk ekstrak teks dari gambar

## Status Saat Ini
- ✅ Scanner berjalan tanpa Imagick
- ✅ Upload file berfungsi
- ⚠️ PDF processing menggunakan fallback (bukan OCR sebenarnya)
- ❌ ImageMagick belum terinstall