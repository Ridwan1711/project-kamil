# Panduan Instalasi Sistem Laporan Keuangan

## Prerequisites

### 1. PHP Requirements
- PHP 7.4 atau lebih tinggi
- Extension: mysqli, json, mbstring
- Memory limit: minimal 128M

### 2. Composer
```bash
# Install Composer (jika belum ada)
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
```

## Installation Steps

### 1. Install Dependencies
```bash
# Di root project
composer install
```

### 2. Setup Database
```sql
-- Pastikan tabel sudah ada dan terisi data
-- Tabel: siswa, tabungans, transaksis
```

### 3. Create Assets Directory
```bash
# Buat folder assets jika belum ada
mkdir -p assets/images
```

### 4. Copy Logo
```bash
# Copy logo.svg ke assets/images/
cp assets/images/logo.svg assets/images/logo.png
# Atau convert SVG ke PNG jika diperlukan
```

### 5. Set Permissions
```bash
# Set permission untuk folder assets
chmod 755 assets/
chmod 755 assets/images/
```

## Testing

### 1. Test Database Connection
```php
// Akses: /db_tabungan/test_database.php
// Pastikan koneksi database berhasil
```

### 2. Test Laporan
```php
// Akses: /db_tabungan/views/laporan_siswa.php
// Pilih siswa dan test fitur download PDF
```

### 3. Test PDF Generation
```javascript
// Klik tombol "Download PDF"
// Pastikan file PDF terdownload dengan benar
```

## Troubleshooting

### Error: TCPDF not found
```bash
# Install TCPDF manually
composer require tecnickcom/tcpdf
```

### Error: html2pdf.js not loading
```html
<!-- Pastikan CDN accessible -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
```

### Error: Logo not showing
```bash
# Check file path
ls -la assets/images/logo.svg
# Check permissions
chmod 644 assets/images/logo.svg
```

### Error: PDF download failed
```javascript
// Check browser console for errors
// Ensure html2pdf.js loaded correctly
// Check if element #pdfContent exists
```

## Configuration

### 1. Custom Logo
```svg
<!-- Edit: assets/images/logo.svg -->
<!-- Replace with school/organization logo -->
```

### 2. PDF Settings
```javascript
// Edit: views/laporan_siswa.php
// Modify PDF generation options
const opt = {
    margin: 1,
    filename: 'custom_filename.pdf',
    // ... other options
};
```

### 3. Database Connection
```php
// Edit: koneksi.php
// Configure database connection
$host = 'localhost';
$username = 'your_username';
$password = 'your_password';
$database = 'your_database';
```

## Security Checklist

### ✅ File Permissions
- [ ] assets/ folder: 755
- [ ] assets/images/: 755
- [ ] logo files: 644

### ✅ Database Security
- [ ] Prepared statements used
- [ ] Input validation implemented
- [ ] SQL injection protection

### ✅ PDF Security
- [ ] File name sanitization
- [ ] Path traversal protection
- [ ] Content validation

## Performance Optimization

### 1. Database Indexes
```sql
-- Add indexes for better performance
CREATE INDEX idx_transaksis_siswa_id ON transaksis(siswa_id);
CREATE INDEX idx_transaksis_created_at ON transaksis(created_at);
```

### 2. Caching
```php
// Implement caching for frequently accessed data
// Consider using Redis or Memcached
```

### 3. PDF Optimization
```javascript
// Optimize PDF generation
const opt = {
    image: { type: 'jpeg', quality: 0.8 }, // Reduce quality for smaller files
    html2canvas: { scale: 1.5 }, // Reduce scale for faster generation
};
```

## Maintenance

### 1. Regular Updates
```bash
# Update dependencies
composer update

# Check for security updates
composer audit
```

### 2. Log Monitoring
```php
// Implement logging for PDF generation
error_log("PDF generated for student ID: " . $siswa_id);
```

### 3. Backup Strategy
```bash
# Backup database regularly
mysqldump -u username -p database_name > backup.sql

# Backup assets
tar -czf assets_backup.tar.gz assets/
```

## Support

### Common Issues
1. **PDF not downloading**: Check browser console for JavaScript errors
2. **Logo not showing**: Verify file path and permissions
3. **Database errors**: Check connection and table structure
4. **Memory issues**: Increase PHP memory_limit

### Debug Mode
```php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Contact
- Technical issues: Check error logs
- Feature requests: Document in README
- Security issues: Report immediately
