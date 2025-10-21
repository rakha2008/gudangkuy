<?php
include "koneksi.php";

// Tambah Data
if (isset($_POST['tambah'])) {
    $produk   = $_POST['nama_produk'];
    $satuan   = $_POST['satuan'];
    $tujuan   = $_POST['tujuan_negara'];
    $jumlah   = $_POST['jumlah'];
    $perusahaan = $_POST['nama_perusahaan'];
    $surat    = $_POST['nomor_surat_jalan'];
    $keterangan = $_POST['keterangan'];
    $tanggal  = date("Y-m-d");

    $sql = "INSERT INTO ekspor_barang (nama_produk, satuan, tujuan_negara, jumlah, nama_perusahaan, nomor_surat_jalan, tanggal, keterangan) 
            VALUES ('$produk','$satuan','$tujuan','$jumlah','$perusahaan','$surat','$tanggal','$keterangan')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='ekspor.php';</script>";
    }
}

// Update Data
if (isset($_POST['update'])) {
    $id      = $_POST['id'];
    $produk  = $_POST['nama_produk'];
    $satuan  = $_POST['satuan'];
    $tujuan  = $_POST['tujuan_negara'];
    $jumlah  = $_POST['jumlah'];
    $perusahaan = $_POST['nama_perusahaan'];
    $surat   = $_POST['nomor_surat_jalan'];
    $keterangan = $_POST['keterangan'];
    $tanggal = date("Y-m-d");

    $sql = "UPDATE ekspor_barang SET 
                nama_produk='$produk',
                satuan='$satuan',
                tujuan_negara='$tujuan',
                jumlah='$jumlah',
                nama_perusahaan='$perusahaan',
                nomor_surat_jalan='$surat',
                tanggal='$tanggal',
                keterangan='$keterangan'
            WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil diupdate'); window.location='ekspor.php';</script>";
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus']; // biar aman dari SQL injection
    if ($conn->query("DELETE FROM ekspor_barang WHERE id=$id")) {
        echo "<script>alert('Data berhasil dihapus'); window.location='ekspor.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location='ekspor.php';</script>";
    }
    exit;
}


// Ambil Data untuk Edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM ekspor_barang WHERE id=$id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Barang Keluar (Ekspor)</title>
  <link rel="icon" type="image/png" href="assets/logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <?php include "sidebar.php"; ?>

  <div class="content p-6 ml-64">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">🚢 Barang Keluar (Ekspor)</h2>

    <!-- Form Tambah / Edit -->
    <form method="POST" class="bg-white shadow rounded-lg p-4 mb-6">
      <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

      <div class="grid grid-cols-2 gap-4">
        <!-- Nama Produk -->
        <select name="nama_produk" required class="border rounded p-2">
          <option value="RG 4 HC" <?= (isset($editData['nama_produk']) && $editData['nama_produk']=='RG 4 HC')?'selected':'' ?>>RG 4 HC</option>
          <option value="Z 9 Y" <?= (isset($editData['nama_produk']) && $editData['nama_produk']=='Z 9 Y')?'selected':'' ?>>Z 9 Y</option>
          <option value="L 95 YC" <?= (isset($editData['nama_produk']) && $editData['nama_produk']=='L 95 YC')?'selected':'' ?>>L 95 YC</option>
          <option value="RC 9 YC 4" <?= (isset($editData['nama_produk']) && $editData['nama_produk']=='RC 9 YC 4')?'selected':'' ?>>RC 9 YC 4</option>
          <option value="RER 8 MC" <?= (isset($editData['nama_produk']) && $editData['nama_produk']=='RER 8 MC')?'selected':'' ?>>RER 8 MC</option>
        </select>

        <select name="satuan" required class="border rounded p-2">
          <option value="PCS" <?= (isset($editData['satuan']) && $editData['satuan']=='PCS')?'selected':'' ?>>PCS</option>
          <option value="BOX" <?= (isset($editData['satuan']) && $editData['satuan']=='BOX')?'selected':'' ?>>BOX</option>
        </select>

        <input type="text" name="tujuan_negara" placeholder="Tujuan Negara"
          value="<?= $editData['tujuan_negara'] ?? '' ?>" required
          class="border rounded p-2">

        <input type="number" name="jumlah" placeholder="Jumlah"
          value="<?= $editData['jumlah'] ?? '' ?>" required
          class="border rounded p-2">

        <input type="text" name="nama_perusahaan" placeholder="Nama Perusahaan"
          value="<?= $editData['nama_perusahaan'] ?? '' ?>" required
          class="border rounded p-2">

        <input type="text" name="nomor_surat_jalan" placeholder="Nomor Surat Jalan"
          value="<?= $editData['nomor_surat_jalan'] ?? '' ?>" required
          class="border rounded p-2">

        <!-- Keterangan -->
        <textarea name="keterangan" placeholder="Keterangan"
          class="border rounded p-2 col-span-2"><?= $editData['keterangan'] ?? '' ?></textarea>

        <!-- Tanggal otomatis -->
        <input type="text" value="<?= date('d-m-Y') ?>" readonly 
          class="border rounded p-2 bg-gray-100 text-gray-700 col-span-2">
      </div>

      <div class="mt-4">
        <?php if ($editData) { ?>
          <button type="submit" name="update" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
          <a href="ekspor.php" class="ml-2 text-red-500 hover:underline">Batal</a>
        <?php } else { ?>
          <button type="submit" name="tambah" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Tambah</button>
        <?php } ?>
      </div>
    </form>

    <!-- Tabel Data -->
    <div class="overflow-x-auto mt-6">
      <table class="min-w-full border border-gray-300 rounded-lg shadow text-sm">
        <thead class="bg-red-600 text-white">
          <tr>
            <th class="px-3 py-2">No</th>
            <th class="px-3 py-2 whitespace-nowrap">Tanggal</th>
            <th class="px-3 py-2 whitespace-nowrap">Nama Produk</th>
            <th class="px-3 py-2 whitespace-nowrap">Satuan</th>
            <th class="px-3 py-2 whitespace-nowrap">Jumlah</th>
            <th class="px-3 py-2 whitespace-nowrap">Tujuan Negara</th>
            <th class="px-3 py-2 whitespace-nowrap">Nama Perusahaan</th>
            <th class="px-3 py-2 whitespace-nowrap">No. Surat Jalan</th>
            <th class="px-3 py-2 whitespace-nowrap">Keterangan</th>
            <th class="px-3 py-2 whitespace-nowrap">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $result = $conn->query("SELECT * FROM ekspor_barang ORDER BY id DESC");
          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr class='border-t hover:bg-gray-50 ".($no%2==0?'bg-gray-50':'bg-white')."'>
                      <td class='px-3 py-2 text-center'>".$no++."</td>
                      <td class='px-3 py-2 text-center whitespace-nowrap'>".date('d-m-Y', strtotime($row['tanggal']))."</td>
                      <td class='px-3 py-2'>".$row['nama_produk']."</td>
                      <td class='px-3 py-2 text-center'>".$row['satuan']."</td>
                      <td class='px-3 py-2 text-center'>".$row['jumlah']."</td>
                      <td class='px-3 py-2'>".$row['tujuan_negara']."</td>
                      <td class='px-3 py-2'>".$row['nama_perusahaan']."</td>
                      <td class='px-3 py-2 whitespace-nowrap'>".$row['nomor_surat_jalan']."</td>
                      <td class='px-3 py-2'>".$row['keterangan']."</td>
                      <td class='px-3 py-2 text-center'>
                      <div class='flex justify-center gap-2'>
                        <a href='ekspor.php?edit=".$row['id']."' 
                          class='bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm'>
                                 Edit
                         </a>
                         <a href='ekspor.php?hapus=".$row['id']."' 
                          class='bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm'
                          onclick=\"return confirm('Hapus data ini?')\">
                                   Hapus
                           </a>
                          <a href='cetak_suratjalan.php?surat=".$row['nomor_surat_jalan']."' 
                           target='_blank'
                              class='bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm'>
                              Cetak
                            </a>
                          </div>
                        </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='10' class='px-3 py-4 text-center text-gray-500'>Belum ada data ekspor</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

  </div>
</body>
</html>
