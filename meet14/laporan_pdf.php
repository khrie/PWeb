<?php

require('fpdf/fpdf.php');
include('koneksi.php');

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(277, 7, 'SEKOLAH MENENGAH KEJURUAN NEGERI 2 LANGSA', 0, 1, 'C');
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(277, 7, 'DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK', 0, 1, 'C');

$pdf->Cell(10, 7, '', 0, 1);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 7, 'NO', 1, 0, 'C');
$pdf->Cell(35, 7, 'NIM', 1, 0, 'C');
$pdf->Cell(117, 7, 'NAMA LENGKAP', 1, 0, 'C');
$pdf->Cell(55, 7, 'TANGGAL LAHIR', 1, 0, 'C');
$pdf->Cell(55, 7, 'NOMOR HP', 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);

$mahasiswa = mysqli_query($connect, "SELECT * FROM mahasiswa ORDER BY id ASC");
$no = 1;

while ($row = mysqli_fetch_assoc($mahasiswa)) {
    $pdf->Cell(15, 7, $no++, 1, 0, 'C');
    $pdf->Cell(35, 7, $row['nim'], 1, 0, 'C');
    $pdf->Cell(117, 7, $row['nama_lengkap'], 1, 0, 'L');
    $pdf->Cell(55, 7, $row['tanggal_lahir'], 1, 0, 'C');
    $pdf->Cell(55, 7, $row['no_hp'], 1, 1, 'C');
}

$pdf->Output('D', 'laporan-siswa-rpl.pdf');
exit;

?>
