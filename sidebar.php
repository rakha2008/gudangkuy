<?php 
  $page = basename($_SERVER['PHP_SELF']); 
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
  .sidebar {
    width: 250px;
    background: #000;
    color: white;
    transition: width 0.4s ease;
    overflow-x: hidden;
    overflow-y: auto;
  }
  .sidebar.collapsed {
    width: 80px;
  }

  /* Sembunyikan teks saat collapsed */
  .sidebar.collapsed .menu-text,
  .sidebar.collapsed .submenu {
    display: none !important;
  }

  .submenu {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    transform: scaleY(0.9);
    transform-origin: top;
    transition: max-height 0.4s ease, opacity 0.3s ease, transform 0.3s ease;
  }
  .submenu.open {
    max-height: 500px;
    opacity: 1;
    transform: scaleY(1);
  }

  .arrow {
    transition: transform 0.3s ease;
  }
  .arrow.rotate {
    transform: rotate(180deg);
  }

  .active-glow {
    background-color: #dc2626;
    box-shadow: 0 0 8px 1px rgba(220, 38, 38, 0.4);
    color: white !important;
  }

  .toggle-btn {
    position: absolute;
    top: 14px;
    right: 5px; /* digeser ke kiri agar pas */
    background: #dc2626;
    color: white;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.3s ease;
  }
  .toggle-btn:hover {
    transform: scale(1.1);
  }

  /* Saat collapse, sembunyikan teks logo */
  .sidebar.collapsed #logo-text {
    display: none;
  }

  /* Biar logo tetap di tengah waktu collapse */
  .sidebar.collapsed img {
    margin: auto;
  }

  /* Scrollbar halus */
  .sidebar::-webkit-scrollbar {
    width: 5px;
  }
  .sidebar::-webkit-scrollbar-thumb {
    background: #dc2626;
    border-radius: 10px;
  }
</style>

<!-- Sidebar -->
<div id="sidebar" class="sidebar fixed top-0 left-0 h-screen shadow-lg flex flex-col">
  
  <!-- Logo + Title -->
  <div class="flex items-center justify-between relative px-3 py-4 border-b border-red-600">
    <div class="flex items-center gap-2 w-full justify-center">
      <img src="assets/logo2.png" alt="Logo" class="w-10 h-10 object-contain transition-all duration-300">
      <h2 id="logo-text" class="text-xl font-bold text-red-600 whitespace-nowrap">Champion</h2>
    </div>
    <div id="toggle-btn" class="toggle-btn ">
      <i class="fas fa-angle-left"></i>
    </div>
  </div>

  <!-- Menu -->
  <ul class="flex-1 px-2 space-y-2 mt-4">
    <!-- Dashboard -->
    <li>
      <a href="dashboard.php" 
         class="block px-4 py-2 rounded-lg hover:bg-red-600 transition <?= ($page=='dashboard.php'?'active-glow':'') ?>">
        <i class="fas fa-tachometer-alt mr-2"></i> 
        <span class="menu-text">Dashboard</span>
      </a>
    </li>

    <!-- Barang Masuk -->
    <li>
      <button onclick="toggleSubmenu('masuk')" class="w-full flex justify-between items-center px-4 py-2 rounded-lg hover:bg-red-600 transition">
        <span><i class="fas fa-box mr-2"></i> <span class="menu-text">Barang Masuk</span></span>
        <span id="arrow-masuk" class="arrow">▾</span>
      </button>
      <ul id="submenu-masuk" class="submenu pl-6 mt-1 space-y-1">
        <li><a href="import.php" class="block px-3 py-1 rounded-md <?= ($page=='import.php'?'active-glow':'hover:bg-gray-700') ?>">Import</a></li>
        <li><a href="lokal_masuk.php" class="block px-3 py-1 rounded-md <?= ($page=='lokal_masuk.php'?'active-glow':'hover:bg-gray-700') ?>">Lokal</a></li>
        <li><a href="produksi_masuk.php" class="block px-3 py-1 rounded-md <?= ($page=='produksi_masuk.php'?'active-glow':'hover:bg-gray-700') ?>">Produksi</a></li>
      </ul>
    </li>

    <!-- Barang Keluar -->
    <li>
      <button onclick="toggleSubmenu('keluar')" class="w-full flex justify-between items-center px-4 py-2 rounded-lg hover:bg-red-600 transition">
        <span><i class="fas fa-dolly mr-2"></i> <span class="menu-text">Barang Keluar</span></span>
        <span id="arrow-keluar" class="arrow">▾</span>
      </button>
      <ul id="submenu-keluar" class="submenu pl-6 mt-1 space-y-1">
        <li><a href="ekspor.php" class="block px-3 py-1 rounded-md <?= ($page=='ekspor.php'?'active-glow':'hover:bg-gray-700') ?>">Ekspor</a></li>
        <li><a href="lokal_keluar.php" class="block px-3 py-1 rounded-md <?= ($page=='lokal_keluar.php'?'active-glow':'hover:bg-gray-700') ?>">Lokal</a></li>
      </ul>
    </li>

    <!-- 🧩 Stok Barang Jadi -->
    <li>
      <a href="stok_barang.php" 
         class="block px-4 py-2 rounded-lg hover:bg-red-600 transition <?= ($page=='stok_barang.php'?'active-glow':'') ?>">
        <i class="fas fa-cubes mr-2"></i> <span class="menu-text">Stok Barang Jadi</span>
      </a>
    </li>

    <!-- Laporan -->
    <li>
      <button onclick="toggleSubmenu('laporan')" class="w-full flex justify-between items-center px-4 py-2 rounded-lg hover:bg-red-600 transition">
        <span><i class="fas fa-file-alt mr-2"></i> <span class="menu-text">Laporan</span></span>
        <span id="arrow-laporan" class="arrow">▾</span>
      </button>
      <ul id="submenu-laporan" class="submenu pl-6 mt-1 space-y-1">
        <li><a href="rekap_penerimaan.php" class="block px-3 py-1 rounded-md <?= ($page=='rekap_penerimaan.php'?'active-glow':'hover:bg-gray-700') ?>">Rekap Masuk</a></li>
        <li><a href="rekap_pengeluaran.php" class="block px-3 py-1 rounded-md <?= ($page=='rekap_pengeluaran.php'?'active-glow':'hover:bg-gray-700') ?>">Rekap Keluar</a></li>
      </ul>
    </li>

    <!-- Logout -->
    <li>
      <a href="logout.php" class="block px-4 py-2 rounded-lg border border-red-600 text-red-600 hover:bg-red-600 hover:text-white transition">
        <i class="fas fa-sign-out-alt mr-2"></i> <span class="menu-text">Logout</span>
      </a>
    </li>
  </ul>
</div>

<!-- Script -->
<script>
function toggleSubmenu(menu) {
  const el = document.getElementById("submenu-" + menu);
  const arrow = document.getElementById("arrow-" + menu);
  el.classList.toggle("open");
  arrow.classList.toggle("rotate");
  localStorage.setItem("submenu-" + menu, el.classList.contains("open") ? "open" : "closed");
}

document.addEventListener("DOMContentLoaded", () => {
  ["masuk", "keluar", "laporan"].forEach(menu => {
    const status = localStorage.getItem("submenu-" + menu);
    if (status === "open") {
      document.getElementById("submenu-" + menu)?.classList.add("open");
      document.getElementById("arrow-" + menu)?.classList.add("rotate");
    }
  });

  const sidebar = document.getElementById("sidebar");
  const toggleBtn = document.getElementById("toggle-btn");

  toggleBtn.addEventListener("click", () => {
    sidebar.classList.toggle("collapsed");
    toggleBtn.querySelector("i").classList.toggle("fa-angle-left");
    toggleBtn.querySelector("i").classList.toggle("fa-angle-right");
  });
});
</script>
