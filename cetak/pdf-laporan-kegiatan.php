<?php

include "../fpdf186/fpdf.php";
include "../koneksi.php";

$pdf = new FPDF('L', 'mm', array(215, 330));
$pdf->AddPage('');
$pdf->SetFont('Times', 'B', 14);

// Ambil dan format tanggal
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$startDateObj = new DateTime($start_date);
$endDateObj = new DateTime($end_date);
$monthName = $startDateObj->format('F'); // Nama bulan dari tanggal awal

$pdf->Cell(0, 5, 'LAPORAN KEGIATAN INSTALASI UTDRS ULIN BANJARMASIN', 0, 1, 'C');
$pdf->Ln(2);
$pdf->Cell(0, 5, 'BULAN ' . strtoupper($monthName) . ' ' . $startDateObj->format('Y'), 0, 1, 'C');
$pdf->Ln(3);

$pdf->SetFont('Times', 'B', 10);
$pdf->Cell(22, 16, 'Tanggal', 1, 0, 'C');
$pdf->Cell(20, 16, 'Jumlah', 1, 0, 'C');
$pdf->Cell(32, 8, 'Jenis Kelamin', 1, 0, 'C');
$pdf->Cell(28, 8, 'Jenis Darah', 1, 0, 'C');
$pdf->Cell(60, 8, 'Crossmatch + Golongan Darah', 1, 0, 'C');
$pdf->Cell(22, 16, 'Jumlah', 1, 0, 'C');
$pdf->Cell(23, 16, 'Phlebotomy', 1, 0, 'C');
$pdf->Cell(20, 16, 'Apheresis', 1, 0, 'C');
$pdf->Cell(22, 16, 'Coombs Tes', 1, 0, 'C');
$pdf->Cell(22, 16, 'Gol. Darah', 1, 0, 'C');
$pdf->Cell(28, 16, 'Total', 1, 0, 'C');
$pdf->Ln(8);

$pdf->Cell(22, 8, '', 0, 0, 'C');
$pdf->Cell(20, 8, 'Pasien', 0, 0, 'C');
$pdf->Cell(16, 8, 'L', 1, 0, 'C');
$pdf->Cell(16, 8, 'P', 1, 0, 'C');
$pdf->Cell(14, 8, 'WB', 1, 0, 'C');
$pdf->Cell(14, 8, 'PRC', 1, 0, 'C');
$pdf->Cell(15, 8, 'A', 1, 0, 'C');
$pdf->Cell(15, 8, 'B', 1, 0, 'C');
$pdf->Cell(15, 8, 'AB', 1, 0, 'C');
$pdf->Cell(15, 8, 'O', 1, 0, 'C');
$pdf->Cell(22, 8, 'Crossmatch', 0, 0, 'C');
$pdf->Cell(23, 8, '', 0, 0, 'C');
$pdf->Cell(20, 8, '', 0, 0, 'C');
$pdf->Cell(22, 8, '', 0, 0, 'C');
$pdf->Cell(22, 8, '', 0, 0, 'C');
$pdf->Cell(28, 8, 'Pemeriksaan', 0, 0, 'C');
$pdf->Ln(3);

$query = "
    SELECT c.tanggal,
        COUNT(DISTINCT c.nama_pasien) AS jumlah_pasien,
        (
            SELECT COUNT(DISTINCT c2.nama_pasien)
            FROM tbl_crossmatch c2
            WHERE c2.jenis_kelamin = 'Laki-Laki' AND c2.tanggal = c.tanggal
        ) AS lelaki,
        (
            SELECT COUNT(DISTINCT c2.nama_pasien)
            FROM tbl_crossmatch c2
            WHERE c2.jenis_kelamin = 'Perempuan' AND c2.tanggal = c.tanggal
        ) AS perempuan,
        COUNT(DISTINCT CASE WHEN k.wb IS NOT NULL AND k.wb != '' THEN k.id_kantong END) AS wb,
        COUNT(DISTINCT CASE WHEN k.prc IS NOT NULL AND k.prc != '' THEN k.id_kantong END) AS prc,
        (
            SELECT SUM(golda_a)
            FROM (
                SELECT DISTINCT id_crossmatch, golda_a, tanggal
                FROM tbl_crossmatch
            ) AS unique_crossmatch_a
            WHERE unique_crossmatch_a.tanggal = c.tanggal
        ) AS golda_a,
        (
            SELECT SUM(golda_b)
            FROM (
                SELECT DISTINCT id_crossmatch, golda_b, tanggal
                FROM tbl_crossmatch
            ) AS unique_crossmatch_b
            WHERE unique_crossmatch_b.tanggal = c.tanggal
        ) AS golda_b,
        (
            SELECT SUM(golda_ab)
            FROM (
                SELECT DISTINCT id_crossmatch, golda_ab, tanggal
                FROM tbl_crossmatch
            ) AS unique_crossmatch_ab
            WHERE unique_crossmatch_ab.tanggal = c.tanggal
        ) AS golda_ab,
        (
            SELECT SUM(golda_o)
            FROM (
                SELECT DISTINCT id_crossmatch, golda_o, tanggal
                FROM tbl_crossmatch
            ) AS unique_crossmatch_o
            WHERE unique_crossmatch_o.tanggal = c.tanggal
        ) AS golda_o,

        -- Jumlah kantong
        (
            SELECT SUM(jumlah_kantong)
            FROM (
                SELECT DISTINCT id_crossmatch, jumlah_kantong, tanggal
                FROM tbl_crossmatch
            ) AS unique_crossmatch
            WHERE unique_crossmatch.tanggal = c.tanggal
        ) AS jumlah_crossmatch,
        (SELECT COUNT(*) FROM tbl_phlebotomy p WHERE p.tanggal = c.tanggal) AS phlebotomy,
        (SELECT COUNT(*) FROM tbl_apheresis a WHERE a.tanggal = c.tanggal) AS apheresis,
        (SELECT COUNT(*) FROM tbl_coombtes co WHERE co.tanggal = c.tanggal) AS coombtes,
        (SELECT COUNT(*) FROM tbl_golda g WHERE g.tanggal = c.tanggal) AS cek_golda,
        (COUNT(c.id_crossmatch) + 
        (SELECT COUNT(*) FROM tbl_phlebotomy p WHERE p.tanggal = c.tanggal) +
        (SELECT COUNT(*) FROM tbl_apheresis a WHERE a.tanggal = c.tanggal) +
        (SELECT COUNT(*) FROM tbl_coombtes co WHERE co.tanggal = c.tanggal) +
        (SELECT COUNT(*) FROM tbl_golda g WHERE g.tanggal = c.tanggal)) AS total_pemeriksaan
    FROM tbl_crossmatch c
    LEFT JOIN tbl_kantong k ON c.id_crossmatch = k.id_crossmatch";

if ($start_date && $end_date) {
    $query .= " WHERE c.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$query .= " GROUP BY c.tanggal";

$tampil = mysqli_query($koneksi, $query);

$total_jumlah_pasien = 0;
$total_laki = 0;
$total_wanita = 0;
$total_wb = 0;
$total_prc = 0;
$total_a = 0;
$total_b = 0;
$total_ab = 0;
$total_o = 0;
$total_crossmatch = 0;
$total_phlebotomy = 0;
$total_apheresis = 0;
$total_coomb_tes = 0;
$total_gol_darah = 0;
$grand_total = 0;

while ($data = mysqli_fetch_assoc($tampil)) {
    $pdf->Ln(5);
    $pdf->SetFont('Times', '', 10);
    $pdf->Cell(22, 5, $data['tanggal'], 1, 0, 'C');
    $pdf->Cell(20, 5, $data['jumlah_pasien'], 1, 0, 'C');
    $pdf->Cell(16, 5, $data['lelaki'], 1, 0, 'C');
    $pdf->Cell(16, 5, $data['perempuan'], 1, 0, 'C');
    $pdf->Cell(14, 5, $data['wb'], 1, 0, 'C');
    $pdf->Cell(14, 5, $data['prc'], 1, 0, 'C');
    $pdf->Cell(15, 5, $data['golda_a'], 1, 0, 'C');
    $pdf->Cell(15, 5, $data['golda_b'], 1, 0, 'C');
    $pdf->Cell(15, 5, $data['golda_ab'], 1, 0, 'C');
    $pdf->Cell(15, 5, $data['golda_o'], 1, 0, 'C');
    $pdf->Cell(22, 5, $data['jumlah_crossmatch'], 1, 0, 'C');
    $pdf->Cell(23, 5, $data['phlebotomy'], 1, 0, 'C');
    $pdf->Cell(20, 5, $data['apheresis'], 1, 0, 'C');
    $pdf->Cell(22, 5, $data['coombtes'], 1, 0, 'C');
    $pdf->Cell(22, 5, $data['cek_golda'], 1, 0, 'C');
    $pdf->Cell(28, 5, $data['total_pemeriksaan'], 1, 0, 'C');

    // Tambahkan ke total
    $total_jumlah_pasien += $data['jumlah_pasien'];
    $total_laki += $data['lelaki'];
    $total_wanita += $data['perempuan'];
    $total_wb += $data['wb'];
    $total_prc += $data['prc'];
    $total_a += $data['golda_a'];
    $total_b += $data['golda_b'];
    $total_ab += $data['golda_ab'];
    $total_o += $data['golda_o'];
    $total_crossmatch += $data['jumlah_crossmatch'];
    $total_phlebotomy += $data['phlebotomy'];
    $total_apheresis += $data['apheresis'];
    $total_coomb_tes += $data['coombtes'];
    $total_gol_darah += $data['cek_golda'];
    $grand_total +=  $data['total_pemeriksaan'];
}

// Tampilkan Total
$pdf->Ln(5);
$pdf->SetFont('Times', 'B', 10);
$pdf->Cell(22, 5, 'Total', 1, 0, 'C');
$pdf->Cell(20, 5, $total_jumlah_pasien, 1, 0, 'C');
$pdf->Cell(16, 5, $total_laki, 1, 0, 'C');
$pdf->Cell(16, 5, $total_wanita, 1, 0, 'C');
$pdf->Cell(14, 5, $total_wb, 1, 0, 'C');
$pdf->Cell(14, 5, $total_prc, 1, 0, 'C');
$pdf->Cell(15, 5, $total_a, 1, 0, 'C');
$pdf->Cell(15, 5, $total_b, 1, 0, 'C');
$pdf->Cell(15, 5, $total_ab, 1, 0, 'C');
$pdf->Cell(15, 5, $total_o, 1, 0, 'C');
$pdf->Cell(22, 5, $total_crossmatch, 1, 0, 'C');
$pdf->Cell(23, 5, $total_phlebotomy, 1, 0, 'C');
$pdf->Cell(20, 5, $total_apheresis, 1, 0, 'C');
$pdf->Cell(22, 5, $total_coomb_tes, 1, 0, 'C');
$pdf->Cell(22, 5, $total_gol_darah, 1, 0, 'C');
$pdf->Cell(28, 5, $grand_total, 1, 0, 'C');

$pdf->Ln(10); // Add space before the signature
$pdf->SetFont('Times', '', 12);
$pdf->Cell(0, 5, 'Kepala Ruangan Instalasi UTDRS', 0, 1, 'R');
$imagePath = '../assets/images/sri.png'; // Replace with your image path
$pdf->Image($imagePath, 282, $pdf->GetY(), 20);
$pdf->Ln(20);
$pdf->Cell(0, 5, 'Sri Normayani, A.Md AK, SKM', 0, 1, 'R');
$pdf->Cell(0, 5, 'NIP. 19730723 199311 2 001', 0, 1, 'R');

// Output PDF
$pdf->Output('I', 'Laporan Kegiatan UTDRS ' . $startDateObj->format('Y-m-d') . ' sampai ' . $endDateObj->format('Y-m-d') . '.pdf');
?>