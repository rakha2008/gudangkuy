<?php
include "koneksi.php";

// Tambah Data
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $satuan = $_POST['satuan'];
    $supplier = $_POST['nama_supplier'];
    $asal = $_POST['asal_negara'];
    $ket = $_POST['keterangan'];
    $tanggal = date("Y-m-d");

    $sql = "INSERT INTO import_barang (nama_barang, jumlah, satuan, nama_supplier, asal_negara, keterangan, tanggal) 
            VALUES ('$nama','$jumlah','$satuan','$supplier','$asal','$ket','$tanggal')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='import.php';</script>";
    }
}

// Update Data
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $satuan = $_POST['satuan'];
    $supplier = $_POST['nama_supplier'];
    $asal = $_POST['asal_negara'];
    $ket = $_POST['keterangan'];
    $tanggal = date("Y-m-d");

    $sql = "UPDATE import_barang SET 
                nama_barang='$nama', 
                jumlah='$jumlah', 
                satuan='$satuan',
                nama_supplier='$supplier',
                asal_negara='$asal', 
                keterangan='$ket',
                tanggal='$tanggal'
            WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil diupdate'); window.location='import.php';</script>";
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM import_barang WHERE id=$id");
    header("Location: import.php");
    exit;
}

// Ambil Data untuk Edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM import_barang WHERE id=$id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Barang Import</title>
  <link rel="icon" type="image/png" href="assets/logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <?php include "sidebar.php"; ?>

  <div class="content p-6 ml-64">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">📦 Barang Import</h2>

    

    <!-- 🔹 Form Tambah / Edit CRUD -->
    <form method="POST" class="bg-white shadow rounded-lg p-4 mb-6">
      <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

      <div class="grid grid-cols-2 gap-4">
        <select name="nama_barang" required class="border rounded p-2">
          <option value="Gasket" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Gasket')?'selected':'' ?>>Gasket</option>
          <option value="Insolator" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Insolator')?'selected':'' ?>>Insolator</option>
          <option value="Terminal Nut" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Terminal Nut')?'selected':'' ?>>Terminal Nut</option>
          <option value="Spring" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Spring')?'selected':'' ?>>Spring</option>
          <option value="Resistor" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Resistor')?'selected':'' ?>>Resistor</option>
          <option value="Center Electrode" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Center Electrode')?'selected':'' ?>>Center Electrode</option>
          <option value="Silment Powder" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Silment Powder')?'selected':'' ?>>Silment Powder</option>
          <option value="Nickle Wire" <?= (isset($editData['nama_barang']) && $editData['nama_barang']=='Nickle Wire')?'selected':'' ?>>Nickle Wire</option>
        </select>

        <input type="number" name="jumlah" placeholder="Jumlah"
          value="<?= $editData['jumlah'] ?? '' ?>" required
          class="border rounded p-2">

        <select name="satuan" required class="border rounded p-2">
          <option value="PCS" <?= (isset($editData['satuan']) && $editData['satuan']=='PCS')?'selected':'' ?>>PCS</option>
          <option value="BOX" <?= (isset($editData['satuan']) && $editData['satuan']=='BOX')?'selected':'' ?>>BOX</option>
          <option value="METER" <?= (isset($editData['satuan']) && $editData['satuan']=='METER')?'selected':'' ?>>METER</option>
        </select>

        <input type="text" name="nama_supplier" placeholder="Nama Supplier"
          value="<?= $editData['nama_supplier'] ?? '' ?>" required
          class="border rounded p-2">

        <input type="text" name="asal_negara" placeholder="Asal Negara"
          value="<?= $editData['asal_negara'] ?? '' ?>" required
          class="border rounded p-2">

        <select name="keterangan" required class="border rounded p-2">
          <option value="OK" <?= (isset($editData['keterangan']) && $editData['keterangan']=='OK')?'selected':'' ?>>OK</option>
          <option value="TIDAK" <?= (isset($editData['keterangan']) && $editData['keterangan']=='TIDAK')?'selected':'' ?>>TIDAK</option>
        </select>

        <input type="text" value="<?= date('d-m-Y') ?>" readonly class="border rounded p-2 bg-gray-100 text-gray-700">
      </div>

      <div class="mt-4">
        <?php if ($editData) { ?>
          <button type="submit" name="update" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
          <a href="import.php" class="ml-2 text-red-500 hover:underline">Batal</a>
        <?php } else { ?>
          <button type="submit" name="tambah" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Tambah</button>
        <?php } ?>
      </div>
    </form>

    <!-- 🔹 Tabel Data -->
    
<div class="overflow-x-auto mt-6">
  <table class="min-w-full border border-gray-300 rounded-lg shadow text-sm">
    <thead class="bg-red-600 text-white">
      <tr>
        <th class="px-3 py-2">No</th>
        <th class="px-3 py-2 whitespace-nowrap">Tanggal</th>
        <th class="px-3 py-2 whitespace-nowrap">Nama Barang</th>
        <th class="px-3 py-2 whitespace-nowrap">Jumlah</th>
        <th class="px-3 py-2 whitespace-nowrap">Satuan</th>
        <th class="px-3 py-2 whitespace-nowrap">Nama Supplier</th>
        <th class="px-3 py-2 whitespace-nowrap">Asal Negara</th>
        <th class="px-3 py-2 whitespace-nowrap">Keterangan</th>
        <th class="px-3 py-2">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $result = $conn->query("SELECT * FROM import_barang ORDER BY id DESC");
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr class='border-t hover:bg-gray-50 ".($no%2==0?'bg-gray-50':'bg-white')."'>
                  <td class='px-3 py-2 text-center'>{$no}</td>
                  <td class='px-3 py-2 text-center whitespace-nowrap'>".date('d-m-Y', strtotime($row['tanggal']))."</td>
                  <td class='px-3 py-2'>{$row['nama_barang']}</td>
                  <td class='px-3 py-2 text-center'>{$row['jumlah']}</td>
                  <td class='px-3 py-2 text-center'>{$row['satuan']}</td>
                  <td class='px-3 py-2'>{$row['nama_supplier']}</td>
                  <td class='px-3 py-2'>{$row['asal_negara']}</td>
                  <td class='px-3 py-2 text-center'>{$row['keterangan']}</td>
                  <td class='px-3 py-2 text-center'>
                    <a href='import.php?edit={$row['id']}'
                       class='bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600'>Edit</a>
                    <a href='import.php?hapus={$row['id']}'
                       class='bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 ml-1'
                       onclick=\"return confirm('Hapus data ini?')\">Hapus</a>
                  </td>
                </tr>";
          $no++;
        }
      } else {
        echo "<tr><td colspan='9' class='px-3 py-4 text-center text-gray-500'>Belum ada data</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

  </div>
</body>
</html>
