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

// Query data ekspor
$query = "SELECT * FROM ekspor_barang";
if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= " WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
}
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Ekspor</title>
    <link rel="icon" type="image/png" href="assets/logo2.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <?php include "sidebar.php"; ?>

    <!-- Header -->
    <div class="fixed top-0 left-60 right-0 h-16 bg-black text-white flex items-center px-6 shadow-md z-10">
        <i class="fas fa-plane-departure mr-3 text-orange-500"></i>
        <span class="text-lg font-semibold">Rekap Ekspor</span>
    </div>

    <!-- Content -->
    <div class="ml-60 pt-20 px-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Rekap Barang Ekspor</h1>

        <!-- Filter & Export -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <form method="GET" action="export_excel_ekspor.php" class="flex items-center gap-3">
                <label class="font-semibold text-gray-700">Export Data:</label>
                <input type="date" name="tanggal_awal" class="border rounded p-2" value="<?php echo $tanggal_awal; ?>">
                <span>s/d</span>
                <input type="date" name="tanggal_akhir" class="border rounded p-2" value="<?php echo $tanggal_akhir; ?>">
                <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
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
                        <th class="px-4 py-2 border">Nama Produk</th>
                        <th class="px-4 py-2 border">Jumlah</th>
                        <th class="px-4 py-2 border">Satuan</th>
                        <th class="px-4 py-2 border">Tujuan</th>
                        <th class="px-4 py-2 border">Nama Perusahaan</th>
                        <th class="px-4 py-2 border">No. Surat Jalan</th>
                        <th class="px-4 py-2 border">Keterangan</th>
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
                                    <td class='px-4 py-2 border'>{$row['nama_produk']}</td>
                                    <td class='px-4 py-2 border'>{$row['jumlah']}</td>
                                    <td class='px-4 py-2 border'>{$row['satuan']}</td>
                                    <td class='px-4 py-2 border'>{$row['tujuan_negara']}</td>
                                    <td class='px-4 py-2 border'>{$row['nama_perusahaan']}</td>
                                    <td class='px-4 py-2 border'>{$row['nomor_surat_jalan']}</td>
                                    <td class='px-4 py-2 border'>{$row['keterangan']}</td>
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
