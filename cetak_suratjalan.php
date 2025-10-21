<?php
require("fpdf/fpdf.php");
include "koneksi.php";

if (isset($_GET['surat'])) {
    $nomor_surat = $_GET['surat'];

    // Ambil data berdasarkan nomor surat jalan
    $result = $conn->query("SELECT * FROM ekspor_barang WHERE nomor_surat_jalan='$nomor_surat'");
    if ($result->num_rows > 0) {

        $pdf = new FPDF();
        $pdf->AddPage();

        // Judul
        $pdf->SetFont('Arial','B',14);
        $pdf->Cell(0,10,'SURAT JALAN',0,1,'C');
        $pdf->Ln(5);

        // Info umum surat
        $rowFirst = $result->fetch_assoc();
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(40,8,'Nomor Surat Jalan',0,0);
        $pdf->Cell(70,8,': '.$rowFirst['nomor_surat_jalan'],0,1);
        $pdf->Cell(40,8,'Tanggal',0,0);
        $pdf->Cell(70,8,': '.date('d-m-Y', strtotime($rowFirst['tanggal'])),0,1);
        $pdf->Cell(40,8,'Perusahaan',0,0);
        $pdf->Cell(70,8,': '.$rowFirst['nama_perusahaan'],0,1);
        $pdf->Cell(40,8,'Tujuan Negara',0,0);
        $pdf->Cell(70,8,': '.$rowFirst['tujuan_negara'],0,1);

        $pdf->Ln(8);

        // Reset pointer ke awal data
        $result = $conn->query("SELECT * FROM ekspor_barang WHERE nomor_surat_jalan='$nomor_surat'");

        // Tabel barang
        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(10,8,'No',1,0,'C');
        $pdf->Cell(50,8,'Nama Produk',1,0,'C');
        $pdf->Cell(20,8,'Satuan',1,0,'C');
        $pdf->Cell(20,8,'Jumlah',1,0,'C');
        $pdf->Cell(90,8,'Keterangan',1,1,'C');

        $pdf->SetFont('Arial','',11);
        $no = 1;
        while($row = $result->fetch_assoc()) {
            $pdf->Cell(10,8,$no++,1,0,'C');
            $pdf->Cell(50,8,$row['nama_produk'],1,0);
            $pdf->Cell(20,8,$row['satuan'],1,0,'C');
            $pdf->Cell(20,8,$row['jumlah'],1,0,'C');
            $pdf->Cell(90,8,$row['keterangan'],1,1);
        }

        $pdf->Ln(15);
        $pdf->Cell(0,8,'Hormat Kami,',0,1,'R');
        $pdf->Ln(20);
        $pdf->Cell(0,8,'(____________________)',0,1,'R');

        $pdf->Output();
    } else {
        echo "Data tidak ditemukan!";
    }
} else {
    echo "Nomor surat jalan tidak dipilih!";
}
?>
