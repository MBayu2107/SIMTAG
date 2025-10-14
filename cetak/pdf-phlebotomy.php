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

$pdf->Cell(0, 5, 'Lembar Kerja Pemeriksaan Phlebotomy', '0', '1', 'C', false);
$pdf->Ln(0);
$pdf->Cell(0, 5, 'Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan ' . ucwords(strtolower($monthName)) . ' ' . $startDateObj->format('Y'), '0', '1', 'C', false);
$pdf->Ln(3);

// Menyiapkan header tabel
$pdf->SetFont('Times','B',9);
$pdf->Cell(6,19,'No',1,0,'C');
$pdf->Cell(20,19,'Tanggal',1,0,'C');
$pdf->Cell(30,19,'Nama Pasien',1,0,'C');
$pdf->Cell(22,19,'No. RMK',1,0,'C');
$pdf->Cell(25,19,'Ruangan',1,0,'C');
$pdf->Cell(16,19,'Umur',1,0,'C');
$pdf->Cell(35,19,'Diagnosa',1,0,'C');
$pdf->Cell(48,19,'Dokter Yang Meminta',1,0,'C');
$pdf->Cell(18,19,'Nomor',1,0,'C');
$pdf->Cell(24,19,'Pemeriksaan',1,0,'C');
$pdf->Cell(8,19,'Rh',1,0,'C');
$pdf->Cell(8,19,'WB',1,0,'C');
$pdf->Cell(22,19,'Nama',1,0,'C');
$pdf->Cell(14,19,'Volume',1,0,'C');
$pdf->Cell(18,19,'Status',1,0,'C');
$pdf->Ln(9);

$pdf->Cell(6,4,'',0,0,'C');
$pdf->Cell(20,7,'Permintaan',0,0,'C');
$pdf->Cell(30,4,'',0,0,'C');
$pdf->Cell(22,4,'',0,0,'C');
$pdf->Cell(25,4,'',0,0,'C');
$pdf->Cell(16,4,'',0,0,'C');
$pdf->Cell(35,4,'',0,0,'C');
$pdf->Cell(48,4,'',0,0,'C');
$pdf->Cell(18,7,'Kantong',0,0,'C');
$pdf->Cell(24,6,'Gol Darah',0,0,'C');
$pdf->Cell(8,4,'',0,0,'C');
$pdf->Cell(8,4,'',0,0,'C');
$pdf->Cell(22,7,'Pemeriksa',0,0,'C');
$pdf->Cell(14,4,'',0,0,'C');
$pdf->Cell(18,4,'',0,0,'C');
$pdf->Ln(5);

$pdf->Cell(6,4,'',0,0,'C');
$pdf->Cell(20,4,'',0,0,'C');
$pdf->Cell(30,4,'',0,0,'C');
$pdf->Cell(22,4,'',0,0,'C');
$pdf->Cell(25,4,'',0,0,'C');
$pdf->Cell(16,4,'',0,0,'C');
$pdf->Cell(35,4,'',0,0,'C');
$pdf->Cell(48,4,'',0,0,'C');
$pdf->Cell(18,1,'',0,0,'C');
$pdf->Cell(6,5,'A',1,0,'C');
$pdf->Cell(6,5,'B',1,0,'C');
$pdf->Cell(6,5,'AB',1,0,'C');
$pdf->Cell(6,5,'O',1,0,'C');
$pdf->Cell(8,4,'',0,0,'C');
$pdf->Cell(8,4,'',0,0,'C');
$pdf->Cell(22,4,'',0,0,'C');
$pdf->Cell(14,4,'',0,0,'C');
$pdf->Cell(18,4,'',0,0,'C');

// Ambil dan hitung total pasien
$total_pasien = 0;
$query = "SELECT * FROM tbl_phlebotomy";

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);

while($data = mysqli_fetch_array($tampil)) {
    $wb_value = $data['wb'] === 'WB' ? 'V' : '';
    $total_pasien++;
    $pdf->Ln(5);
    $pdf->SetFont('Times','',9);
    $pdf->Cell(6,5,$data['id_phlebotomy'],1,0,'C');
    $pdf->Cell(20,5,$data['tanggal'],1,0,'C');
    $pdf->Cell(30,5,$data['nama_pasien'],1,0,'C');
    $pdf->Cell(22,5,$data['no_rmk'],1,0,'C');
    $pdf->Cell(25,5,$data['ruangan'],1,0,'C');
    $pdf->Cell(16,5,$data['umur'],1,0,'C');
    $pdf->Cell(35,5,$data['diagnosa'],1,0,'C');
    $pdf->Cell(48,5,$data['dokter'],1,0,'C');
    $pdf->Cell(18,5,$data['no_kantong'],1,0,'C');
    $pdf->Cell(6,5,$data['golda_a'],1,0,'C');
    $pdf->Cell(6,5,$data['golda_b'],1,0,'C');
    $pdf->Cell(6,5,$data['golda_ab'],1,0,'C');
    $pdf->Cell(6,5,$data['golda_o'],1,0,'C');
    $pdf->Cell(8,5,$data['rhesus'],1,0,'C');
    $pdf->Cell(8, 5, $wb_value, 1, 0, 'C');
    $pdf->Cell(22,5,$data['nama_pemeriksa'],1,0,'C');
    $pdf->Cell(14,5,$data['volume'],1,0,'C');
    $pdf->Cell(18,5,$data['status'],1,0,'C');
}

// Menampilkan total pasien di footer
$pdf->Ln(5);
$pdf->SetFont('Times', 'B', 10);
$pdf->Cell(296, 5, 'Total Pasien', 1, 0, 'C');
$pdf->Cell(18, 5,$total_pasien, 1, 0, 'C');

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
$pdf->Output('I', 'Lembar Kerja Phlebotomy ' . $startDateObj->format('Y-m-d') . ' sampai ' . $endDateObj->format('Y-m-d') . '.pdf');
?>
