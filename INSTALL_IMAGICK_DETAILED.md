# Panduan Lengkap Install ImageMagick untuk PHP 8.0

## Masalah Saat Ini:
- PHP tidak bisa memuat php_imagick.dll
- Pesan error: "Unable to load dynamic library 'imagick'"
- Ini disebabkan ImageMagick belum terinstall di sistem

## Solusi Langkah demi Langkah:

### 1. Download ImageMagick yang Tepat

Buka link ini di browser:
https://imagemagick.org/archive/binaries/

Download file yang sesuai:
- **Untuk Windows 64-bit**: `ImageMagick-7.1.1-29-Q16-HDRI-x64-dll.exe`
- Jika tidak ada, cari versi terbaru dengan akhiran `Q16-HDRI-x64-dll.exe`

### 2. Install ImageMagick

1. Klik dua kali file installer yang didownload
2. Ikuti wizard:
   - License Agreement: "I accept the agreement"
   - Installation Type: "Typical"
   - **PENTING**: Pastikan checklist:
     - ✓ [x] Add application directory to your system path (PATH)
     - ✓ [x] Install development headers and libraries for C and C++
   - Klik Next dan Install
   - Tunggu hingga selesai

### 3. Verifikasi Instalasi

Buka Command Prompt (cmd) baru dan jalankan:
```
magick -version
```

Jika berhasil, akan muncul informasi versi ImageMagick.

### 4. Restart XAMPP

1. Buka XAMPP Control Panel
2. Stop Apache (klik Stop)
3. Tunggu 5 detik
4. Start Apache kembali (klik Start)

### 5. Test PHP Extension

Jalankan lagi:
```
cd C:\xampp\htdocs\sistem-surat
php test_imagick.php
```

Harusnya muncul:
- ✓ Imagick extension is loaded
- ✓ Imagick class is available

### 6. Test Scanner PDF

1. Buka browser: http://127.0.0.1:8000/admin/scanner
2. Upload file PDF
3. Cek apakah processing lebih baik

## Troubleshooting:

### Jika tetap error setelah install:

1. **Check PATH**:
   - Buka cmd baru, jalankan: `echo %PATH%`
   - Cari apakah ada `C:\Program Files\ImageMagick-7.0.1-Q16-HDRI`

2. **Restart Windows** (jika perlu):
   - Terkadang perlu restart untuk update PATH

3. **Check versi PHP**:
   - Jalankan: `php -v`
   - Pastikan menggunakan PHP 8.0 (64-bit)

4. **Reinstall ImageMagick**:
   - Uninstall dulu dari Control Panel
   - Install ulang dengan opsi yang benar

## Alternative: Jika Gagal Install

Jika kesulitan dengan ImageMagick, scanner sudah berfungsi tanpa:
- Upload PDF berhasil
- Hanya tidak ada processing OCR sebenarnya
- Menggunakan fallback data otomatis