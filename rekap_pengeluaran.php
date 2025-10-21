<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Barang Keluar</title>
    <link rel="icon" type="image/png" href="assets/logo2.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <?php include "sidebar.php"; ?>

    <!-- Header -->
    <div class="fixed top-0 left-60 right-0 h-16 bg-black text-white flex items-center px-6 shadow-md z-10">
        <i class="fas fa-dolly mr-3 text-orange-500"></i>
        <span class="text-lg font-semibold">Rekap Barang Keluar</span>
    </div>

    <!-- Content -->
    <div class="ml-60 pt-20 px-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Pilih Jenis Rekap Pengeluaran</h1>

        <div class="flex gap-6">
            <!-- Rekap Ekspor -->
            <a href="rekap_ekspor.php" 
               class="flex items-center px-6 py-4 rounded-xl bg-gradient-to-r from-orange-600 to-orange-500 text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition transform">
                <i class="fas fa-plane-departure mr-3 text-xl"></i> Rekap Ekspor
            </a>

            <!-- Rekap Lokal -->
            <a href="rekap_keluar_lokal.php" 
               class="flex items-center px-6 py-4 rounded-xl bg-gradient-to-r from-purple-600 to-purple-500 text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition transform">
                <i class="fas fa-truck-loading mr-3 text-xl"></i> Rekap Lokal
            </a>
        </div>
    </div>
</body>
</html>
