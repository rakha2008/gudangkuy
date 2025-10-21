<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
include "koneksi.php";


// Hitung data dari database
$import = $conn->query("SELECT COUNT(*) as jml FROM import_barang")->fetch_assoc()['jml'];
$lokal_masuk = $conn->query("SELECT COUNT(*) as jml FROM lokal_barang")->fetch_assoc()['jml'];
$ekspor = $conn->query("SELECT COUNT(*) as jml FROM ekspor_barang")->fetch_assoc()['jml'];
$lokal_keluar = $conn->query("SELECT COUNT(*) as jml FROM lokal_keluar")->fetch_assoc()['jml'];

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Champion Gudang</title>
  <link rel="icon" type="image/png" href="assets/logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet"/>
</head>
<body class="bg-gray-100 flex">

  <!-- Sidebar -->
  <?php include "sidebar.php"; ?>

  <!-- Konten -->
  <div class="ml-56 p-6 w-full">
    <!-- Topbar -->
    <div class="flex justify-between items-center bg-red-600 text-white px-6 py-3 rounded-lg shadow">
      <h3 class="text-lg font-semibold">
        Selamat Datang, <?php echo $_SESSION['username']; ?> 👋
      </h3>
      <a href="logout.php" 
         class="bg-black hover:bg-gray-800 px-4 py-2 rounded-lg text-sm font-semibold transition">
        Logout
      </a>
    </div>

    <!-- Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
  <div class="bg-white p-6 rounded-xl shadow-lg flex flex-col items-center">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">📊 Barang Masuk</h3>
    <canvas id="chartMasuk" class="w-64 h-64"></canvas>
  </div>

  <div class="bg-white p-6 rounded-xl shadow-lg flex flex-col items-center">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">📦 Barang Keluar</h3>
    <canvas id="chartKeluar" class="w-64 h-64"></canvas>
  </div>

  <!-- Foto di samping -->
  <div class="flex justify-center items-center">
    <img src="assets/champion.jpg" alt="Alur Produksi" 
         class="max-w-sm w-full rounded-lg shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl">
  </div>
</div>


  <script>
    // Animasi AOS
    AOS.init({
      duration: 800,
      once: true
    });

    // Chart Barang Masuk
    new Chart(document.getElementById('chartMasuk'), {
      type: 'doughnut',
      data: {
        labels: ['Import', 'Lokal'],
        datasets: [{
          data: [<?= $import ?>, <?= $lokal_masuk ?>],
          backgroundColor: ['#2563eb', '#16a34a']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        animation: { animateScale: true, animateRotate: true }
      }
    });

    // Chart Barang Keluar
    new Chart(document.getElementById('chartKeluar'), {
      type: 'doughnut',
      data: {
        labels: ['Ekspor', 'Lokal'],
        datasets: [{
          data: [<?= $ekspor ?>, <?= $lokal_keluar ?>],
          backgroundColor: ['#dc2626', '#f59e0b']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        animation: { animateScale: true, animateRotate: true }
      }
    });
  </script>
</body>
</html>
