<?php

include "../fpdf186/fpdf.php";
include "../koneksi.php";

$pdf = new FPDF('L', 'mm', array(215, 330));
$pdf-> AddPage();

$pdf->SetFont('Times', 'BU',14);

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$startDateObj = new DateTime($start_date);
$endDateObj = new DateTime($end_date);
$monthName = $startDateObj->format('F'); // Nama bulan dari tanggal awal

$tanggalSekarang = date('Y-m-d');
$tanggalObj = new DateTime($tanggalSekarang);

// Format tanggal dalam bahasa Indonesia
$hari = $tanggalObj->format('d'); // Ambil tanggal (01-31)
$bulanInggris = $tanggalObj->format('F'); // Nama bulan dalam bahasa Inggris
$tahun = $tanggalObj->format('Y'); // Tahun


$bulanIndonesia = [
    'January' => 'Januari',
    'February' => 'Februari',
    'March' => 'Maret',
    'April' => 'April',
    'May' => 'Mei',
    'June' => 'Juni',
    'July' => 'Juli',
    'August' => 'Agustus',
    'September' => 'September',
    'October' => 'Oktober',
    'November' => 'November',
    'December' => 'Desember'
];
$monthName = $bulanIndonesia[$monthName];
$tanggalFormat = "$hari $monthName $tahun";

$queryNomor = "SELECT no_vendor FROM tbl_vendor LIMIT 1";
$resultNomor = mysqli_query($koneksi, $queryNomor);
$rowNomor = mysqli_fetch_assoc($resultNomor);
$noVendor = $rowNomor ? $rowNomor['no_vendor'] : 'Tidak Tersedia'; 

$pdf->Cell(0,5,'PERMINTAAN BAKHP DAN REAGENSIA','0','1','C',false);
$pdf->Ln(5);


$pdf->SetFont('Times','',12);
$pdf->Cell(20,16,'Unit Kerja',0,0,'C');
$pdf->Cell(21,16,':',0,0,'C');
$pdf->Cell(0,16,'Instalasi UTDRS Ulin Banjarmasin',0,0,'L');
$pdf->Ln(10);
$pdf->Cell(23,8,'Untuk Bulan',0,0,'C');
$pdf->Cell(15,8,':',0,0,'C');
$pdf->Cell(25,8, $monthName,0,0,'C');
$pdf->Ln(6);
$pdf->Cell(14,8,'Nomor',0,0,'C');
$pdf->Cell(33,8,':',0,0,'C');
$pdf->Cell(30,8, $noVendor,0,0,'C');
$pdf->Ln(6);
$pdf->Cell(16,8,'Tanggal',0,0,'C');
$pdf->Cell(29,8,':',0,0,'C');
$pdf->Cell(26,8,$tanggalFormat,0,0,'C');
$pdf->Ln(7);

$pdf->SetFont('Times','B',12);
$pdf->Cell(30,16,'No',1,0,'C');
$pdf->Cell(52,16,'Principal',1,0,'C');
$pdf->Cell(75,16,'Nama Barang',1,0,'C');
$pdf->Cell(20,16,'Merk',1,0,'C');
$pdf->Cell(20,16,'Satuan',1,0,'C');
$pdf->Cell(21,8,'Stok Awal',1,0,'C');
$pdf->Cell(21,8,'Masuk',1,0,'C');
$pdf->Cell(21,8,'Keluar',1,0,'C');
$pdf->Cell(21,8,'Stok Akhir',1,0,'C');
$pdf->Cell(36,16,'Permintaan',1,0,'C');
$pdf->Ln(8);

$pdf->Cell(30,8,'',0,0,'C');
$pdf->Cell(52,8,'',0,0,'C');
$pdf->Cell(75,8,'',0,0,'C');
$pdf->Cell(20,8,'',0,0,'C');
$pdf->Cell(20,8,'',0,0,'C');
$pdf->Cell(84,8,'Stok Opname',1,0,'C');
$pdf->Cell(40,8,'',0,0,'C');
$pdf->Ln(3);

$no = 0;

// Ambil tanggal dari parameter GET
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Buat query untuk mengambil data pendonor dengan filter
$query = "SELECT * FROM tbl_vendor";
if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}
$tampil = mysqli_query($koneksi, $query);

// Menampilkan data ke PDF
while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    $pdf->Ln(5);
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(30, 5, $no, 1, 0, 'C');
    $pdf->Cell(52, 5, $data['principal'], 1, 0, 'L');
    $pdf->Cell(75, 5, $data['nama_barang'], 1, 0, 'L');
    $pdf->Cell(20, 5, $data['merk'], 1, 0, 'C');
    $pdf->Cell(20, 5, $data['satuan'], 1, 0, 'C');
    $pdf->Cell(21, 5, $data['stok_awal'], 1, 0, 'C');
    $pdf->Cell(21, 5, $data['stok_masuk'], 1, 0, 'C');
    $pdf->Cell(21, 5, $data['stok_keluar'], 1, 0, 'C');
    $pdf->Cell(21, 5, $data['stok_akhir'], 1, 0, 'C');
    $pdf->Cell(36, 5, $data['permintaan'], 1, 0, 'C');
}

$pdf->Ln(15); // Add space before the signature

$pdf->SetFont('Times', '', 12);
$pdf->Cell(276, 5, 'Banjarmasin,', 0, 0, 'R');
$pdf->Cell(0, 5, $tanggalFormat, 0, 1, 'R');
$pdf->Cell(0, 5, 'Kepala Ruangan Instalasi', 0, 1, 'R');
$pdf->Cell(0, 5, 'UTDRS Ulin Banjasrmain', 0, 1, 'R');

$pdf->Ln(0); // Additional space for visual clarity
$pdf->SetFont('Times', 'B', 12);
$imagePath = '../assets/images/sri.png'; // Replace with your image path
$pdf->Image($imagePath, 280, $pdf->GetY(), 20);
$pdf->Ln(20);
$pdf->Cell(0, 5, 'Sri Normayani, A.Md AK, SKM', 0, 1, 'R'); // Current date
$pdf->SetFont('Times', '', 12);
$pdf->Cell(0, 5, 'NIP. 19730723 199311 2 001', 0, 1, 'R'); // Current date

$pdf->Output('I', 'BAKHP & Reagensia Vendor UTDRS ' . $startDateObj->format('Y-m-d') . ' sampai ' . $endDateObj->format('Y-m-d') . '.pdf');

?>