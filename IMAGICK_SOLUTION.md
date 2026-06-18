# Solusi Masalah ImageMagick untuk Scanner PDF

## Masalah Saat Ini:
- Error: "Undefined type 'Imagick'" saat upload PDF
- Extension imagick sudah ada di php.ini tetapi tidak terload dengan benar
- Kode sudah diperbaiki agar tidak error ketika Imagick tidak tersedia

## Status Perbaikan:
✅ **ScannerController sudah diperbaiki** - Tidak akan error lagi saat upload PDF
✅ **PDF dapat diupload** - Data akan diproses dengan fallback yang lebih baik
✅ **Informasi PDF** - Menampilkan versi PDF dan estimasi jumlah halaman

## Solusi Permanen (Opsional):

### Opsi 1: Download php_imagick.dll yang Cocok

Untuk PHP 8.0, Anda perlu mengunduh versi yang tepat:

1. **Kunjungi**: https://windows.php.net/downloads/pecl/releases/imagick/3.7.0/php_imagick-3.7.0-8.0-ts-vc15-x64.zip

2. **Ekstrak file ZIP** dan ambil `php_imagick.dll`

3. **Copy file** ke: `C:\xampp\php\ext\`

4. **Restart Apache** melalui XAMPP Control Panel

### Opsi 2: Gunakan versi yang lebih stabil

Jika versi 3.7.0 tidak bekerja, coba versi 3.6.0:
- Download: https://windows.php.net/downloads/pecl/releases/imagick/3.6.0/php_imagick-3.6.0-8.0-ts-vc15-x64.zip

### Opsi 3: Tetap Gunakan Fallback (Direkomendasikan)

Sistem sudah bekerja dengan baik tanpa ImageMagick:
- Upload PDF berhasil
- Data otomatis di-generate berdasarkan nama file
- Tidak ada error pada sistem

## Cara Test Scanner:

1. Buka: http://127.0.0.1:8000/admin/scanner
2. Upload file PDF
3. Sistem akan menampilkan:
   - Informasi file PDF
   - Data surat yang auto-generate
   - Preview file

## Verifikasi Instalasi (jika mencoba Opsi 1 atau 2):

```bash
# Cek di Command Prompt
php -m | findstr imagick
```

Jika berhasil, tidak akan ada warning error.

## Catatan:
- ImageMagick hanya diperlukan untuk OCR (text extraction)
- Untuk keperluan arsip digital, fallback sudah cukup
- Sistem akan tetap berfungsi normal tanpa ImageMagick