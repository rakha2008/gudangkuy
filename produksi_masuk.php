<?php
include "koneksi.php";

// Tambah Data
if (isset($_POST['tambah'])) {
    $jenis   = $_POST['jenis_busi'];
    $jumlah  = $_POST['jumlah'];
    $satuan  = $_POST['satuan'];
    $ket     = $_POST['keterangan'];
    $tanggal = date("Y-m-d");

    $sql = "INSERT INTO produksi_masuk (jenis_busi, jumlah, satuan, keterangan, tanggal)
            VALUES ('$jenis','$jumlah','$satuan','$ket','$tanggal')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='produksi_masuk.php';</script>";
    }
}

// Update Data
if (isset($_POST['update'])) {
    $id      = $_POST['id'];
    $jenis   = $_POST['jenis_busi'];
    $jumlah  = $_POST['jumlah'];
    $satuan  = $_POST['satuan'];
    $ket     = $_POST['keterangan'];
    $tanggal = date("Y-m-d");

    $sql = "UPDATE produksi_masuk SET 
                jenis_busi='$jenis', 
                jumlah='$jumlah', 
                satuan='$satuan', 
                keterangan='$ket',
                tanggal='$tanggal'
            WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil diupdate'); window.location='produksi_masuk.php';</script>";
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM produksi_masuk WHERE id=$id");
    header("Location: produksi_masuk.php");
    exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM produksi_masuk WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Barang Masuk dari Produksi</title>
  <link rel="icon" type="image/png" href="logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <?php include "sidebar.php"; ?>

  <div class="content p-6 ml-64">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">🏭 Barang Masuk dari Produksi</h2>

    <!-- Form Tambah/Edit -->
    <form method="POST" class="bg-white shadow rounded-lg p-4 mb-6">
      <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

      <div class="grid grid-cols-2 gap-4">
        <!-- Jenis Busi -->
        <select name="jenis_busi" required class="border rounded p-2">
          <option value="">-- Pilih Jenis Busi --</option>
          <option value="RG 4 HC" <?= (isset($editData['jenis_busi']) && $editData['jenis_busi']=='RG 4 HC')?'selected':'' ?>>RG 4 HC</option>
          <option value="Z 9 Y" <?= (isset($editData['jenis_busi']) && $editData['jenis_busi']=='Z 9 Y')?'selected':'' ?>>Z 9 Y</option>
          <option value="L 95 YC" <?= (isset($editData['jenis_busi']) && $editData['jenis_busi']=='L 95 YC')?'selected':'' ?>>L 95 YC</option>
          <option value="RC 9 YC 4" <?= (isset($editData['jenis_busi']) && $editData['jenis_busi']=='RC 9 YC 4')?'selected':'' ?>>RC 9 YC 4</option>
          <option value="RER 8 MC" <?= (isset($editData['jenis_busi']) && $editData['jenis_busi']=='RER 8 MC')?'selected':'' ?>>RER 8 MC</option>
        </select>

        <input type="number" name="jumlah" placeholder="Jumlah" 
          value="<?= $editData['jumlah'] ?? '' ?>" required class="border rounded p-2">

        <select name="satuan" required class="border rounded p-2">
          <option value="PCS" <?= (isset($editData['satuan']) && $editData['satuan']=='PCS')?'selected':'' ?>>PCS</option>
          <option value="BOX" <?= (isset($editData['satuan']) && $editData['satuan']=='BOX')?'selected':'' ?>>BOX</option>
        </select>

        <select name="keterangan" required class="border rounded p-2">
          <option value="OK" <?= (isset($editData['keterangan']) && $editData['keterangan']=='OK')?'selected':'' ?>>OK</option>
          <option value="TIDAK" <?= (isset($editData['keterangan']) && $editData['keterangan']=='TIDAK')?'selected':'' ?>>TIDAK</option>
        </select>

        <!-- Tanggal Otomatis -->
        <input type="text" value="<?= date('d-m-Y') ?>" readonly 
          class="border rounded p-2 bg-gray-100 text-gray-700 col-span-2">
      </div>

      <div class="mt-4">
        <?php if ($editData) { ?>
          <button type="submit" name="update" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
          <a href="produksi_masuk.php" class="ml-2 text-red-500 hover:underline">Batal</a>
        <?php } else { ?>
          <button type="submit" name="tambah" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Tambah</button>
        <?php } ?>
      </div>
    </form>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-300 rounded-lg shadow text-sm">
        <thead class="bg-red-600 text-white">
          <tr>
            <th class="px-4 py-2">No</th>
            <th class="px-4 py-2">Tanggal</th>
            <th class="px-4 py-2">Jenis Busi</th>
            <th class="px-4 py-2">Jumlah</th>
            <th class="px-4 py-2">Satuan</th>
            <th class="px-4 py-2">Keterangan</th>
            <th class="px-4 py-2 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white">
          <?php
          $no = 1;
          $result = $conn->query("SELECT * FROM produksi_masuk ORDER BY id DESC");
          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr class='border-t hover:bg-gray-50'>
                      <td class='px-4 py-2 text-center'>$no</td>
                      <td class='px-4 py-2 text-center'>".date('d-m-Y', strtotime($row['tanggal']))."</td>
                      <td class='px-4 py-2'>{$row['jenis_busi']}</td>
                      <td class='px-4 py-2 text-center'>{$row['jumlah']}</td>
                      <td class='px-4 py-2 text-center'>{$row['satuan']}</td>
                      <td class='px-4 py-2 text-center'>{$row['keterangan']}</td>
                      <td class='px-4 py-2 text-center'>
                        <a href='produksi_masuk.php?edit={$row['id']}' class='bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600'>Edit</a>
                        <a href='produksi_masuk.php?hapus={$row['id']}' class='bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 ml-1' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
                      </td>
                    </tr>";
              $no++;
            }
          } else {
            echo "<tr><td colspan='7' class='text-center py-4 text-gray-500'>Belum ada data produksi masuk</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
