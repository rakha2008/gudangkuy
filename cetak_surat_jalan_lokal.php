<?php
require('fpdf/fpdf.php');
include "koneksi.php";

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;

// Cari nomor surat jalan berdasarkan ID
$get = $conn->query("SELECT nomor_surat_jalan FROM lokal_keluar WHERE id=$id")->fetch_assoc();
if (!$get) {
    die("Data tidak ditemukan.");
}
$nomor_surat = $get['nomor_surat_jalan'];

// Ambil semua data barang dengan nomor surat jalan yang sama
$data = $conn->query("SELECT * FROM lokal_keluar WHERE nomor_surat_jalan='$nomor_surat'");

// Ambil info perusahaan (pakai yang pertama)
$info = $data->fetch_assoc();
$data->data_seek(0); // reset pointer hasil query

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Judul
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(190, 10, 'SURAT JALAN BARANG LOKAL', 0, 1, 'C');
$pdf->Ln(5);

// Info Surat Jalan
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(50, 8, 'Tanggal', 0, 0);
$pdf->Cell(100, 8, ': '.date('d-m-Y', strtotime($info['tanggal'])), 0, 1);

$pdf->Cell(50, 8, 'Nama Perusahaan', 0, 0);
$pdf->Cell(100, 8, ': '.$info['nama_perusahaan'], 0, 1);

$pdf->Cell(50, 8, 'Nomor Surat Jalan', 0, 0);
$pdf->Cell(100, 8, ': '.$info['nomor_surat_jalan'], 0, 1);

$pdf->Ln(8);

// Tabel Header
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(10, 8, 'No', 1, 0, 'C');
$pdf->Cell(50, 8, 'Nama Produk', 1, 0, 'C');
$pdf->Cell(25, 8, 'Satuan', 1, 0, 'C');
$pdf->Cell(25, 8, 'Jumlah', 1, 0, 'C');
$pdf->Cell(70, 8, 'Keterangan', 1, 1, 'C');

// Isi Tabel
$pdf->SetFont('Arial', '', 11);
$no = 1;
while ($row = $data->fetch_assoc()) {
    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(50, 8, $row['nama_produk'], 1, 0, 'C');
    $pdf->Cell(25, 8, $row['satuan'], 1, 0, 'C');
    $pdf->Cell(25, 8, $row['jumlah'], 1, 0, 'C');
    $pdf->Cell(70, 8, $row['keterangan'], 1, 1, 'C');
}

$pdf->Ln(20);

// Tanda tangan
$pdf->Cell(120, 8, '', 0, 0);
$pdf->Cell(60, 8, 'Hormat Kami,', 0, 1, 'C');
$pdf->Ln(20);
$pdf->Cell(120, 8, '', 0, 0);
$pdf->Cell(60, 8, '(__________________)', 0, 1, 'C');

$pdf->Output('I', 'Surat_Jalan_'.$nomor_surat.'.pdf');
