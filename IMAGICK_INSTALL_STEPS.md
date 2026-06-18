# Langkah-langkah Instalasi ImageMagick

## Status Saat Ini:
- ✅ php_imagick.dll sudah ada di C:\xampp\php\ext\
- ✅ extension=imagick sudah diaktifkan di php.ini
- ❌ ImageMagick belum terinstall

## Langkah 1: Download ImageMagick

1. Buka browser dan kunjungi: https://imagemagick.org/script/download.php#windows
2. Scroll ke bagian "Windows Binary Release"
3. Download versi terbaru yang cocok dengan sistem Anda:
   - Untuk Windows 64-bit: `ImageMagick-7.x.x-x-Q16-HDRI-x64-dll.exe`
   - Pastikan versi Q16-HDRI (bukan Q8)

## Langkah 2: Install ImageMagick

1. Klik dua kali file installer yang sudah didownload
2. Ikuti wizard instalasi:
   - Pilih "I accept the agreement"
   - Pilih "Typical installation" atau "Custom installation"
   - **PENTING**: Centang opsi "Add application directory to your system path"
   - Klik Next dan Install
   - Tunggu proses instalasi selesai

## Langkah 3: Restart XAMPP

1. Buka XAMPP Control Panel
2. Stop Apache
3. Start Apache kembali

## Langkah 4: Verifikasi Instalasi

Buka Command Prompt dan jalankan:
```bash
# Cek ImageMagick
magick -version

# Cek PHP extension
php -m | findstr imagick
```

Jika berhasil, seharusnya muncul informasi versi ImageMagick dan tidak ada error warning.

## Langkah 5: Test Scanner

1. Akses: http://127.0.0.1:8000/admin/scanner
2. Coba upload file PDF
3. Cek apakah processing lebih baik

## Troubleshooting

Jika masih error:
1. Pastikan PATH sudah benar: C:\Program Files\ImageMagick-7.0.1-Q16-HDRI
2. Restart Windows jika perlu
3. Cek versi kompatibilitas (PHP 8.0 butuh ImageMagick versi 7.x)

## Alternative: Tanpa ImageMagick

Jika kesulitan install ImageMagick, sistem sudah bisa berjalan tanpa:
- Scanner menggunakan fallback data
- Upload PDF tetap berfungsi
- Hanya saja tidak ada processing OCR sebenarnya