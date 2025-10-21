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
    <title>Rekap Penerimaan</title>
    <link rel="icon" type="image/png" href="assets/logo2.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <?php include "sidebar.php"; ?>

    <!-- Header -->
    <div class="fixed top-0 left-60 right-0 h-16 bg-black text-white flex items-center px-6 shadow-md z-10">
        <i class="fas fa-file-alt mr-3 text-red-500"></i>
        <span class="text-lg font-semibold">Rekap Penerimaan</span>
    </div>

    <!-- Content -->
    <div class="ml-60 pt-20 px-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Pilih Jenis Rekap Penerimaan</h1>

        <div class="flex gap-6">
            <!-- Rekap Import -->
            <a href="rekap_import.php" 
               class="flex items-center px-6 py-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition transform">
                <i class="fas fa-ship mr-3 text-xl"></i> Rekap Import
            </a>

            <!-- Rekap Lokal -->
            <a href="rekap_lokal.php" 
               class="flex items-center px-6 py-4 rounded-xl bg-gradient-to-r from-green-600 to-green-500 text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition transform">
                <i class="fas fa-warehouse mr-3 text-xl"></i> Rekap Lokal
            </a>

            <!-- Rekap Produksi -->
            <a href="rekap_produksi.php" 
               class="flex items-center px-6 py-4 rounded-xl bg-gradient-to-r from-green-600 to-green-500 text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition transform">
                <i class="fas fa-warehouse mr-3 text-xl"></i> Rekap Produksi
            </a>
        </div>
    </div>
</body>
</html>
