<?php

include "../fpdf186/fpdf.php";
include "../koneksi.php";

$pdf = new FPDF('P', 'mm', array(215, 330));
$pdf->AddPage('');
$pdf->SetFont('Times', 'B', 14);

// Ambil dan format tanggal
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$startDateObj = new DateTime($start_date);
$endDateObj = new DateTime($end_date);
$monthName = $startDateObj->format('F'); // Nama bulan dari tanggal awal

$pdf->Cell(0, 5, 'Data Droping dari UDD PMI dan Jumlah Pelayanan di UTDRS Ulin Banjarmasin', 0, 1, 'C');
$pdf->Ln(2);
$pdf->Cell(0, 5, 'Berdasarkan Status Pembayaran Pasien Bulan ' . ucwords(strtolower($monthName)) . ' ' . $startDateObj->format('Y'), '0', '1', 'C', false);
$pdf->Ln(3);

$pdf->SetFont('Times', 'B', 9);
$pdf->Cell(19, 14, 'Tanggal', 1, 0, 'C');
$pdf->Cell(18, 14, 'Jenis', 1, 0, 'C');
$pdf->Cell(24, 14, 'Golongan Darah', 1, 0, 'C');
$pdf->Cell(18, 14, 'Total', 1, 0, 'C');
$pdf->Cell(13, 14, 'BPJS', 1, 0, 'C');
$pdf->Cell(25, 14, 'JamKesDa/Prov', 1, 0, 'C');
$pdf->Cell(26, 14, 'Dana Pendamping', 1, 0, 'C');
$pdf->Cell(13, 14, 'Umum', 1, 0, 'C');
$pdf->Cell(15, 14, 'Pihak', 1, 0, 'C');
$pdf->Cell(15, 14, 'Total', 1, 0, 'C');
$pdf->Ln(9);

$pdf->Cell(19, 6, '', 0, 0, 'C');
$pdf->Cell(18, 6, 'Darah', 0, 0, 'C');
$pdf->Cell(6, 5, 'A', 1, 0, 'C');
$pdf->Cell(6, 5, 'B', 1, 0, 'C');
$pdf->Cell(6, 5, 'AB', 1, 0, 'C');
$pdf->Cell(6, 5, 'O', 1, 0, 'C');
$pdf->Cell(18, 6, 'Distribusi', 0, 0, 'C');
$pdf->Cell(13, 6, '', 0, 0, 'C');
$pdf->Cell(25, 6, '', 0, 0, 'C');
$pdf->Cell(26, 6, '', 0, 0, 'C');
$pdf->Cell(13, 6, '', 0, 0, 'C');
$pdf->Cell(15, 6, 'Ketiga', 0, 0, 'C');
$pdf->Cell(15, 6, '', 0, 0, 'C');
$pdf->Ln(0);

$query = "SELECT *, 
            (bpjs + jamkesda + dana_pendamping + umum + pihak_ketiga) AS total 
          FROM tbl_droping";

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);

$ttotal_distribusi = 0;
$total_bpjs = 0;
$total_jamkesda = 0;
$total_danapendamping = 0;
$total_umum = 0;
$total_pihakketiga = 0;
$grand_total = 0;

while ($data = mysqli_fetch_assoc($tampil)) {
    $pdf->Ln(5);
    $pdf->SetFont('Times', '', 10);
    $pdf->Cell(19, 10, $data['tanggal'], 1, 0, 'C');
    $pdf->Cell(18, 5, 'WB', 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_a_wb'], 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_b_wb'], 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_ab_wb'], 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_o_wb'], 1, 0, 'C');
    $pdf->Cell(18, 10, $data['total_distribusi'], 1, 0, 'C');
    $pdf->Cell(13, 10, $data['bpjs'], 1, 0, 'C');
    $pdf->Cell(25, 10, $data['jamkesda'], 1, 0, 'C');
    $pdf->Cell(26, 10, $data['dana_pendamping'], 1, 0, 'C');
    $pdf->Cell(13, 10, $data['umum'], 1, 0, 'C');
    $pdf->Cell(15, 10, $data['pihak_ketiga'], 1, 0, 'C');
    $pdf->Cell(15, 10, $data['total'], 1, 0, 'C');
    $pdf->Ln(5);


    $pdf->Cell(19, 5, '', 0, 0, 'C');
    $pdf->Cell(18, 5, 'PRC', 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_a_prc'], 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_b_prc'], 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_ab_prc'], 1, 0, 'C');
    $pdf->Cell(6, 5, $data['golda_o_prc'], 1, 0, 'C');
    $pdf->Cell(18, 5, '', 0, 0, 'C');
    $pdf->Cell(13, 5, '', 0, 0, 'C');
    $pdf->Cell(25, 5, '', 0, 0, 'C');
    $pdf->Cell(26, 5, '', 0, 0, 'C');
    $pdf->Cell(13, 5, '', 0, 0, 'C');
    $pdf->Cell(15, 5, '', 0, 0, 'C');
    $pdf->Cell(15, 5, '', 0, 0, 'C');

    // Tambahkan ke total
    $ttotal_distribusi += $data['total_distribusi'];
    $total_bpjs += $data['bpjs'];
    $total_jamkesda += $data['jamkesda'];
    $total_danapendamping += $data['dana_pendamping'];
    $total_umum += $data['umum'];
    $total_pihakketiga += $data['pihak_ketiga'];
    $grand_total += $data['total'];
}

// Tampilkan Total
$pdf->Ln(5);
$pdf->SetFont('Times', 'B', 10);
$pdf->Cell(61, 5, 'Total', 1, 0, 'C');
$pdf->Cell(18, 5, $ttotal_distribusi, 1, 0, 'C');
$pdf->Cell(13, 5, $total_bpjs, 1, 0, 'C');
$pdf->Cell(25, 5, $total_jamkesda, 1, 0, 'C');
$pdf->Cell(26, 5, $total_danapendamping, 1, 0, 'C');
$pdf->Cell(13, 5, $total_umum, 1, 0, 'C');
$pdf->Cell(15, 5, $total_pihakketiga, 1, 0, 'C');
$pdf->Cell(15, 5, $grand_total, 1, 0, 'C');

$pdf->Ln(10);
$pdf->SetFont('Times', '', 9);
$pdf->Cell(50, 5, 'Kepala Instalasi UTDRS', 0, 0, 'C');

$pdf->Cell(210, 5, 'Kepala Ruangan Instalasi UTDRS', 0, 0, 'C');

$imagePathVivin = '../assets/images/dr.Vivin.png';
$pdf->Image($imagePathVivin, 25, $pdf->GetY() + 5, 20); 
$pdf->Ln(5);

$imagePath = '../assets/images/sri.png';
$pdf->Image($imagePath, 155, $pdf->GetY(), 20, );
$pdf->Ln(20);

$pdf->Cell(50, 5, 'dr. Wivina Riza Devi, Sp. PK (K)', 0, 0, 'C');
$pdf->Cell(210, 5, 'Sri Normayani, A.Md AK, SKM', 0, 1, 'C');
$pdf->Cell(50, 5, 'NIP. 19721022 200212 2 005', 0, 0, 'C');
$pdf->Cell(210, 5, 'NIP. 19730723 199311 2 001', 0, 1, 'C');

$pdf->Output('I', 'Data Droping UTDRS ' . $startDateObj->format('Y-m-d') . ' sampai ' . $endDateObj->format('Y-m-d') . '.pdf');
?>
?>