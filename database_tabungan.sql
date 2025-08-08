-- Database Tabungan Siswa
-- Nama Database: tabungan

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS tabungan;
USE tabungan;

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `siswa`
--

-- Tabel users (pengguna)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel tabungans (rekening tabungan)
CREATE TABLE tabungans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    balance DECIMAL(15,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel transaksis (transaksi)
CREATE TABLE transaksis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    transaction_type ENUM('pemasukan', 'pengeluaran') NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES tabungans(id) ON DELETE CASCADE
);

-- Masukkan data contoh untuk tabel users
INSERT INTO users (name, email, password, kelas) VALUES
('Ahmad Fadillah', 'ahmad@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XII IPA 1'),
('Siti Nurhaliza', 'siti@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XII IPA 1'),
('Budi Santoso', 'budi@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XII IPA 2'),
('Dewi Sartika', 'dewi@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XII IPS 1'),
('Rizki Pratama', 'rizki@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XII IPS 1'),
('Nina Safitri', 'nina@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XII IPS 2'),
('Muhammad Rizki', 'muhammad@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XI IPA 1'),
('Anisa Putri', 'anisa@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XI IPA 2'),
('Doni Kusuma', 'doni@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XI IPS 1'),
('Lina Marlina', 'lina@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'XI IPS 2');

-- Masukkan data contoh untuk tabel tabungans
INSERT INTO tabungans (user_id, balance) VALUES
(1, 250000.00),
(2, 180000.00),
(3, 320000.00),
(4, 95000.00),
(5, 450000.00),
(6, 125000.00),
(7, 275000.00),
(8, 195000.00),
(9, 380000.00),
(10, 210000.00);

-- Masukkan data contoh untuk tabel transaksis
INSERT INTO transaksis (account_id, transaction_type, amount, description, created_at) VALUES
-- Transaksi untuk Ahmad Fadillah (account_id = 1)
(1, 'pemasukan', 50000.00, 'Setoran awal', '2024-01-15 08:30:00'),
(1, 'pemasukan', 75000.00, 'Setoran mingguan', '2024-01-22 09:15:00'),
(1, 'pemasukan', 60000.00, 'Setoran mingguan', '2024-01-29 08:45:00'),
(1, 'pengeluaran', 25000.00, 'Penarikan untuk keperluan sekolah', '2024-02-05 14:20:00'),
(1, 'pemasukan', 70000.00, 'Setoran mingguan', '2024-02-12 09:00:00'),

-- Transaksi untuk Siti Nurhaliza (account_id = 2)
(2, 'pemasukan', 40000.00, 'Setoran awal', '2024-01-16 10:30:00'),
(2, 'pemasukan', 55000.00, 'Setoran mingguan', '2024-01-23 11:00:00'),
(2, 'pemasukan', 65000.00, 'Setoran mingguan', '2024-01-30 10:30:00'),
(2, 'pengeluaran', 30000.00, 'Penarikan untuk buku pelajaran', '2024-02-03 15:45:00'),
(2, 'pemasukan', 60000.00, 'Setoran mingguan', '2024-02-10 10:15:00'),

-- Transaksi untuk Budi Santoso (account_id = 3)
(3, 'pemasukan', 80000.00, 'Setoran awal', '2024-01-14 07:45:00'),
(3, 'pemasukan', 90000.00, 'Setoran mingguan', '2024-01-21 08:30:00'),
(3, 'pemasukan', 85000.00, 'Setoran mingguan', '2024-01-28 09:00:00'),
(3, 'pemasukan', 95000.00, 'Setoran mingguan', '2024-02-04 08:45:00'),
(3, 'pengeluaran', 40000.00, 'Penarikan untuk seragam', '2024-02-11 16:20:00'),

-- Transaksi untuk Dewi Sartika (account_id = 4)
(4, 'pemasukan', 30000.00, 'Setoran awal', '2024-01-17 12:30:00'),
(4, 'pemasukan', 35000.00, 'Setoran mingguan', '2024-01-24 13:00:00'),
(4, 'pemasukan', 40000.00, 'Setoran mingguan', '2024-01-31 12:30:00'),
(4, 'pengeluaran', 15000.00, 'Penarikan untuk fotokopi', '2024-02-06 14:15:00'),
(4, 'pemasukan', 45000.00, 'Setoran mingguan', '2024-02-13 12:45:00'),

-- Transaksi untuk Rizki Pratama (account_id = 5)
(5, 'pemasukan', 100000.00, 'Setoran awal', '2024-01-18 09:00:00'),
(5, 'pemasukan', 120000.00, 'Setoran mingguan', '2024-01-25 09:30:00'),
(5, 'pemasukan', 110000.00, 'Setoran mingguan', '2024-02-01 09:15:00'),
(5, 'pemasukan', 130000.00, 'Setoran mingguan', '2024-02-08 09:45:00'),
(5, 'pengeluaran', 50000.00, 'Penarikan untuk alat tulis', '2024-02-15 17:30:00'),

-- Transaksi untuk Nina Safitri (account_id = 6)
(6, 'pemasukan', 45000.00, 'Setoran awal', '2024-01-19 11:30:00'),
(6, 'pemasukan', 50000.00, 'Setoran mingguan', '2024-01-26 12:00:00'),
(6, 'pemasukan', 55000.00, 'Setoran mingguan', '2024-02-02 11:45:00'),
(6, 'pengeluaran', 20000.00, 'Penarikan untuk jajan', '2024-02-09 15:20:00'),
(6, 'pemasukan', 60000.00, 'Setoran mingguan', '2024-02-16 11:30:00'),

-- Transaksi untuk Muhammad Rizki (account_id = 7)
(7, 'pemasukan', 70000.00, 'Setoran awal', '2024-01-20 08:15:00'),
(7, 'pemasukan', 80000.00, 'Setoran mingguan', '2024-01-27 08:45:00'),
(7, 'pemasukan', 75000.00, 'Setoran mingguan', '2024-02-03 08:30:00'),
(7, 'pemasukan', 85000.00, 'Setoran mingguan', '2024-02-10 09:00:00'),
(7, 'pengeluaran', 35000.00, 'Penarikan untuk uang saku', '2024-02-17 16:45:00'),

-- Transaksi untuk Anisa Putri (account_id = 8)
(8, 'pemasukan', 60000.00, 'Setoran awal', '2024-01-21 10:00:00'),
(8, 'pemasukan', 65000.00, 'Setoran mingguan', '2024-01-28 10:30:00'),
(8, 'pemasukan', 70000.00, 'Setoran mingguan', '2024-02-04 10:15:00'),
(8, 'pengeluaran', 25000.00, 'Penarikan untuk fotokopi', '2024-02-11 14:30:00'),
(8, 'pemasukan', 75000.00, 'Setoran mingguan', '2024-02-18 10:00:00'),

-- Transaksi untuk Doni Kusuma (account_id = 9)
(9, 'pemasukan', 90000.00, 'Setoran awal', '2024-01-22 09:30:00'),
(9, 'pemasukan', 100000.00, 'Setoran mingguan', '2024-01-29 10:00:00'),
(9, 'pemasukan', 95000.00, 'Setoran mingguan', '2024-02-05 09:45:00'),
(9, 'pemasukan', 110000.00, 'Setoran mingguan', '2024-02-12 10:15:00'),
(9, 'pengeluaran', 45000.00, 'Penarikan untuk buku', '2024-02-19 17:15:00'),

-- Transaksi untuk Lina Marlina (account_id = 10)
(10, 'pemasukan', 55000.00, 'Setoran awal', '2024-01-23 11:00:00'),
(10, 'pemasukan', 60000.00, 'Setoran mingguan', '2024-01-30 11:30:00'),
(10, 'pemasukan', 65000.00, 'Setoran mingguan', '2024-02-06 11:15:00'),
(10, 'pengeluaran', 30000.00, 'Penarikan untuk alat tulis', '2024-02-13 15:45:00'),
(10, 'pemasukan', 70000.00, 'Setoran mingguan', '2024-02-20 11:00:00');

-- Query untuk melihat data yang telah dimasukkan
SELECT 'Data Users:' as info;
SELECT * FROM users;

SELECT 'Data Tabungans:' as info;
SELECT t.id, u.name, u.kelas, t.balance, t.created_at 
FROM tabungans t 
JOIN users u ON t.user_id = u.id;

SELECT 'Data Transaksis:' as info;
SELECT tr.id, u.name, tr.transaction_type, tr.amount, tr.created_at 
FROM transaksis tr 
JOIN tabungans t ON tr.account_id = t.id 
JOIN users u ON t.user_id = u.id 
ORDER BY tr.created_at DESC;

-- Query untuk melihat total saldo per kelas
SELECT 'Total Saldo per Kelas:' as info;
SELECT u.kelas, SUM(t.balance) as total_saldo, COUNT(u.id) as jumlah_siswa
FROM tabungans t 
JOIN users u ON t.user_id = u.id 
GROUP BY u.kelas 
ORDER BY total_saldo DESC;

-- Query untuk melihat statistik transaksi
SELECT 'Statistik Transaksi:' as info;
SELECT 
    transaction_type,
    COUNT(*) as jumlah_transaksi,
    SUM(amount) as total_amount,
    AVG(amount) as rata_rata
FROM transaksis 
GROUP BY transaction_type;
