# Sistem Laporan Keuangan Siswa

## Deskripsi
Sistem laporan keuangan lengkap untuk setiap siswa dengan history transaksi dan fitur download PDF.

## Fitur Utama

### ✅ Laporan Detail Per Siswa
- Informasi lengkap siswa (nama, kelas, ID, saldo)
- Statistik transaksi (total deposit, penarikan, jumlah transaksi)
- History transaksi lengkap dengan detail
- Tampilan responsive dan modern

### ✅ Download PDF
- Generate PDF dengan library html2pdf.js
- Format PDF yang profesional
- Header dan footer yang menarik
- Logo sistem tabungan siswa
- Nama file otomatis dengan timestamp

### ✅ Print Laporan
- Fitur cetak langsung dari browser
- Format yang dioptimalkan untuk print
- Header dan styling yang konsisten

### ✅ Interface User-Friendly
- Dropdown untuk memilih siswa
- Card layout yang informatif
- Color coding untuk jenis transaksi
- Loading state dan feedback

## File yang Dibuat

### 1. `views/laporan_siswa.php`
- Halaman utama laporan keuangan
- Interface untuk memilih siswa
- Tampilan detail laporan
- Fitur download dan print

### 2. `functions/generate_laporan_pdf.php`
- Function untuk generate PDF dengan TCPDF
- Header dan footer custom
- Format laporan yang profesional
- Export PDF dengan nama file otomatis

### 3. `assets/images/logo.svg`
- Logo sistem tabungan siswa
- Design piggy bank yang menarik
- Format SVG yang scalable
- Warna yang sesuai dengan tema

### 4. `composer.json`
- Dependency management
- TCPDF library untuk PDF generation
- Autoload configuration

## Struktur Laporan

### Informasi Siswa
```
- Nama Lengkap
- Kelas
- ID Siswa
- Saldo Saat Ini
```

### Statistik Transaksi
```
- Total Transaksi
- Total Deposit
- Total Penarikan
```

### History Transaksi
```
- Tanggal & Waktu
- Jenis Transaksi (Deposit/Withdrawal)
- Jumlah
- Keterangan
- Saldo Setelah Transaksi
```

## Format PDF

### Header
- Logo sistem tabungan siswa
- Judul "LAPORAN KEUANGAN SISWA"
- Subtitle "Sistem Tabungan Siswa"
- Tanggal dan waktu generate

### Content
- Informasi siswa dalam format tabel
- Statistik transaksi
- History transaksi dalam tabel
- Footer dengan timestamp

### Footer
- Informasi sistem
- Tanggal cetak
- Nomor halaman

## Cara Penggunaan

### 1. Akses Laporan
```php
// URL: /db_tabungan/views/laporan_siswa.php
// Pilih siswa dari dropdown
// Klik "Lihat Laporan"
```

### 2. Download PDF
```javascript
// Klik tombol "Download PDF"
// File akan otomatis terdownload
// Nama: laporan_keuangan_[nama_siswa]_[timestamp].pdf
```

### 3. Print Laporan
```javascript
// Klik tombol "Cetak Laporan"
// Browser print dialog akan muncul
// Pilih printer atau save as PDF
```

## Database Queries

### Query Data Siswa
```sql
SELECT siswa.*, tabungans.balance 
FROM siswa 
JOIN tabungans ON siswa.id = tabungans.siswa_id 
WHERE siswa.id = ?
```

### Query Statistik
```sql
SELECT 
    COUNT(*) as total_transaksi,
    SUM(CASE WHEN type = 'deposit' THEN amount ELSE 0 END) as total_deposit,
    SUM(CASE WHEN type = 'withdrawal' THEN amount ELSE 0 END) as total_withdrawal
FROM transaksis 
WHERE siswa_id = ?
```

### Query History Transaksi
```sql
SELECT t.*, s.name as siswa_name 
FROM transaksis t 
JOIN siswa s ON t.siswa_id = s.id 
WHERE t.siswa_id = ? 
ORDER BY t.created_at DESC
```

## JavaScript Functions

### Core Functions
```javascript
downloadPDF()     // Generate dan download PDF
printLaporan()    // Print laporan
```

### PDF Generation
```javascript
// Menggunakan html2pdf.js
const opt = {
    margin: 1,
    filename: 'laporan_keuangan_[nama]_[timestamp].pdf',
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2 },
    jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
};
```

## Keamanan

### ✅ Input Validation
- Validasi ID siswa (intval)
- Prepared statements untuk semua query
- Escape HTML output

### ✅ File Security
- Validasi file extension untuk upload
- Sanitasi nama file PDF
- Path traversal protection

### ✅ Data Protection
- Session management
- Access control (jika diperlukan)
- Error handling yang proper

## Performance

### ✅ Optimized Queries
- Prepared statements
- Indexed queries
- Minimal database calls

### ✅ PDF Generation
- Client-side PDF generation
- No server load untuk PDF
- Fast download process

### ✅ UI Performance
- Lazy loading untuk data besar
- Efficient DOM manipulation
- Responsive design

## Installation

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Database
```sql
-- Pastikan tabel sudah ada
-- siswa, tabungans, transaksis
```

### 3. Configure Assets
```bash
# Pastikan folder assets/images ada
mkdir -p assets/images
# Copy logo.svg ke assets/images/
```

## Customization

### Logo
- Edit `assets/images/logo.svg`
- Ganti dengan logo sekolah/organisasi
- Maintain aspect ratio 1:1

### Styling
- Edit CSS di `views/laporan_siswa.php`
- Customize warna dan layout
- Responsive design

### PDF Template
- Edit HTML di `views/laporan_siswa.php`
- Section `#pdfContent`
- Maintain structure untuk PDF generation

## Error Handling

### ✅ Client-side
- Validasi form input
- Loading states
- Error messages

### ✅ Server-side
- Database connection errors
- Query execution errors
- File generation errors

## Browser Compatibility

### ✅ Supported Browsers
- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

### ✅ PDF Features
- html2pdf.js compatibility
- Print functionality
- Download capabilities
