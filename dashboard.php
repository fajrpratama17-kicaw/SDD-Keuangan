<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include "koneksi.php";

$masuk = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(jumlah) total FROM pemasukan"
    )
);

$keluar = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(jumlah) total FROM pengeluaran"
    )
);

$totalMasuk = $masuk['total'] ?? 0;
$totalKeluar = $keluar['total'] ?? 0;

$saldo = $totalMasuk - $totalKeluar;
$tahunSekarang = date('Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SDD Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print, header, nav {
                display: none !important;
            }
            body {
                background-color: white !important;
            }
            .grid {
                display: flex !important;
                flex-wrap: wrap !important;
            }
            .grid > div {
                flex: 1 1 45% !important;
                margin: 10px !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <header class="bg-emerald-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <div class="bg-white p-1 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold leading-tight">SDD Keuangan</h1>
                        <p class="text-xs text-emerald-100">Sistem Dompet Digital</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium"><?= $_SESSION['username']; ?></span>
                    </div>
                    <a href="logout.php" class="bg-emerald-700 hover:bg-emerald-800 px-3 py-1.5 rounded text-xs transition">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ul class="flex space-x-8 h-12 items-center text-sm font-medium text-gray-600">
                <li><a href="dashboard.php" class="text-emerald-600 border-b-2 border-emerald-600 py-3">Dashboard</a></li>
                <li><a href="pemasukan.php" class="hover:text-emerald-600 transition py-3">Pemasukan</a></li>
                <li><a href="pengeluaran.php" class="hover:text-emerald-600 transition py-3">Pengeluaran</a></li>
            </ul>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="flex justify-between items-end mb-6 border-b pb-4">
            <div class="flex items-baseline gap-3">
                <h2 class="text-2xl font-normal text-gray-800">Dashboard</h2>
                <span class="text-sm text-gray-400 no-print">Selamat Datang di SDD Keuangan BRO!!!!
                    Dijamin Aman dan Nyaman, Tidak Ada yang Bisa Hack Sistem Ini, Karena Sistem Ini Sangat Canggih dan Aman. Jangan Lupa Untuk Selalu Update Sistem Ini Agar Tetap Aman dan Nyaman. Terima Kasih Telah Menggunakan SDD Keuangan BRO!!!!</span>
                </span>
            </div>
            <div class="text-sm text-gray-500 no-print">
                Home > <span class="text-gray-800">Dashboard</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <div class="bg-blue-500 rounded-lg shadow-md p-6 text-white flex items-center justify-between">
                <div class="bg-white/20 p-4 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-blue-100 text-sm mb-1">Tahun<br>Anggaran Aktif</p>
                    <h3 class="text-3xl font-bold"><?= $tahunSekarang; ?></h3>
                </div>
            </div>

            <div class="bg-green-500 rounded-lg shadow-md p-6 text-white flex items-center justify-between">
                <div class="bg-white/20 p-4 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-green-100 text-sm mb-1">Total<br>Pengeluaran</p>
                    <h3 class="text-2xl font-bold">Rp <?= number_format($totalKeluar, 0, ",", "."); ?></h3>
                </div>
            </div>

            <div class="bg-yellow-500 rounded-lg shadow-md p-6 text-white flex items-center justify-between">
                <div class="bg-white/20 p-4 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-yellow-100 text-sm mb-1">Total<br>Pemasukan</p>
                    <h3 class="text-2xl font-bold">Rp <?= number_format($totalMasuk, 0, ",", "."); ?></h3>
                </div>
            </div>

            <div class="bg-indigo-500 rounded-lg shadow-md p-6 text-white flex items-center justify-between">
                <div class="bg-white/20 p-4 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-indigo-100 text-sm mb-1">Total<br>Saldo Akhir</p>
                    <h3 class="text-2xl font-bold">Rp <?= number_format($saldo, 0, ",", "."); ?></h3>
                </div>
            </div>

        </div>

        <div class="mt-8 bg-white p-6 rounded-lg shadow-sm border border-gray-200 no-print">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Export Laporan Keuangan</h3>
            <div class="flex gap-4">
                <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-md text-sm font-medium transition flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak PDF
                </button>
                <a href="export_excel.php" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-md text-sm font-medium transition flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

    </main>

</body>
</html>