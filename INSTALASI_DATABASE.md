# Panduan Instalasi Database Tabungan Siswa

## Prasyarat
- XAMPP/Laragon/WAMP (untuk MySQL dan PHP)
- phpMyAdmin (biasanya sudah terinstall dengan XAMPP/Laragon/WAMP)
- Browser web

## Langkah-langkah Instalasi

### 1. Persiapan Database
1. **Buka phpMyAdmin**
   - Jika menggunakan XAMPP: http://localhost/phpmyadmin
   - Jika menggunakan Laragon: http://localhost/phpmyadmin
   - Jika menggunakan WAMP: http://localhost/phpmyadmin

2. **Buat Database Baru**
   - Klik "New" atau "Baru" di sidebar kiri
   - Masukkan nama database: `tabungan`
   - Klik "Create" atau "Buat"

### 2. Import Database
1. **Pilih Database**
   - Klik database `tabungan` di sidebar kiri

2. **Import File SQL**
   - Klik tab "Import" atau "Impor"
   - Klik "Choose File" atau "Pilih File"
   - Pilih file `database_tabungan.sql`
   - Klik "Go" atau "Jalankan"

3. **Verifikasi Import**
   - Pastikan tidak ada error
   - Cek apakah tabel `users`, `tabungans`, dan `transaksis` sudah terbuat
   - Cek apakah data contoh sudah masuk

### 3. Konfigurasi Koneksi Database
1. **Edit File `koneksi.php`**
   - Buka file `koneksi.php` di project
   - Pastikan konfigurasi sesuai dengan server Anda:

```php
<?php
$host = "localhost";  // Server database
$user = "root";       // Username MySQL (default: root)
$pass = "";           // Password MySQL (kosong jika default)
$dbname = "tabungan"; // Nama database

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
```

### 4. Test Database
1. **Jalankan Test Script**
   - Buka browser
   - Akses: `http://localhost/db_tabungan/test_database.php`
   - Pastikan semua test berhasil

2. **Cek Data di phpMyAdmin**
   - Buka phpMyAdmin
   - Pilih database `tabungan`
   - Cek tabel `users`, `tabungans`, dan `transaksis`
   - Pastikan data contoh sudah masuk

### 5. Test Aplikasi
1. **Akses Aplikasi**
   - Buka browser
   - Akses: `http://localhost/db_tabungan/`
   - Login dengan salah satu user contoh

2. **Data Login Test**
   - Email: `ahmad@email.com`
   - Password: `password`
   - Atau gunakan user lain yang ada di database

## Struktur Database yang Dibuat

### Tabel `users`
- **10 siswa** dengan data lengkap
- **Password default**: `password` (untuk semua user)
- **Kelas**: XII IPA 1, XII IPA 2, XII IPS 1, XII IPS 2, XI IPA 1, XI IPA 2, XI IPS 1, XI IPS 2

### Tabel `tabungans`
- **10 rekening tabungan** (satu untuk setiap siswa)
- **Saldo bervariasi**: Rp 95.000 - Rp 450.000
- **Total saldo**: Rp 2.480.000

### Tabel `transaksis`
- **50 transaksi** (5 transaksi per siswa)
- **Jenis transaksi**: pemasukan dan pengeluaran
- **Total pemasukan**: Rp 3.200.000
- **Total pengeluaran**: Rp 720.000

## Troubleshooting

### Error: "Koneksi gagal"
1. Pastikan MySQL server berjalan
2. Cek konfigurasi di `koneksi.php`
3. Pastikan database `tabungan` sudah dibuat

### Error: "Table doesn't exist"
1. Pastikan file SQL sudah diimport dengan benar
2. Cek apakah tabel sudah terbuat di phpMyAdmin
3. Import ulang file SQL jika perlu

### Error: "Access denied"
1. Pastikan username dan password MySQL benar
2. Cek apakah user memiliki akses ke database
3. Gunakan user `root` dengan password kosong untuk testing

### Data tidak muncul
1. Cek apakah data sudah diimport dengan benar
2. Jalankan script test untuk memverifikasi
3. Cek error log PHP jika ada

## Verifikasi Instalasi

Setelah instalasi berhasil, Anda dapat:

1. **Login ke aplikasi** dengan user contoh
2. **Melihat dashboard** dengan statistik tabungan
3. **Mengelola data siswa** di halaman pengguna
4. **Melihat transaksi** di halaman log transaksi
5. **Menambah transaksi baru** melalui form

## Data Contoh yang Tersedia

### Siswa dengan Saldo Tertinggi
1. Rizki Pratama: Rp 450.000
2. Doni Kusuma: Rp 380.000
3. Budi Santoso: Rp 320.000

### Kelas dengan Total Saldo Tertinggi
1. XII IPS 1: Rp 545.000 (2 siswa)
2. XI IPA 1: Rp 275.000 (1 siswa)
3. XI IPS 1: Rp 380.000 (1 siswa)

### Transaksi Terbaru
- Setoran mingguan berbagai siswa
- Penarikan untuk keperluan sekolah
- Penarikan untuk buku dan alat tulis

## Catatan Penting

1. **Password Default**: Semua user menggunakan password `password`
2. **Email Test**: Email yang digunakan adalah contoh dan tidak valid
3. **Data Real**: Untuk penggunaan produksi, ganti data contoh dengan data real
4. **Backup**: Selalu backup database sebelum melakukan perubahan besar
5. **Security**: Untuk produksi, ganti password default dan tambahkan fitur keamanan

## Support

Jika mengalami masalah:
1. Cek error log PHP dan MySQL
2. Pastikan semua prasyarat terpenuhi
3. Coba import ulang database jika perlu
4. Restart server web dan MySQL jika diperlukan
