<?php
session_start(); // Mulai sesi
require "koneksi.php";

// Periksa apakah pengguna sudah login
if (!isset($_SESSION["auth"]) || $_SESSION["auth"] !== true) {
    header("Location: /db_tabungan/index.php"); // Redirect ke login jika belum login
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Tabungan Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="shortcut icon" href="./unnamed.jpg" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 500%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        .sidebar-bg { background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 500%); }
        .animate-pulse-slow { animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        .glass-effect { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.1); }
        .text-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 500%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>

<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="sidebar-bg w-64 shadow-2xl fixed top-0 bottom-0 z-50">
            <div class="p-6 text-center border-b border-blue-700">
                <div class="flex items-center justify-center mb-4">
                    <img src="../favicon.ico" alt="logo" class="w-10 h-10 rounded-full mr-3">
                    <h2 class="text-lg text-white font-bold">Tabungan Siswa</h2>
                </div>
                <div class="text-blue-400 text-sm">Sistem Manajemen Tabungan</div>
            </div>
            
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="/db_tabungan/app.php" class="flex items-center p-3 text-white rounded-lg hover:bg-blue-600 transition-all duration-400 group">
                            <i class="fas fa-tachometer-alt mr-3 group-hover:scale-110 transition-transform"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="/db_tabungan/views/pengguna.php" class="flex items-center p-3 text-white rounded-lg hover:bg-blue-600 transition-all duration-400 group">
                            <i class="fas fa-users mr-3 group-hover:scale-110 transition-transform"></i>
                            <span>Data Siswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="/db_tabungan/views/logtransaksi.php" class="flex items-center p-3 text-white rounded-lg hover:bg-blue-600 transition-all duration-400 group">
                            <i class="fas fa-exchange-alt mr-3 group-hover:scale-110 transition-transform"></i>
                            <span>Transaksi</span>
                        </a>
                    </li>
                    <li>
                        <a href="/db_tabungan/views/profile.php" class="flex items-center p-3 text-white rounded-lg hover:bg-blue-600 transition-all duration-400 group">
                            <i class="fas fa-user-circle mr-3 group-hover:scale-110 transition-transform"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    <li class="pt-4">
                        <form action="functions/logout.php" method="post">
                            <button type="submit" class="flex items-center w-full p-3 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-all duration-400 group">
                                <i class="fas fa-sign-out-alt mr-3 group-hover:scale-110 transition-transform"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Content -->
        <main class="flex-1 ml-64 p-6 overflow-y-auto">
            <!-- Header -->
            <header class="mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard</h1>
                        <p class="text-gray-600">Selamat datang di Aplikasi Web Manajemen Tabungan Siswa!</p>
                    </div>
                    <div class="flex items-center space-x-4 mt-4 md:mt-0">
                        <div class="relative">
                            <button class="p-3 bg-white rounded-full shadow-lg hover:shadow-xl transition-all duration-400">
                                <i class="fas fa-bell text-gray-600"></i>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-black text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                            </button>
                        </div>
                        <div class="flex items-center space-x-3 bg-white p-3 rounded-lg shadow-lg">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-black"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800"><?php echo $_SESSION['name'] ?? 'User'; ?></p>
                                <p class="text-sm text-gray-500">Administrator</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Cards Section -->
            <?php
            if (isset($content) && !empty($content)) {
                echo $content;
            } else {
                require 'koneksi.php';

                // Ambil total saldo dari tabel tabungans
                $queryTotal = "SELECT SUM(balance) AS total_saldo FROM tabungans";
                $resultTotal = $conn->query($queryTotal);
                $totalSaldo = ($resultTotal->num_rows > 0) ? $resultTotal->fetch_assoc()['total_saldo'] : 0;

                // Ambil total setoran bulan ini
                $querySetoran = "SELECT SUM(amount) AS total_setoran FROM transaksis 
                 WHERE transaction_type = 'pemasukan' 
                 AND MONTH(created_at) = MONTH(CURRENT_DATE()) 
                 AND YEAR(created_at) = YEAR(CURRENT_DATE())";
                $resultSetoran = $conn->query($querySetoran);
                $totalSetoran = ($resultSetoran->num_rows > 0) ? $resultSetoran->fetch_assoc()['total_setoran'] : 0;

                // Ambil total penarikan bulan ini
                $queryPenarikan = "SELECT SUM(amount) AS total_penarikan FROM transaksis 
                   WHERE transaction_type = 'pengeluaran' 
                   AND MONTH(created_at) = MONTH(CURRENT_DATE()) 
                   AND YEAR(created_at) = YEAR(CURRENT_DATE())";
                $resultPenarikan = $conn->query($queryPenarikan);
                $totalPenarikan = ($resultPenarikan->num_rows > 0) ? $resultPenarikan->fetch_assoc()['total_penarikan'] : 0;

                // Ambil jumlah siswa
                $querySiswa = "SELECT COUNT(*) AS total_siswa FROM siswa";
                $resultSiswa = $conn->query($querySiswa);
                $totalSiswa = ($resultSiswa->num_rows > 0) ? $resultSiswa->fetch_assoc()['total_siswa'] : 0;

                // Ambil data untuk chart
                $queryChart = "SELECT DATE(created_at) as tanggal, SUM(amount) as total 
                              FROM transaksis 
                              WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                              GROUP BY DATE(created_at)
                              ORDER BY tanggal";
                $resultChart = $conn->query($queryChart);
                $chartData = [];
                $chartLabels = [];
                while ($row = $resultChart->fetch_assoc()) {
                    $chartLabels[] = date('d/m', strtotime($row['tanggal']));
                    $chartData[] = $row['total'];
                }

                // Format angka ke Rupiah
                function formatRupiah($angka)
                {
                    return "Rp " . number_format($angka, 0, ',', '.');
                }
                ?>

                <!-- Statistik Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-xl shadow-lg card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-500 text-sm font-medium">Total Saldo</p>
                                <p class="text-2xl font-bold text-black mt-2"><?= formatRupiah($totalSaldo ?? 0); ?></p>
                                <p class="text-blue-400 text-xs mt-1">Semua rekening</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-400 rounded-full flex items-center justify-center">
                                <i class="fas fa-wallet text-black text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-xl shadow-lg card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-500 text-sm font-medium">Pemasukan Bulan Ini</p>
                                <p class="text-2xl font-bold text-black mt-2"><?= formatRupiah($totalSetoran  ?? 0); ?></p>
                                <p class="text-green-400 text-xs mt-1">Setoran siswa</p>
                            </div>
                            <div class="w-12 h-12 bg-green-400 rounded-full flex items-center justify-center">
                                <i class="fas fa-arrow-up text-black text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-xl shadow-lg card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-red-500 text-sm font-medium">Pengeluaran Bulan Ini</p>
                                <p class="text-2xl font-bold text-black mt-2"><?= formatRupiah($totalPenarikan ?? 0); ?></p>
                                <p class="text-red-400 text-xs mt-1">Penarikan siswa</p>
                            </div>
                            <div class="w-12 h-12 bg-red-400 rounded-full flex items-center justify-center">
                                <i class="fas fa-arrow-down text-black text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-xl shadow-lg card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-500 text-sm font-medium">Total Siswa</p>
                                <p class="text-2xl font-bold text-black mt-2"><?= $totalSiswa; ?></p>
                                <p class="text-purple-400 text-xs mt-1">Terdaftar</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-400 rounded-full flex items-center justify-center">
                                <i class="fas fa-users text-black text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    <!-- Quick Actions -->
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <a href="/db_tabungan/views/pengguna.php" class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg text-black text-center hover:from-blue-600 hover:to-blue-700 transition-all duration-400">
                                <i class="fas fa-user-plus text-2xl mb-2"></i>
                                <p class="font-medium">Tambah Siswa</p>
                            </a>
                            <a href="/db_tabungan/views/logtransaksi.php" class="p-4 bg-gradient-to-r from-green-500 to-green-600 rounded-lg text-black text-center hover:from-green-600 hover:to-green-700 transition-all duration-400">
                                <i class="fas fa-plus-circle text-2xl mb-2"></i>
                                <p class="font-medium">Tambah Transaksi</p>
                            </a>
                            
                        </div>
                    </div>
                                    <!-- Recent Transactions -->
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-800">Transaksi Terbaru</h3>
                        <a href="/db_tabungan/views/logtransaksi.php" class="text-blue-600 hover:text-blue-700 font-medium">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-400">
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Siswa</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Jenis</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Jumlah</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $queryRecent = "SELECT u.name, tr.transaction_type, tr.amount, tr.created_at 
                                               FROM transaksis tr 
                                               JOIN tabungans t ON tr.account_id = t.id 
                                               JOIN siswa u ON t.siswa_id = u.id 
                                               ORDER BY tr.created_at DESC LIMIT 5";
                                $resultRecent = $conn->query($queryRecent);
                                while ($row = $resultRecent->fetch_assoc()) :
                                ?>
                                <tr class="border-b border-gray-500 hover:bg-gray-50 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-black text-sm font-medium"><?= substr($row['name'], 0, 1); ?></span>
                                            </div>
                                            <span class="font-medium text-gray-800"><?= htmlspecialchars($row['name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium <?= $row['transaction_type'] == 'pemasukan' ? 'bg-green-500 text-green-800' : 'bg-red-500 text-red-800'; ?>">
                                            <?= ucfirst($row['transaction_type']); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-medium <?= $row['transaction_type'] == 'pemasukan' ? 'text-green-600' : 'text-red-600'; ?>">
                                        <?= formatRupiah($row['amount']); ?>
                                    </td>
                                    <td class="py-3 px-4 text-gray-600">
                                        <?= date('d/m/Y H:i', strtotime($row['created_at'])); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>




            <?php }; ?>
        </main>
    </div>

    <?php if (!empty($_SESSION["succes"])) { ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: "success",
                title: "Berhasil!",
                text: "<?= htmlspecialchars($_SESSION["succes"]); ?>",
                showConfirmButton: false,
                timer: 4000,
                background: '#f8fafc',
                backdrop: 'rgba(0,0,0,0.4)'
            });
            <?php unset($_SESSION["succes"]); ?>
        </script>
    <?php }

    if (!empty($_SESSION["gagal"])) : ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "<?= htmlspecialchars($_SESSION["gagal"]); ?>",
                confirmButtonColor: '#ef4444',
                background: '#f8fafc',
                backdrop: 'rgba(0,0,0,0.4)'
            });
        </script>
        <?php unset($_SESSION["gagal"]); ?>
    <?php endif; ?>

</body>
</html>