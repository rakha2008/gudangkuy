<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
include "koneksi.php";

// Filter tanggal
$tgl_awal  = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : "";
$tgl_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : "";

// Query
$query = "SELECT * FROM produksi_masuk";
if ($tgl_awal != "" && $tgl_akhir != "") {
    $query .= " WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
} elseif ($tgl_awal != "") {
    $query .= " WHERE tanggal = '$tgl_awal'";
} elseif ($tgl_akhir != "") {
    $query .= " WHERE tanggal = '$tgl_akhir'";
}
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rekap Barang Produksi</title>
  <link rel="icon" type="image/png" href="assets/logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
  <?php include "sidebar.php"; ?>

  <!-- Header -->
  <div class="fixed top-0 left-60 right-0 h-16 bg-black text-white flex items-center px-6 shadow-md z-10">
    <i class="fas fa-industry mr-3 text-red-500"></i>
    <span class="text-lg font-semibold">Rekap Barang Masuk Produksi</span>
  </div>

  <!-- Konten -->
  <div class="ml-60 pt-20 px-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Laporan Barang Masuk Produksi</h1>

    <!-- Filter + Export -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
      <form method="GET" action="export_excel_produksi.php" class="flex items-center gap-3">
        <label class="font-semibold text-gray-700">Export Data:</label>
        <input type="date" name="tanggal_awal" class="border rounded p-2" value="<?= $tgl_awal ?>">
        <span>s/d</span>
        <input type="date" name="tanggal_akhir" class="border rounded p-2" value="<?= $tgl_akhir ?>">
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
            <th class="px-4 py-2 border">Jenis Busi</th>
            <th class="px-4 py-2 border">Jumlah</th>
            <th class="px-4 py-2 border">Satuan</th>
            <th class="px-4 py-2 border">Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if ($result && $result->num_rows > 0) {
              $no = 1;
              while ($row = $result->fetch_assoc()) {
                  echo "<tr class='hover:bg-gray-50'>
                          <td class='px-4 py-2 border text-center'>{$no}</td>
                          <td class='px-4 py-2 border text-center'>".date("d-m-Y", strtotime($row['tanggal']))."</td>
                          <td class='px-4 py-2 border'>{$row['jenis_busi']}</td>
                          <td class='px-4 py-2 border text-center'>{$row['jumlah']}</td>
                          <td class='px-4 py-2 border text-center'>{$row['satuan']}</td>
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
