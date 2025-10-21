<?php
include "koneksi.php";

// Ambil filter tanggal range
$tgl_awal  = $_GET['tanggal_awal'] ?? '';
$tgl_akhir = $_GET['tanggal_akhir'] ?? '';

// Buat kondisi WHERE
$where = "";
if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    // Jika dua-duanya diisi -> range
    $where = "WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
} elseif (!empty($tgl_awal) && empty($tgl_akhir)) {
    // Jika cuma isi tanggal awal -> persis tanggal itu
    $where = "WHERE tanggal = '$tgl_awal'";
} elseif (empty($tgl_awal) && !empty($tgl_akhir)) {
    // Jika cuma isi tanggal akhir -> persis tanggal itu
    $where = "WHERE tanggal = '$tgl_akhir'";
}

$result = $conn->query("SELECT * FROM lokal_barang $where ORDER BY tanggal ASC");

// Header agar file jadi Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Barang_Lokal_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Judul Laporan
echo "<table border='0' width='100%'>
        <tr>
            <td colspan='8' align='center'>
                <h2 style='margin:0;'>LAPORAN BARANG LOKAL</h2>";

if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    echo "<p style='margin:0;'>Periode: " . date('d-m-Y', strtotime($tgl_awal)) . " s/d " . date('d-m-Y', strtotime($tgl_akhir)) . "</p>";
} elseif (!empty($tgl_awal)) {
    echo "<p style='margin:0;'>Tanggal: " . date('d-m-Y', strtotime($tgl_awal)) . "</p>";
} elseif (!empty($tgl_akhir)) {
    echo "<p style='margin:0;'>Tanggal: " . date('d-m-Y', strtotime($tgl_akhir)) . "</p>";
}

echo       "<p style='margin:0;'>Tanggal Cetak: " . date('d-m-Y') . "</p>
                <br>
            </td>
        </tr>
      </table>";

// Tabel data
echo "<table border='1' cellspacing='0' cellpadding='5' width='100%'>
        <tr style='background-color:#2563eb; color:white; font-weight:bold; text-align:center;'>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Satuan</th>
            <th>Nama Supplier</th>
            <th>Keterangan</th>
        </tr>";

$no = 1;
$totalJumlah = 0;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td align='center'>{$no}</td>
            <td align='center'>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>
            <td>{$row['nama_barang']}</td>
            <td align='center'>{$row['jumlah']}</td>
            <td align='center'>{$row['satuan']}</td>
            <td>{$row['nama_supplier']}</td>
            <td align='center'>{$row['keterangan']}</td>
          </tr>";
    $totalJumlah += $row['jumlah'];
    $no++;
}

// Total
echo "<tr style='font-weight:bold; background:#f2f2f2;'>
        <td colspan='3' align='center'>TOTAL</td>
        <td align='center'>{$totalJumlah}</td>
        <td colspan='3'></td>
      </tr>";

echo "</table>";

// Footer tanda tangan
echo "<br><br>
      <table width='100%' style='border:0;'>
        <tr>
          <td align='right'>
            <p>......................., " . date('d-m-Y') . "</p>
             <p><b>Rakha Faiz Satria</b></p>
            <p><b>Manager Gudang</b></p><br><br><br>
            <p>(___________________)</p>
          </td>
        </tr>
      </table>";
?>
