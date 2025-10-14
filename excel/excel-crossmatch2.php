<?php
include "../koneksi.php";
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->getPageSetup()
    ->setPaperSize(PageSetup::PAPERSIZE_LETTER);

$spreadsheet->getActiveSheet()->getPageSetup()
    ->setFitToWidth(1)
    ->setFitToHeight(0);

$sheet->getPageSetup()
      ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);

$sheet->getPageMargins()->setTop(0.5);
$sheet->getPageMargins()->setRight(0.5);
$sheet->getPageMargins()->setLeft(0.5);
$sheet->getPageMargins()->setBottom(0.5);

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Lembar_Kerja_Crossmatch_UTDRS.xls"');
header('Cache-Control: max-age=0');

$sheet->setCellValue('A1', 'Lembar Kerja Pemeriksaan Crossmatch')
      ->mergeCells('A1:P1')
      ->getStyle('A1:P1')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:P1')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');
$sheet->setCellValue('A2', 'Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan ' . date('F Y'))
      ->mergeCells('A2:P2')
      ->getStyle('A2:P2')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2:P2')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $start_date_formatted = date('d F Y', strtotime($start_date));
    $end_date_formatted = date('d F Y', strtotime($end_date));

    $sheet->setCellValue('A3', 'Rentang Tanggal: ' . $start_date_formatted . ' sampai ' . $end_date_formatted)
          ->mergeCells('A3:P3')
          ->getStyle('A3:P3')
          ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
    $sheet->getStyle('A3:P3')->getFont()->setSize(12)->setName('Times New Roman');
} else {
    // Fallback if no dates are provided
    $sheet->setCellValue('A3', 'Rentang Tanggal: Semua')
          ->mergeCells('A3:P3')
          ->getStyle('A3:P3')
          ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
    $sheet->getStyle('A3:P3')->getFont()->setSize(12)->setName('Times New Roman');
}

$row = 5;

$sheet->setCellValue('A4', 'No')
      ->mergeCells('A4:A5')
      ->setCellValue('B4', 'Nama Pasien')
      ->mergeCells('B4:B5')
      ->setCellValue('C4', 'Ruangan')
      ->mergeCells('C4:C5')
      ->setCellValue('D4', 'Nomor Kantong')
      ->mergeCells('D4:D5')
      ->setCellValue('E4', 'Pemeriksaan Gol Darah')
      ->setCellValue('I4', 'Rh')
      ->mergeCells('I4:I5')
      ->setCellValue('J4', 'WB')
      ->mergeCells('J4:J5')
      ->setCellValue('K4', 'PRC')
      ->mergeCells('K4:K5')
      ->setCellValue('L4', 'Diagnosa')
      ->mergeCells('L4:L5')
      ->setCellValue('M4', 'Dokter Yang Meminta')
      ->mergeCells('M4:M5')
      ->setCellValue('N4', 'Hasil')
      ->mergeCells('N4:N5')
      ->setCellValue('O4', 'Nama Pemeriksa')
      ->mergeCells('O4:O5')
      ->setCellValue('P4', 'Jumlah Kantong')
      ->mergeCells('P4:P5');

$sheet->mergeCells('E4:H4');

$sheet->setCellValue('E5', 'A')
      ->setCellValue('F5', 'B')
      ->setCellValue('G5', 'AB')
      ->setCellValue('H5', 'O');

$sheet->getStyle('A4:P4')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('E5:H5')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('A4:P4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A5:P5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A4:P4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('E5:H5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

$sheet->getColumnDimension('A')->setWidth(5);   
$sheet->getColumnDimension('B')->setWidth(20); 
$sheet->getColumnDimension('C')->setWidth(25);  
$sheet->getColumnDimension('D')->setWidth(15);  
$sheet->getColumnDimension('E')->setWidth(6);  
$sheet->getColumnDimension('F')->setWidth(6); 
$sheet->getColumnDimension('G')->setWidth(6);  
$sheet->getColumnDimension('H')->setWidth(6); 
$sheet->getColumnDimension('I')->setWidth(5);  
$sheet->getColumnDimension('J')->setWidth(5);
$sheet->getColumnDimension('K')->setWidth(5);
$sheet->getColumnDimension('L')->setWidth(20);
$sheet->getColumnDimension('M')->setWidth(25);
$sheet->getColumnDimension('N')->setWidth(15);
$sheet->getColumnDimension('O')->setWidth(25);
$sheet->getColumnDimension('P')->setWidth(15);

$sheet->getRowDimension(1)->setRowHeight(30); 
$sheet->getRowDimension(2)->setRowHeight(25); 
$sheet->getRowDimension(3)->setRowHeight(20);
$sheet->getRowDimension(4)->setRowHeight(20);
$sheet->getRowDimension(5)->setRowHeight(20);
$sheet->getRowDimension(6)->setRowHeight(-1);
$sheet->getStyle('A6:P6')->getAlignment()->setWrapText(true); 

$query = "SELECT cm.*, 
                  GROUP_CONCAT(nk.no_kantong ORDER BY nk.no_kantong SEPARATOR ', ') AS no_kantong, 
                  GROUP_CONCAT(nk.rhesus ORDER BY nk.no_kantong SEPARATOR ', ') AS rhesus,
                  GROUP_CONCAT(nk.wb ORDER BY nk.no_kantong SEPARATOR ', ') AS wb,
                  GROUP_CONCAT(nk.prc ORDER BY nk.no_kantong SEPARATOR ', ') AS prc
            FROM tbl_crossmatch AS cm
            LEFT JOIN tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch
            WHERE 1=1";

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " AND cm.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$query .= " GROUP BY cm.id_crossmatch ORDER BY cm.id_crossmatch DESC";

$tampil = mysqli_query($koneksi, $query);
$row = 6;
$no = 0;

while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    $sheet->setCellValue('A' . $row, $no);
    $sheet->setCellValue('B' . $row, $data['nama_pasien']);
    $sheet->setCellValue('C' . $row, $data['ruangan']);

    $no_kantong = str_replace(',', "\n", $data['no_kantong']); 
    $sheet->setCellValue('D' . $row, $no_kantong);
    $sheet->getStyle('D' . $row)->getAlignment()->setWrapText(true);

    $sheet->setCellValue('E' . $row, $data['golda_a']);
    $sheet->setCellValue('F' . $row, $data['golda_b']);
    $sheet->setCellValue('G' . $row, $data['golda_ab']);
    $sheet->setCellValue('H' . $row, $data['golda_o']);

    $rhesus = str_replace(',', "\n", $data['rhesus']); 
    $sheet->setCellValue('I' . $row, $rhesus);
    $sheet->getStyle('I' . $row)->getAlignment()->setWrapText(true);

    $wb_items = explode(',', $data['wb']);
    $wb_checkmarks = ''; 
    foreach ($wb_items as $item) {
        if (trim($item) !== '') {
            $wb_checkmarks .= '✅' . "\n";
        }
    }
    $sheet->setCellValue('J' . $row, $wb_checkmarks);
    $sheet->getStyle('J' . $row)->getAlignment()->setWrapText(true);

    
    $prc_items = explode(',', $data['prc']);
    $prc_checkmarks = ''; 
    foreach ($prc_items as $item) {
        if (trim($item) !== '') {
            $prc_checkmarks .= '✅' . "\n"; 
        }
    }
    $sheet->setCellValue('K' . $row, $prc_checkmarks);
    $sheet->getStyle('K' . $row)->getAlignment()->setWrapText(true);

    $sheet->setCellValue('L' . $row, $data['diagnosa']);
    $sheet->setCellValue('M' . $row, $data['dokter']);
    $sheet->setCellValue('N' . $row, $data['hasil']);
    $sheet->setCellValue('O' . $row, $data['nama_pemeriksa']);
    $sheet->setCellValue('P' . $row, $data['jumlah_kantong']);

    $sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setName('Times New Roman');
    $sheet->getStyle('A' . $row . ':P' . $row)->getBorders()->getAllBorders()
        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $row++;
}

$query_total = "SELECT 
            (
                  SELECT SUM(golda_a)
                  FROM (
                  SELECT DISTINCT id_crossmatch, golda_a
                  FROM tbl_crossmatch
                  WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                  ) AS unique_crossmatch_a
            ) AS total_a,
            (
                  SELECT SUM(golda_b)
                  FROM (
                  SELECT DISTINCT id_crossmatch, golda_b
                  FROM tbl_crossmatch
                  WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                  ) AS unique_crossmatch_b
            ) AS total_b,
            (
                  SELECT SUM(golda_ab)
                  FROM (
                  SELECT DISTINCT id_crossmatch, golda_ab
                  FROM tbl_crossmatch
                  WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                  ) AS unique_crossmatch_ab
            ) AS total_ab,
            (
                  SELECT SUM(golda_o)
                  FROM (
                  SELECT DISTINCT id_crossmatch, golda_o
                  FROM tbl_crossmatch
                  WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                  ) AS unique_crossmatch_o
            ) AS total_o,
            COUNT(DISTINCT CASE WHEN nk.wb IS NOT NULL AND nk.wb != '' THEN nk.id_kantong END) AS total_wb,
            COUNT(DISTINCT CASE WHEN nk.prc IS NOT NULL AND nk.prc != '' THEN nk.id_kantong END) AS total_prc,
            (
            SELECT SUM(jumlah_kantong)
            FROM (
                  SELECT DISTINCT id_crossmatch, jumlah_kantong
                  FROM tbl_crossmatch
                  WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
            ) AS unique_crossmatch
      ) AS total_kantong
      FROM 
            tbl_crossmatch AS cm
      LEFT JOIN 
            tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch";

if ($start_date && $end_date) {
    $query_total .= " AND cm.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$result_total = mysqli_query($koneksi, $query_total);
$totals = mysqli_fetch_assoc($result_total);

$sheet->setCellValue('A' . $row, 'Total Golongan Darah/WB/PRC')
      ->mergeCells('A' . $row . ':D' . $row)
      ->getStyle('A' . $row . ':D' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->setCellValue('E' . $row, $totals['total_a'])
      ->setCellValue('F' . $row, $totals['total_b'])
      ->setCellValue('G' . $row, $totals['total_ab'])
      ->setCellValue('H' . $row, $totals['total_o'])
      ->setCellValue('J' . $row, $totals['total_wb'])
      ->setCellValue('K' . $row, $totals['total_prc']);
$sheet->getStyle('E' . $row . ':K' . $row)->getFont()->setBold(true);
$sheet->getStyle('A' . $row . ':K' . $row)->getBorders()
      ->getAllBorders()
      ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->setCellValue('P' . $row, $totals['total_kantong']);
$sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setBold(true);
$sheet->getStyle('A' . $row . ':P' . $row)->getBorders()
      ->getAllBorders()
      ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

$row += 2;

$sheet->setCellValue('A' . $row, 'Kepala Ruangan Instalasi UTDRS')
      ->mergeCells('A' . $row . ':P' . $row)
      ->getStyle('A' . $row . ':P' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setName('Times New Roman');

$row ++;
$sheet->getRowDimension($row)->setRowHeight(60);

$drawing = new Drawing();
$drawing->setName('Signature');
$drawing->setDescription('Signature');
$drawing->setPath('../assets/images/sri.png');
$drawing->setHeight(80); 
$drawing->setCoordinates('P' . $row);
$drawing->setWorksheet($sheet);

$row ++;

$sheet->setCellValue('A' . $row, 'Sri Normayani, A.Md AK, SKM')
      ->mergeCells('A' . $row . ':P' . $row)
      ->getStyle('A' . $row . ':P' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
      $sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setName('Times New Roman');
$row ++; 

$sheet->setCellValue('A' . $row, 'NIP. 19730723 199311 2 001')
      ->mergeCells('A' . $row . ':P' . $row)
      ->getStyle('A' . $row . ':P' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setName('Times New Roman');

$writer = new Xls($spreadsheet);
$writer->save('php://output');
?>
