<?php

include "../fpdf186/fpdf.php";
include "../koneksi.php";

$pdf = new FPDF('P', 'mm', array(240, 280));
$pdf-> AddPage();

$pdf->SetFont('Arial', 'B',14);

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

$queryNomor = "SELECT no_evidence, tujuan, tanggal, asal FROM tbl_evidence LIMIT 1";
$resultNomor = mysqli_query($koneksi, $queryNomor);
$rowNomor = mysqli_fetch_assoc($resultNomor);

$noEvidence = $rowNomor ? $rowNomor['no_evidence'] : 'Tidak Tersedia'; 
$unitTujuan = $rowNomor ? $rowNomor['tujuan'] : 'Tidak Tersedia'; 
$tanggal = $rowNomor ? $rowNomor['tanggal'] : 'Tidak Tersedia'; 
$unitAsal = $rowNomor ? $rowNomor['asal'] : 'Tidak Tersedia';

$pdf->Cell(0,5,'BUKTI PENGIRIMAN BARANG','0','1','C',false);
$pdf->Ln(5);


$pdf->SetFont('Arial','B',12);
$pdf->Cell(30, 8, 'NO.', 0, 0, 'L'); // NO. di sebelah kiri
$pdf->Cell(5, 8, ':', 0, 0, 'L'); 
$pdf->Cell(50, 8, $noEvidence, 0, 0, 'L'); // Nilai NO.
$pdf->Cell(28, 8, '', 0, 0, 'L'); // Spasi untuk memisahkan kiri dan kanan
$pdf->Cell(30, 8, 'Tanggal', 0, 0, 'L'); // Tanggal di sebelah kanan
$pdf->Cell(5, 8, ':', 0, 0, 'L'); 
$pdf->Cell(50, 8, $tanggalFormat, 0, 1, 'L'); // Nilai Tanggal

// Baris kedua: Unit Tujuan (kiri) dan Unit Asal (kanan)
$pdf->Cell(30, 8, 'Unit Tujuan', 0, 0, 'L'); // Unit Tujuan di sebelah kiri
$pdf->Cell(5, 8, ':', 0, 0, 'L'); 
$pdf->Cell(50, 8, $unitTujuan, 0, 0, 'L'); // Nilai Unit Tujuan
$pdf->Cell(28, 8, '', 0, 0, 'L'); // Spasi untuk memisahkan kiri dan kanan
$pdf->Cell(30, 8, 'Unit Asal', 0, 0, 'L'); // Unit Asal di sebelah kanan
$pdf->Cell(5, 8, ':', 0, 0, 'L'); 
$pdf->Cell(50, 8, $unitAsal, 0, 1, 'L'); // Nilai U
$pdf->Ln(7);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(8,8,'No.',1,0,'C');
$pdf->Cell(65,8,'Item Barang',1,0,'C');
$pdf->Cell(28,8,'Harga Satuan',1,0,'C');
$pdf->Cell(41,8,'Jumlah Permintaan',1,0,'C');
$pdf->Cell(28,8,'Jumlah Kirim',1,0,'C');
$pdf->Cell(28,8,'Total',1,0,'C');
$pdf->Ln(3);

$no = 0;

$query = "SELECT *, 
(harga_satuan * jumlah_kirim) AS total 
FROM tbl_evidence";

if ($start_date && $end_date) {
$query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);

$grand_total = 0;

// Menampilkan data ke PDF
while ($data = mysqli_fetch_assoc($tampil)) {
    $no++;
    $pdf->Ln(5);
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(8, 5, $no, 1, 0, 'C');
    $pdf->Cell(65, 5, $data['item_barang'], 1, 0, 'L');
    $pdf->Cell(28, 5, $data['harga_satuan'], 1, 0, 'C');
    $pdf->Cell(41, 5, $data['jumlah_permintaan'], 1, 0, 'C');
    $pdf->Cell(28, 5, $data['jumlah_kirim'], 1, 0, 'C');
    $pdf->Cell(28, 5, $data['total'], 1, 0, 'C');

    $grand_total += $data['total'];
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(170, 8, 'Grand Total', 1, 0, 'R');
$pdf->Cell(28, 8, $grand_total, 1, 0, 'C');

$pdf->Ln(15);

$pdf->Ln(10); 
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(327, 5, 'BANJARMASIN, '. $tanggalFormat, 0, 1, 'C');
$pdf->Cell(325, 5, 'Petugas', 0, 1, 'C');

$imagePath = '../assets/images/Isnaniah.png'; 
$pdf->Image($imagePath, 162, $pdf->GetY(), 20); 

$pdf->Ln(15); 

$pdf->Cell(325, 15, '(ISNANIAH)', 0, 1, 'C'); 

$pdf->Output('I', 'Bukti Pengiriman Barang ' . $startDateObj->format('Y-m-d') . ' sampai ' . $endDateObj->format('Y-m-d') . '.pdf');

?>