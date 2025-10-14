<?php

include "../fpdf186/fpdf.php";
include "../koneksi.php";

$pdf = new FPDF('L', 'mm', array(215, 330));
$pdf->AddPage('');

// Format Header
$pdf->SetFont('Times', 'B',12);

// Ambil dan format tanggal
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$startDateObj = new DateTime($start_date);
$endDateObj = new DateTime($end_date);
$monthName = $startDateObj->format('F'); // Nama bulan dari tanggal awal

$pdf->Cell(0, 5, 'Lembar Kerja Pemeriksaan CrossMatch', '0', '1', 'C', false);
$pdf->Ln(0);
$pdf->Cell(0, 5, 'Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan ' . ucwords(strtolower($monthName)) . ' ' . $startDateObj->format('Y'), '0', '1', 'C', false);
$pdf->Ln(5);

// Menampilkan tanggal yang dipilih
$pdf->SetFont('Times', '', 9);
setlocale(LC_TIME, 'id_ID.UTF-8'); // Menetapkan locale untuk bahasa Indonesia

// Format tanggal yang dipilih
$startFormatted = strftime('%A, %d %B %Y', $startDateObj->getTimestamp());
$endFormatted = strftime('%A, %d %B %Y', $endDateObj->getTimestamp());

$pdf->Cell(0, 5, $startFormatted . ' sampai ' . $endFormatted, '0', '1', 'L', false);

// Table Header
$pdf->SetFont('Times','B',9);
$pdf->Cell(6,16,'No',1,0,'C');
$pdf->Cell(50,16,'Nama Pasien',1,0,'C');
$pdf->Cell(27,16,'Ruangan',1,0,'C');
$pdf->Cell(25,16,'Nomor Kantong',1,0,'C');
$pdf->Cell(28,11,'Pemeriksaan',1,0,'C');
$pdf->Cell(6,16,'Rh',1,0,'C');
$pdf->Cell(6,16,'WB',1,0,'C');
$pdf->Cell(7,16,'PRC',1,0,'C');
$pdf->Cell(50,16,'Diagnosa',1,0,'C');
$pdf->Cell(55,16,'Dokter Yang Meminta',1,0,'C');
$pdf->Cell(12,16,'Hasil',1,0,'C');
$pdf->Cell(20,16,'Nama',1,0,'C');
$pdf->Cell(14,16,'Jumlah',1,0,'C');
$pdf->Ln(8);

// Kolom Golongan Darah
$pdf->Cell(6,8,'',0,0,'C');
$pdf->Cell(50,8,'',0,0,'C');
$pdf->Cell(27,8,'',0,0,'C');
$pdf->Cell(25,8,'',0,0,'C');
$pdf->Cell(28,1,'Gol Darah',0,0,'C');
$pdf->Cell(6,8,'',0,0,'C');
$pdf->Cell(6,8,'',0,0,'C');
$pdf->Cell(7,8,'',0,0,'C');
$pdf->Cell(50,8,'',0,0,'C');
$pdf->Cell(55,8,'',0,0,'C');
$pdf->Cell(12,8,'',0,0,'C');
$pdf->Cell(10,8,'',0,0,'C');
$pdf->Cell(20,8,'',0,0,'C');
$pdf->Ln(3);

$pdf->Cell(6,8,'',0,0,'C');
$pdf->Cell(50,8,'',0,0,'C');
$pdf->Cell(27,8,'',0,0,'C');
$pdf->Cell(25,8,'',0,0,'C');
$pdf->Cell(7,5,'A',1,0,'C');
$pdf->Cell(7,5,'B',1,0,'C');
$pdf->Cell(7,5,'AB',1,0,'C');
$pdf->Cell(7,5,'O',1,0,'C');
$pdf->Cell(6,8,'',0,0,'C');
$pdf->Cell(6,8,'',0,0,'C');
$pdf->Cell(7,8,'',0,0,'C');
$pdf->Cell(50,8,'',0,0,'C');
$pdf->Cell(55,8,'',0,0,'C');
$pdf->Cell(12,8,'',0,0,'C');
$pdf->Cell(20,1,'Pemeriksa',0,0,'C');
$pdf->Cell(14,1,'Kantong',0,0,'C');
$pdf->Ln(5);

// Data
$no = 0;
$query = "SELECT cm.*, nk.no_kantong, nk.rhesus, nk.wb, nk.prc
  FROM tbl_crossmatch AS cm
  LEFT JOIN tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch
 WHERE 1=1";
if ($start_date && $end_date) {
    $query .= " WHERE cm.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);

while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    $pdf->SetFont('Times', '', 10);

    // Nomor Kantong dengan MultiCell
    $kantong = str_replace(',', "\n", $data['no_kantong']); // Pisahkan dengan newline
    $kantongLines = count(explode("\n", $kantong)); // Hitung jumlah baris
    $cellHeight = 5; // Tinggi per baris
    $totalHeight = $kantongLines * $cellHeight; // Total tinggi untuk baris

    $pdf->Cell(6, $totalHeight, $no, 1, 0, 'C');
    $pdf->Cell(50, $totalHeight, $data['nama_pasien'], 1, 0, 'C');
    $pdf->Cell(27, $totalHeight, $data['ruangan'], 1, 0, 'C');

    // MultiCell untuk Nomor Kantong
    $xPos = $pdf->GetX();
    $yPos = $pdf->GetY();
    $pdf->MultiCell(25, $cellHeight, $kantong, 1, 'C');
    $pdf->SetXY($xPos + 25, $yPos); // Kembali ke posisi berikutnya
    
    $pdf->Cell(7, $totalHeight, $data['golda_a'], 1, 0, 'C');
    $pdf->Cell(7, $totalHeight, $data['golda_b'], 1, 0, 'C');
    $pdf->Cell(7, $totalHeight, $data['golda_ab'], 1, 0, 'C');
    $pdf->Cell(7, $totalHeight, $data['golda_o'], 1, 0, 'C');
    
    // Rhesus - Menampilkan tanda '+' jika ada nilai rhesus
    $rhesusValue = !empty($data['rhesus']) ? '+' : ''; // Jika ada nilai rhesus, tampilkan tanda '+'
    $xPosRhesus = $pdf->GetX();
    $yPosRhesus = $pdf->GetY();
    $pdf->MultiCell(6, $cellHeight, $rhesusValue, 1, 'C'); // Menampilkan '+' secara vertikal jika ada
    $pdf->SetXY($xPosRhesus + 6, $yPosRhesus); // Kembali ke posisi berikutnya

    
    // Kolom WB - Menampilkan simbol secara vertikal
    $symbolWB = !empty($data['wb']) ? str_repeat('V', substr_count($data['wb'], ',') + 1) : ''; // Setiap tanda koma dipisah, jika ada data
    $xPosWB = $pdf->GetX();
    $yPosWB = $pdf->GetY();
    $pdf->MultiCell(6, $totalHeight, $symbolWB, 1, 'C'); // MultiCell untuk WB
    $pdf->SetXY($xPosWB + 6, $yPosWB);

    // Kolom PRC - Menampilkan simbol secara vertikal
    $symbolPRC = !empty($data['prc']) ? str_repeat('V', substr_count($data['prc'], ',') + 1) : ''; // Setiap tanda koma dipisah, jika ada data
    $xPosPRC = $pdf->GetX();
    $yPosPRC = $pdf->GetY();
    $pdf->MultiCell(7, $cellHeight, $symbolPRC, 1, 'C'); // MultiCell untuk PRC
    $pdf->SetXY($xPosPRC + 7, $yPosPRC);
    
    $pdf->Cell(50, $totalHeight, $data['diagnosa'], 1, 0, 'C');
    $pdf->Cell(55, $totalHeight, $data['dokter'], 1, 0, 'C');
    $pdf->Cell(12, $totalHeight, $data['hasil'], 1, 0, 'C');
    $pdf->Cell(20, $totalHeight, $data['nama_pemeriksa'], 1, 0, 'C');
    $pdf->Cell(14, $totalHeight, $data['jumlah_kantong'], 1, 1, 'C');
}

$pdf->Ln(0);

// Query to get total sums
$query_total = "
                SELECT 
                    (
                        SELECT SUM(golda_a)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_a
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_a
                    ) AS total_a,
                    (
                        SELECT SUM(golda_b)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_b
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_b
                    ) AS total_b,
                    (
                        SELECT SUM(golda_ab)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_ab
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_ab
                    ) AS total_ab,
                    (
                        SELECT SUM(golda_o)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_o
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_o
                    ) AS total_o,
                    COUNT(DISTINCT CASE WHEN nk.wb IS NOT NULL AND nk.wb != '' THEN nk.id_kantong END) AS total_wb,
                    COUNT(DISTINCT CASE WHEN nk.prc IS NOT NULL AND nk.prc != '' THEN nk.id_kantong END) AS total_prc,
                    (
                        SELECT SUM(jumlah_kantong)
                        FROM (
                            SELECT DISTINCT id_crossmatch, jumlah_kantong
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch
                ) AS total_kantong
                FROM 
                    tbl_crossmatch AS cm
                LEFT JOIN 
                    tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch";

if ($start_date && $end_date) {
    $query_total .= " WHERE cm.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$result_total = mysqli_query($koneksi, $query_total);
$totals = mysqli_fetch_assoc($result_total);

// Display totals
$pdf->SetFont('Times', 'B', 9);
$pdf->Cell(108, 5, 'Total Golongan Darah/WB/PRC', 1, 0, 'C');
$pdf->Cell(7, 5, $totals['total_a'], 1, 0, 'C');
$pdf->Cell(7, 5, $totals['total_b'], 1, 0, 'C');
$pdf->Cell(7, 5, $totals['total_ab'], 1, 0, 'C');
$pdf->Cell(7, 5, $totals['total_o'], 1, 0, 'C');
$pdf->Cell(6, 5, '', 1, 0, 'C');
$pdf->Cell(6, 5, $totals['total_wb'], 1, 0, 'C');
$pdf->Cell(7, 5, $totals['total_prc'], 1, 0, 'C');
$pdf->Cell(50, 5, '', 1, 0, 'C');
$pdf->Cell(55, 5, '', 1, 0, 'C');
$pdf->Cell(12, 5, '', 1, 0, 'C');
$pdf->Cell(20, 5, '', 1, 0, 'C');
$pdf->Cell(14, 5, $totals['total_kantong'], 1, 0, 'C');
$pdf->Ln(10);

// Signature section
$pdf->Ln(10); // Add space before the signature

// Set font for the signature section
$pdf->SetFont('Times', '', 9);
$pdf->Cell(0, 5, 'Kepala Ruangan Instalasi UTDRS', 0, 1, 'R');

$pdf->Ln(15); // Additional space for visual clarity
$pdf->Cell(0, 5, 'Sri Normayani, A.Md AK, SKM', 0, 1, 'R'); // Current date
$pdf->Cell(0, 5, 'NIP. 19730723 199311 2 001', 0, 1, 'R'); // Current date

$pdf->Output('I', 'Lembar Kerja Crossmatch ' . $startDateObj->format('Y-m-d') . ' sampai ' . $endDateObj->format('Y-m-d') . '.pdf');

?>
