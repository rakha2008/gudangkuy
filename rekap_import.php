<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// Filter range tanggal
$tanggal_awal  = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : "";
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : "";

// Query data import
$query = "SELECT * FROM import_barang";
if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= " WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
}
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Import</title>
    <link rel="icon" type="image/png" href="assets/logo2.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <?php include "sidebar.php"; ?>

    <!-- Header -->
    <div class="fixed top-0 left-60 right-0 h-16 bg-black text-white flex items-center px-6 shadow-md z-10">
        <i class="fas fa-ship mr-3 text-red-500"></i>
        <span class="text-lg font-semibold">Rekap Import</span>
    </div>

    <!-- Content -->
    <div class="ml-60 pt-20 px-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Rekap Barang Import</h1>

        <!-- Filter & Export -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <form method="GET" action="export_excel.php" class="flex items-center gap-3">
                <label class="font-semibold text-gray-700">Export Data:</label>
                <input type="date" name="tanggal_awal" class="border rounded p-2">
                <span>s/d</span>
                <input type="date" name="tanggal_akhir" class="border rounded p-2">
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                         📤 Export Excel
              </button>
            </form>

        </div>

        <!-- Tabel Data -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">No</th>
                        <th class="px-4 py-2 border">Tanggal</th>
                        <th class="px-4 py-2 border">Nama Barang</th>
                        <th class="px-4 py-2 border">Jumlah</th>
                        <th class="px-4 py-2 border">Satuan</th>
                        <th class="px-4 py-2 border">Supplier</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0) {
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr class='hover:bg-gray-50'>
                                    <td class='px-4 py-2 border'>{$no}</td>
                                    <td class='px-4 py-2 border'>".date("d-m-Y", strtotime($row['tanggal']))."</td>
                                    <td class='px-4 py-2 border'>{$row['nama_barang']}</td>
                                    <td class='px-4 py-2 border'>{$row['jumlah']}</td>
                                    <td class='px-4 py-2 border'>{$row['satuan']}</td>
                                    <td class='px-4 py-2 border'>{$row['nama_supplier']}</td>
                                  </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-4 text-gray-500'>Tidak ada data</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
