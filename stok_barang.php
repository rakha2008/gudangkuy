<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit;
}
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Stok Barang Jadi - Champion Gudang</title>
  <link rel="icon" type="image/png" href="assets/logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

  <?php include "sidebar.php"; ?>

  <div class="content p-6 ml-64">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
        <i class="fas fa-boxes text-red-600"></i> Stok Barang Jadi (Busi)
      </h2>

      <div class="text-sm text-gray-600">
        Diproduksi: <span class="font-semibold"><?= date('d-m-Y') ?></span>
      </div>
    </div>

    <div class="bg-white shadow rounded-lg p-4 mb-6">
      <p class="text-sm text-gray-600">Halaman ini menampilkan stok akhir tiap jenis busi (masuk dari produksi dikurangi keluar ke lokal & ekspor).</p>
    </div>

    <div class="bg-white shadow rounded-lg p-4">
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-red-600 text-white">
            <tr>
              <th class="px-4 py-2 text-center">No</th>
              <th class="px-4 py-2">Nama Produk</th>
              <th class="px-4 py-2 text-center">Satuan</th>
              <th class="px-4 py-2 text-center">Total Masuk</th>
              <th class="px-4 py-2 text-center">Total Keluar</th>
              <th class="px-4 py-2 text-center">Sisa Stok</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y">
<?php
// Ambil daftar produk dari semua tabel yang relevan
$sqlProducts = "
  SELECT produk FROM (
    SELECT DISTINCT jenis_busi AS produk FROM produksi_masuk
    UNION
    SELECT DISTINCT nama_produk AS produk FROM ekspor_barang
    UNION
    SELECT DISTINCT nama_produk AS produk FROM lokal_keluar
  ) AS all_produk
  ORDER BY produk
";
$resProducts = $conn->query($sqlProducts);

$no = 1;
if ($resProducts && $resProducts->num_rows > 0) {
  while ($p = $resProducts->fetch_assoc()) {
    $produk = $p['produk'];
    $esc = $conn->real_escape_string($produk);

    // total masuk dari produksi
    $total_masuk = 0;
    $q1 = $conn->query("SELECT SUM(jumlah) AS total FROM produksi_masuk WHERE jenis_busi='$esc'");
    if ($q1 && $row1 = $q1->fetch_assoc()) {
      $total_masuk = (int)$row1['total'];
    }

    // total ekspor keluar
    $total_ekspor = 0;
    $q2 = $conn->query("SELECT SUM(jumlah) AS total FROM ekspor_barang WHERE nama_produk='$esc'");
    if ($q2 && $row2 = $q2->fetch_assoc()) {
      $total_ekspor = (int)$row2['total'];
    }

    // total lokal keluar
    $total_lokal = 0;
    $q3 = $conn->query("SELECT SUM(jumlah) AS total FROM lokal_keluar WHERE nama_produk='$esc'");
    if ($q3 && $row3 = $q3->fetch_assoc()) {
      $total_lokal = (int)$row3['total'];
    }

    $total_keluar = $total_ekspor + $total_lokal;
    $stok_sisa = $total_masuk - $total_keluar;

    // ambil satuan
    $satuan = '';
    $sq = $conn->query("SELECT satuan FROM produksi_masuk WHERE jenis_busi='$esc' LIMIT 1");
    if ($sq && $sq->num_rows > 0) {
      $satuan = $sq->fetch_assoc()['satuan'];
    } else {
      $sq2 = $conn->query("SELECT satuan FROM ekspor_barang WHERE nama_produk='$esc' LIMIT 1");
      if ($sq2 && $sq2->num_rows > 0) {
        $satuan = $sq2->fetch_assoc()['satuan'];
      } else {
        $sq3 = $conn->query("SELECT satuan FROM lokal_keluar WHERE nama_produk='$esc' LIMIT 1");
        if ($sq3 && $sq3->num_rows > 0) {
          $satuan = $sq3->fetch_assoc()['satuan'];
        }
      }
    }

    // Warna stok
    $stokColor = ($stok_sisa <= 10) ? 'text-red-600 font-semibold' : 'text-green-600 font-semibold';
    $rowBg = ($stok_sisa <= 10) ? 'bg-red-50' : '';

    echo "<tr class='hover:bg-gray-50 $rowBg'>
            <td class='px-4 py-3 text-center'>{$no}</td>
            <td class='px-4 py-3'>{$produk}</td>
            <td class='px-4 py-3 text-center'>{$satuan}</td>
            <td class='px-4 py-3 text-center'>{$total_masuk}</td>
            <td class='px-4 py-3 text-center'>{$total_keluar}</td>
            <td class='px-4 py-3 text-center {$stokColor}'>{$stok_sisa}</td>
          </tr>";
    $no++;
  }
} else {
  echo "<tr><td colspan='6' class='px-4 py-6 text-center text-gray-500'>Belum ada data stok</td></tr>";
}
?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>
</html>
