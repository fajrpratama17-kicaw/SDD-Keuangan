<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include "koneksi.php";

$data = mysqli_query(
    $conn,
    "SELECT * FROM pengeluaran ORDER BY tanggal DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengeluaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

    <div class="max-w-6xl mx-auto mt-8 p-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Data Pengeluaran</h2>
            <div>
                <a href="dashboard.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded mr-2 transition">Kembali</a>
                <a href="tambah_pengeluaran.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">+ Tambah Data</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full text-left border-collapse">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-gray-600 font-bold text-sm">No</th>
                        <th class="px-6 py-3 text-gray-600 font-bold text-sm">Tanggal</th>
                        <th class="px-6 py-3 text-gray-600 font-bold text-sm">Keterangan</th>
                        <th class="px-6 py-3 text-gray-600 font-bold text-sm">Jumlah</th>
                        <th class="px-6 py-3 text-gray-600 font-bold text-sm text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4"><?= $no++; ?></td>
                            <td class="px-6 py-4"><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                            <td class="px-6 py-4"><?= $row['keterangan']; ?></td>
                            <td class="px-6 py-4 font-semibold text-red-600">Rp <?= number_format($row['jumlah'], 0, ",", "."); ?></td>
                            <td class="px-6 py-4 text-center">
                                <a href="edit_pengeluaran.php?id=<?= $row['id']; ?>" class="text-yellow-500 hover:text-yellow-700 font-medium mr-3">Edit</a>
                                <a href="hapus_pengeluaran.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="text-red-500 hover:text-red-700 font-medium">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <?php if(mysqli_num_rows($data) == 0) { ?>
                <div class="p-6 text-center text-gray-500">Belum ada data pengeluaran.</div>
            <?php } ?>
        </div>
    </div>

</body>
</html>