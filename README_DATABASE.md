# Database Tabungan Siswa

## Deskripsi
Database ini dibuat untuk sistem tabungan siswa yang memungkinkan pengelolaan data siswa, rekening tabungan, dan transaksi keuangan.

## Struktur Database

### 1. Tabel `users` (Pengguna)
Tabel ini menyimpan data pengguna/siswa dalam sistem.

**Struktur:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY) - ID unik pengguna
- `name` (VARCHAR(100), NOT NULL) - Nama lengkap siswa
- `email` (VARCHAR(100), UNIQUE, NOT NULL) - Email siswa (untuk login)
- `password` (VARCHAR(255), NOT NULL) - Password terenkripsi
- `kelas` (VARCHAR(20)) - Kelas siswa
- `created_at` (TIMESTAMP) - Waktu pembuatan akun
- `updated_at` (TIMESTAMP) - Waktu terakhir update

**Contoh Data:**
- Ahmad Fadillah (XII IPA 1)
- Siti Nurhaliza (XII IPA 1)
- Budi Santoso (XII IPA 2)
- Dewi Sartika (XII IPS 1)
- Rizki Pratama (XII IPS 1)
- Nina Safitri (XII IPS 2)
- Muhammad Rizki (XI IPA 1)
- Anisa Putri (XI IPA 2)
- Doni Kusuma (XI IPS 1)
- Lina Marlina (XI IPS 2)

### 2. Tabel `tabungans` (Rekening Tabungan)
Tabel ini menyimpan data rekening tabungan setiap siswa.

**Struktur:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY) - ID unik rekening
- `user_id` (INT, NOT NULL, FOREIGN KEY) - Referensi ke tabel users
- `balance` (DECIMAL(15,2), DEFAULT 0.00) - Saldo tabungan
- `created_at` (TIMESTAMP) - Waktu pembuatan rekening
- `updated_at` (TIMESTAMP) - Waktu terakhir update saldo

**Contoh Saldo:**
- Ahmad Fadillah: Rp 250.000
- Siti Nurhaliza: Rp 180.000
- Budi Santoso: Rp 320.000
- Dewi Sartika: Rp 95.000
- Rizki Pratama: Rp 450.000
- Nina Safitri: Rp 125.000
- Muhammad Rizki: Rp 275.000
- Anisa Putri: Rp 195.000
- Doni Kusuma: Rp 380.000
- Lina Marlina: Rp 210.000

### 3. Tabel `transaksis` (Transaksi)
Tabel ini menyimpan semua transaksi keuangan (setoran dan penarikan).

**Struktur:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY) - ID unik transaksi
- `account_id` (INT, NOT NULL, FOREIGN KEY) - Referensi ke tabel tabungans
- `transaction_type` (ENUM('pemasukan', 'pengeluaran'), NOT NULL) - Jenis transaksi
- `amount` (DECIMAL(15,2), NOT NULL) - Jumlah transaksi
- `description` (TEXT) - Keterangan transaksi
- `created_at` (TIMESTAMP) - Waktu transaksi

**Jenis Transaksi:**
- **Pemasukan**: Setoran mingguan, setoran awal
- **Pengeluaran**: Penarikan untuk keperluan sekolah, buku, alat tulis, dll.

## Relasi Antar Tabel

```
users (1) -----> (1) tabungans (1) -----> (N) transaksis
```

- Setiap user memiliki satu rekening tabungan
- Setiap rekening tabungan dapat memiliki banyak transaksi

## Cara Import Database

### Menggunakan phpMyAdmin:
1. Buka phpMyAdmin
2. Buat database baru dengan nama `tabungan`
3. Pilih tab "Import"
4. Upload file `database_tabungan.sql`
5. Klik "Go" untuk menjalankan script

### Menggunakan Command Line:
```bash
mysql -u root -p < database_tabungan.sql
```

## Query Utama

### 1. Melihat Data Semua Siswa
```sql
SELECT * FROM users;
```

### 2. Melihat Saldo Tabungan Semua Siswa
```sql
SELECT u.name, u.kelas, t.balance 
FROM tabungans t 
JOIN users u ON t.user_id = u.id;
```

### 3. Melihat Transaksi Terbaru
```sql
SELECT u.name, tr.transaction_type, tr.amount, tr.created_at 
FROM transaksis tr 
JOIN tabungans t ON tr.account_id = t.id 
JOIN users u ON t.user_id = u.id 
ORDER BY tr.created_at DESC;
```

### 4. Total Saldo per Kelas
```sql
SELECT u.kelas, SUM(t.balance) as total_saldo, COUNT(u.id) as jumlah_siswa
FROM tabungans t 
JOIN users u ON t.user_id = u.id 
GROUP BY u.kelas;
```

### 5. Statistik Transaksi
```sql
SELECT 
    transaction_type,
    COUNT(*) as jumlah_transaksi,
    SUM(amount) as total_amount,
    AVG(amount) as rata_rata
FROM transaksis 
GROUP BY transaction_type;
```

## Fitur Keamanan

1. **Password Hashing**: Password disimpan menggunakan `password_hash()` dengan algoritma bcrypt
2. **Foreign Key Constraints**: Memastikan integritas data antar tabel
3. **CASCADE DELETE**: Jika user dihapus, rekening dan transaksinya juga terhapus
4. **Input Sanitization**: Menggunakan `mysqli_real_escape_string()` untuk mencegah SQL injection

## Catatan Penting

1. **Password Default**: Semua user menggunakan password default yang sama (password: "password")
2. **Email**: Email yang digunakan adalah contoh dan tidak valid
3. **Saldo**: Saldo dihitung berdasarkan transaksi yang ada
4. **Timestamp**: Semua timestamp menggunakan zona waktu server

## Pengembangan Selanjutnya

1. Menambahkan tabel untuk kategori transaksi
2. Menambahkan fitur laporan bulanan/tahunan
3. Menambahkan tabel untuk pengaturan sistem
4. Menambahkan tabel untuk notifikasi
5. Menambahkan tabel untuk backup/restore data
