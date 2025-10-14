<?php
include "../fpdf186/fpdf.php";
include "../koneksi.php";

$pdf = new FPDF('L', 'mm', array(215, 330));
$pdf-> AddPage('');

// Menyiapkan font dan judul laporan
$pdf->SetFont('Times', 'B',12);
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$startDateObj = new DateTime($start_date);
$endDateObj = new DateTime($end_date);
$monthName = $startDateObj->format('F'); // Nama bulan dari tanggal awal

$pdf->Cell(0, 5, 'Lembar Kerja Pemeriksaan Coombs Tes', '0', '1', 'C', false);
$pdf->Ln(0);
$pdf->Cell(0, 5, 'Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan ' . ucwords(strtolower($monthName)) . ' ' . $startDateObj->format('Y'), '0', '1', 'C', false);
$pdf->Ln(3);

// Menyiapkan header tabel
$pdf->SetFont('Times','B',9);
$pdf->Cell(6,15,'No',1,0,'C');
$pdf->Cell(18,15,'Tanggal',1,0,'C');
$pdf->Cell(45,15,'Nama Pasien',1,0,'C');
$pdf->Cell(18,15,'No. RMK',1,0,'C');
$pdf->Cell(35,15,'Ruangan',1,0,'C');
$pdf->Cell(16,15,'Umur',1,0,'C');
$pdf->Cell(48,15,'Diagnosa',1,0,'C');
$pdf->Cell(52,15,'Dokter Yang Meminta',1,0,'C');
$pdf->Cell(22,15,'Nomor',1,0,'C');
$pdf->Cell(22,15,'Hasil',1,0,'C');
$pdf->Cell(25,15,'Status',1,0,'C');
$pdf->Ln(7);

$pdf->Cell(6,5,'',0,0,'C');
$pdf->Cell(18,8,'Permintaan',0,0,'C');
$pdf->Cell(45,5,'',0,0,'C');
$pdf->Cell(18,5,'',0,0,'C');
$pdf->Cell(35,5,'',0,0,'C');
$pdf->Cell(16,5,'',0,0,'C');
$pdf->Cell(48,5,'',0,0,'C');
$pdf->Cell(52,5,'',0,0,'C');
$pdf->Cell(22,7,'Pemeriksaan',0,0,'C');
$pdf->Cell(22,5,'',0,0,'C');
$pdf->Cell(25,5,'',0,0,'C');
$pdf->Ln(3);

$pdf->Cell(6,5,'',0,0,'C');
$pdf->Cell(18,5,'',0,0,'C');
$pdf->Cell(45,5,'',0,0,'C');
$pdf->Cell(18,5,'',0,0,'C');
$pdf->Cell(35,5,'',0,0,'C');
$pdf->Cell(16,5,'',0,0,'C');
$pdf->Cell(48,5,'',0,0,'C');
$pdf->Cell(52,5,'',0,0,'C');
$pdf->Cell(22,7,'(No. Lab)',0,0,'C');
$pdf->Cell(22,5,'',0,0,'C');
$pdf->Cell(25,5,'',0,0,'C');
$pdf->Ln(0);

// Ambil dan hitung total pasien
$total_pasien = 0;
$query = "SELECT * FROM tbl_coombtes";

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);

while($data = mysqli_fetch_array($tampil)) {
    $total_pasien++;
    $pdf->Ln(5);
    $pdf->SetFont('Times','',9);
    $pdf->Cell(6,5,$data['id_coombtes'],1,0,'C');
    $pdf->Cell(18,5,$data['tanggal'],1,0,'C');
    $pdf->Cell(45,5,$data['nama_pasien'],1,0,'C');
    $pdf->Cell(18,5,$data['no_rmk'],1,0,'C');
    $pdf->Cell(35,5,$data['ruangan'],1,0,'C');
    $pdf->Cell(16,5,$data['umur'],1,0,'C');
    $pdf->Cell(48,5,$data['diagnosa'],1,0,'C');
    $pdf->Cell(52,5,$data['dokter'],1,0,'C');
    $pdf->Cell(22,5,$data['no_pemeriksaan'],1,0,'C');
    $pdf->Cell(22,5,$data['hasil'],1,0,'C');
    $pdf->Cell(25,5,$data['status'],1,0,'C');
}

// Menampilkan total pasien di footer
$pdf->Ln(5);
$pdf->SetFont('Times', 'B', 10);
$pdf->Cell(282, 5, 'Total Pasien', 1, 0, 'C');
$pdf->Cell(25, 5,$total_pasien, 1, 0, 'C');

// Menambahkan ruang untuk tanda tangan
$pdf->Ln(10); // Add space before the signature
$pdf->SetFont('Times', '', 9);
$pdf->Cell(0, 5, 'Kepala Ruangan Instalasi UTDRS', 0, 1, 'R');
$imagePath = '../assets/images/sri.png'; // Replace with your image path
$pdf->Image($imagePath, 288, $pdf->GetY(), 20);
$pdf->Ln(20);
$pdf->Cell(0, 5, 'Sri Normayani, A.Md AK, SKM', 0, 1, 'R');
$pdf->Cell(0, 5, 'NIP. 19730723 199311 2 001', 0, 1, 'R');

// Output PDF
$pdf->Output('I', 'Lembar Kerja Coomb Tes ' . $startDateObj->format('Y-m-d') . ' sampai ' . $endDateObj->format('Y-m-d') . '.pdf');
?>
