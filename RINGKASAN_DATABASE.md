# Ringkasan Database Tabungan Siswa

## File yang Telah Dibuat

### 1. `database_tabungan.sql`
**File utama database** yang berisi:
- Script pembuatan database `tabungan`
- Pembuatan 3 tabel utama: `users`, `tabungans`, `transaksis`
- Data contoh untuk 10 siswa
- 50 transaksi contoh
- Query untuk melihat data dan statistik

### 2. `test_database.php`
**Script untuk menguji database** yang menampilkan:
- Test koneksi database
- Data dari semua tabel
- Statistik database
- Saldo per kelas
- Statistik transaksi

### 3. `README_DATABASE.md`
**Dokumentasi lengkap database** yang berisi:
- Penjelasan struktur setiap tabel
- Relasi antar tabel
- Query-query penting
- Fitur keamanan
- Panduan pengembangan

### 4. `INSTALASI_DATABASE.md`
**Panduan instalasi step-by-step** yang mencakup:
- Prasyarat instalasi
- Langkah-langkah import database
- Konfigurasi koneksi
- Troubleshooting
- Verifikasi instalasi

## Struktur Database

### Tabel `users` (10 siswa)
| ID | Nama | Email | Kelas | Password |
|----|------|-------|-------|----------|
| 1 | Ahmad Fadillah | ahmad@email.com | XII IPA 1 | password |
| 2 | Siti Nurhaliza | siti@email.com | XII IPA 1 | password |
| 3 | Budi Santoso | budi@email.com | XII IPA 2 | password |
| 4 | Dewi Sartika | dewi@email.com | XII IPS 1 | password |
| 5 | Rizki Pratama | rizki@email.com | XII IPS 1 | password |
| 6 | Nina Safitri | nina@email.com | XII IPS 2 | password |
| 7 | Muhammad Rizki | muhammad@email.com | XI IPA 1 | password |
| 8 | Anisa Putri | anisa@email.com | XI IPA 2 | password |
| 9 | Doni Kusuma | doni@email.com | XI IPS 1 | password |
| 10 | Lina Marlina | lina@email.com | XI IPS 2 | password |

### Tabel `tabungans` (10 rekening)
| ID | User ID | Saldo | Created At |
|----|---------|-------|------------|
| 1 | 1 | Rp 250.000 | 2024-01-15 |
| 2 | 2 | Rp 180.000 | 2024-01-16 |
| 3 | 3 | Rp 320.000 | 2024-01-14 |
| 4 | 4 | Rp 95.000 | 2024-01-17 |
| 5 | 5 | Rp 450.000 | 2024-01-18 |
| 6 | 6 | Rp 125.000 | 2024-01-19 |
| 7 | 7 | Rp 275.000 | 2024-01-20 |
| 8 | 8 | Rp 195.000 | 2024-01-21 |
| 9 | 9 | Rp 380.000 | 2024-01-22 |
| 10 | 10 | Rp 210.000 | 2024-01-23 |

### Tabel `transaksis` (50 transaksi)
**Jenis Transaksi:**
- **Pemasukan**: Setoran awal, setoran mingguan
- **Pengeluaran**: Penarikan untuk keperluan sekolah, buku, alat tulis

**Contoh Transaksi:**
- Setoran awal: Rp 30.000 - Rp 100.000
- Setoran mingguan: Rp 35.000 - Rp 130.000
- Penarikan: Rp 15.000 - Rp 50.000

## Statistik Database

### Total Data
- **Users**: 10 siswa
- **Tabungans**: 10 rekening
- **Transaksis**: 50 transaksi
- **Total Saldo**: Rp 2.480.000

### Saldo per Kelas
1. **XII IPS 1**: Rp 545.000 (2 siswa)
2. **XI IPS 1**: Rp 380.000 (1 siswa)
3. **XI IPA 1**: Rp 275.000 (1 siswa)
4. **XII IPA 2**: Rp 320.000 (1 siswa)
5. **XI IPA 2**: Rp 195.000 (1 siswa)
6. **XII IPA 1**: Rp 430.000 (2 siswa)
7. **XII IPS 2**: Rp 125.000 (1 siswa)

### Statistik Transaksi
- **Total Pemasukan**: Rp 3.200.000
- **Total Pengeluaran**: Rp 720.000
- **Rata-rata Pemasukan**: Rp 64.000
- **Rata-rata Pengeluaran**: Rp 28.800

## Fitur Database

### 1. Relasi Antar Tabel
```
users (1) -----> (1) tabungans (1) -----> (N) transaksis
```

### 2. Keamanan
- Password hashing dengan bcrypt
- Foreign key constraints
- Input sanitization
- CASCADE DELETE

### 3. Integritas Data
- Auto increment untuk ID
- Timestamp untuk tracking
- ENUM untuk jenis transaksi
- DECIMAL untuk nilai uang

## Cara Menggunakan

### 1. Import Database
```bash
# Menggunakan command line
mysql -u root -p < database_tabungan.sql

# Atau menggunakan phpMyAdmin
# Upload file database_tabungan.sql
```

### 2. Test Database
```bash
# Akses melalui browser
http://localhost/db_tabungan/test_database.php
```

### 3. Login ke Aplikasi
```
Email: ahmad@email.com
Password: password
```

## Query Penting

### Melihat Semua Siswa
```sql
SELECT * FROM users;
```

### Melihat Saldo Tabungan
```sql
SELECT u.name, u.kelas, t.balance 
FROM tabungans t 
JOIN users u ON t.user_id = u.id;
```

### Melihat Transaksi Terbaru
```sql
SELECT u.name, tr.transaction_type, tr.amount, tr.created_at 
FROM transaksis tr 
JOIN tabungans t ON tr.account_id = t.id 
JOIN users u ON t.user_id = u.id 
ORDER BY tr.created_at DESC;
```

### Total Saldo per Kelas
```sql
SELECT u.kelas, SUM(t.balance) as total_saldo, COUNT(u.id) as jumlah_siswa
FROM tabungans t 
JOIN users u ON t.user_id = u.id 
GROUP BY u.kelas 
ORDER BY total_saldo DESC;
```

## Catatan Penting

1. **Password Default**: Semua user menggunakan password `password`
2. **Email Test**: Email yang digunakan adalah contoh
3. **Data Real**: Ganti data contoh dengan data real untuk produksi
4. **Backup**: Selalu backup database sebelum perubahan
5. **Security**: Tambahkan fitur keamanan untuk produksi

## File yang Perlu Diperhatikan

1. **`database_tabungan.sql`** - File utama untuk import database
2. **`test_database.php`** - Untuk menguji database setelah import
3. **`koneksi.php`** - Konfigurasi koneksi database
4. **`README_DATABASE.md`** - Dokumentasi lengkap
5. **`INSTALASI_DATABASE.md`** - Panduan instalasi

## Langkah Selanjutnya

1. Import database menggunakan file `database_tabungan.sql`
2. Jalankan test dengan `test_database.php`
3. Login ke aplikasi dengan user contoh
4. Test semua fitur aplikasi
5. Sesuaikan data dengan kebutuhan real
