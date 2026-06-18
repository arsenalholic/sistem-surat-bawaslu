# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Sistem Surat is a Laravel-based document management system for Bawaslu (Indonesian election oversight body). It manages incoming and outgoing letters with automatic numbering, OCR processing, and Excel import/export capabilities.

## Development Commands

### Backend
- `php artisan serve` - Start development server
- `php artisan migrate` - Run database migrations
- `php artisan config:clear` - Clear config cache
- `php artisan cache:clear` - Clear application cache
- `php artisan key:generate` - Generate application key

### Frontend
- `npm run dev` - Development build with hot reload
- `npm run watch` - Watch for changes and rebuild
- `npm run prod` - Production build

### Database
- Import `database.sql` to set up initial database structure
- Database name: `db_surat_bawaslu`

## Architecture

### Letter Numbering System
The application uses a year-based sequential numbering system:
- Format: `{no_urut}/{kode_surat}.00.01/SN/{mm}/{yyyy}`
- Example: `1/PL.00.01/SN/12/2025`
- `no_surat` is auto-incremented per letter type and year (tracked in `nomor_uruts` table)

### Letter Codes (kode_surat)
14 predefined codes: PL, KP, PP, HK, KA, PR, OT, TI, RW, RT, KU, PM, HM, PW

### Controllers
- **SuratController** - Main CRUD operations with filtering by type, code, and date range
- **ImportController** - Excel template generation and batch import
- **PrintController** - Filter and print letters
- **AutoFillController** - PDF text extraction using Smalot PDF Parser with regex matching

### Route Structure
- Public routes: `/surat/masuk`, `/surat/keluar` (view letters)
- Admin routes (prefix: `admin`): CRUD, import, print, autofill

### External Services
- **Google Cloud Vision API** - OCR for text extraction from images
  - Credentials: `storage/app/google-credentials.json`
  - Fallback mode available when API is unavailable
- **PDF Parser** (`smalot/pdfparser`) - Extract text from PDFs
- **Excel** (`maatwebsite/excel`) - Import/export functionality

### File Storage
- Location: `storage/app/public/`
- Symlink: `public/storage` (run `php artisan storage:link` if missing)
- Supported formats: PDF, DOC, DOCX, JPG, PNG

## Key Patterns

### Auto-Fill from PDF
The `AutoFillController` extracts letter data from uploaded PDFs using regex patterns to populate form fields automatically. Patterns match common Indonesian letter formats (nomor surat, tanggal, perihal).

### Import Workflow
1. Download template via `/admin/surat/import/template`
2. Fill Excel file with letter data
3. Upload via `/admin/surat/import`
4. Preview data before confirmation
5. Batch insert into database

## Environment Notes
- Platform: Windows (Laragon recommended)
- PHP 7.3+ or 8.0+
- Required extensions: GD, cURL, FileInfo, Mbstring, OpenSSL, Imagick
- MySQL 8.0.30+
