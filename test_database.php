<?php
// Script untuk menguji database tabungan
require_once 'koneksi.php';

echo "<h1>Test Database Tabungan Siswa</h1>";
echo "<hr>";

// Test 1: Cek koneksi database
echo "<h2>1. Test Koneksi Database</h2>";
if ($conn->ping()) {
    echo "<p style='color: green;'>✓ Koneksi database berhasil!</p>";
} else {
    echo "<p style='color: red;'>✗ Koneksi database gagal!</p>";
    exit();
}

// Test 2: Cek tabel users
echo "<h2>2. Data Tabel Users</h2>";
$query = "SELECT * FROM users LIMIT 5";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Kelas</th><th>Created At</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>✗ Tabel users kosong atau tidak ada!</p>";
}

// Test 3: Cek tabel tabungans
echo "<h2>3. Data Tabel Tabungans</h2>";
$query = "SELECT t.id, u.name, u.kelas, t.balance, t.created_at 
          FROM tabungans t 
          JOIN users u ON t.user_id = u.id 
          LIMIT 5";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Kelas</th><th>Saldo</th><th>Created At</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
        echo "<td>Rp " . number_format($row['balance'], 0, ',', '.') . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>✗ Tabel tabungans kosong atau tidak ada!</p>";
}

// Test 4: Cek tabel transaksis
echo "<h2>4. Data Tabel Transaksis (5 Transaksi Terbaru)</h2>";
$query = "SELECT tr.id, u.name, tr.transaction_type, tr.amount, tr.description, tr.created_at 
          FROM transaksis tr 
          JOIN tabungans t ON tr.account_id = t.id 
          JOIN users u ON t.user_id = u.id 
          ORDER BY tr.created_at DESC 
          LIMIT 5";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th><th>Tanggal</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        $color = ($row['transaction_type'] == 'pemasukan') ? 'green' : 'red';
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td style='color: " . $color . ";'>" . htmlspecialchars($row['transaction_type']) . "</td>";
        echo "<td>Rp " . number_format($row['amount'], 0, ',', '.') . "</td>";
        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>✗ Tabel transaksis kosong atau tidak ada!</p>";
}

// Test 5: Statistik Database
echo "<h2>5. Statistik Database</h2>";

// Total users
$query = "SELECT COUNT(*) as total_users FROM users";
$result = $conn->query($query);
$total_users = $result->fetch_assoc()['total_users'];
echo "<p>Total Users: <strong>" . $total_users . "</strong></p>";

// Total tabungans
$query = "SELECT COUNT(*) as total_tabungans FROM tabungans";
$result = $conn->query($query);
$total_tabungans = $result->fetch_assoc()['total_tabungans'];
echo "<p>Total Tabungans: <strong>" . $total_tabungans . "</strong></p>";

// Total transaksis
$query = "SELECT COUNT(*) as total_transaksis FROM transaksis";
$result = $conn->query($query);
$total_transaksis = $result->fetch_assoc()['total_transaksis'];
echo "<p>Total Transaksis: <strong>" . $total_transaksis . "</strong></p>";

// Total saldo
$query = "SELECT SUM(balance) as total_saldo FROM tabungans";
$result = $conn->query($query);
$total_saldo = $result->fetch_assoc()['total_saldo'];
echo "<p>Total Saldo: <strong>Rp " . number_format($total_saldo, 0, ',', '.') . "</strong></p>";

// Test 6: Saldo per Kelas
echo "<h2>6. Saldo per Kelas</h2>";
$query = "SELECT u.kelas, SUM(t.balance) as total_saldo, COUNT(u.id) as jumlah_siswa
          FROM tabungans t 
          JOIN users u ON t.user_id = u.id 
          GROUP BY u.kelas 
          ORDER BY total_saldo DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Kelas</th><th>Total Saldo</th><th>Jumlah Siswa</th><th>Rata-rata Saldo</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        $avg_saldo = $row['total_saldo'] / $row['jumlah_siswa'];
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
        echo "<td>Rp " . number_format($row['total_saldo'], 0, ',', '.') . "</td>";
        echo "<td>" . $row['jumlah_siswa'] . "</td>";
        echo "<td>Rp " . number_format($avg_saldo, 0, ',', '.') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Test 7: Statistik Transaksi
echo "<h2>7. Statistik Transaksi</h2>";
$query = "SELECT 
            transaction_type,
            COUNT(*) as jumlah_transaksi,
            SUM(amount) as total_amount,
            AVG(amount) as rata_rata
          FROM transaksis 
          GROUP BY transaction_type";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Jenis Transaksi</th><th>Jumlah</th><th>Total</th><th>Rata-rata</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        $color = ($row['transaction_type'] == 'pemasukan') ? 'green' : 'red';
        echo "<tr>";
        echo "<td style='color: " . $color . ";'>" . htmlspecialchars($row['transaction_type']) . "</td>";
        echo "<td>" . $row['jumlah_transaksi'] . "</td>";
        echo "<td>Rp " . number_format($row['total_amount'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['rata_rata'], 0, ',', '.') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<p><strong>Test selesai!</strong> Jika semua data muncul dengan benar, database telah berhasil dibuat dan diisi dengan data contoh.</p>";

$conn->close();
?>
