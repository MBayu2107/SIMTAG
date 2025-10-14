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
header('Content-Disposition: attachment;filename="Lembar_Kerja_Golongan_Darah_UTDRS.xls"');
header('Cache-Control: max-age=0');

$sheet->setCellValue('A1', 'Lembar Kerja Pemeriksaan Golongan Darah')
      ->mergeCells('A1:K1')
      ->getStyle('A1:K1')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:K1')->getFont()->setBold(true)->setSize(14)  ->setName('Times New Roman');
$sheet->setCellValue('A2', 'Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan ' . date('F Y'))
      ->mergeCells('A2:K2')
      ->getStyle('A2:K2')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2:K2')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');

$sheet->setCellValue('A4', 'No')
      ->setCellValue('B4', 'Tanggal Permintaan')
      ->setCellValue('C4', 'Nama Pasien')
      ->setCellValue('D4', 'NO. RMK')
      ->setCellValue('E4', 'Ruangan')
      ->setCellValue('F4', 'Umur')
      ->setCellValue('G4', 'Diagnosa')
      ->setCellValue('H4', 'Dokter Yang Meminta')
      ->setCellValue('I4', 'NO Pemeriksaan (NO. Lab)')
      ->setCellValue('J4', 'Hasil')
      ->setCellValue('K4', 'Status');

$sheet->getStyle('A4:K4')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('A4:K4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A4:K4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

$sheet->getColumnDimension('A')->setWidth(5);   
$sheet->getColumnDimension('B')->setWidth(20); 
$sheet->getColumnDimension('C')->setWidth(25);  
$sheet->getColumnDimension('D')->setWidth(15);  
$sheet->getColumnDimension('E')->setWidth(20);  
$sheet->getColumnDimension('F')->setWidth(10); 
$sheet->getColumnDimension('G')->setWidth(30);  
$sheet->getColumnDimension('H')->setWidth(25); 
$sheet->getColumnDimension('I')->setWidth(30);  
$sheet->getColumnDimension('J')->setWidth(15);
$sheet->getColumnDimension('K')->setWidth(15);

$sheet->getRowDimension(1)->setRowHeight(30); 
$sheet->getRowDimension(2)->setRowHeight(25); 
$sheet->getRowDimension(3)->setRowHeight(25);

$query = "SELECT * FROM tbl_golda";
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);
$row = 5; 
$no = 0;

while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    $sheet->setCellValue('A' . $row, $no);
    $sheet->setCellValue('B' . $row, $data['tanggal']);
    $sheet->setCellValue('C' . $row, $data['nama_pasien']);
    $sheet->setCellValue('D' . $row, $data['no_rmk']);
    $sheet->setCellValue('E' . $row, $data['ruangan']);
    $sheet->setCellValue('F' . $row, $data['umur']);
    $sheet->setCellValue('G' . $row, $data['diagnosa']);
    $sheet->setCellValue('H' . $row, $data['dokter']);
    $sheet->setCellValue('I' . $row, $data['no_pemeriksaan']);
    $sheet->setCellValue('J' . $row, $data['hasil']);
    $sheet->setCellValue('K' . $row, $data['status']);

    $sheet->getStyle('A' . $row . ':K' . $row)->getFont()->setName('Times New Roman');
    $sheet->getStyle('A' . $row . ':K' . $row)->getBorders()->getAllBorders()
        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $row++;
}

$query_total = "SELECT COUNT(nama_pasien) AS total FROM tbl_golda";
if ($start_date && $end_date) {
    $query_total .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}
$result_total = mysqli_query($koneksi, $query_total);
$totals = mysqli_fetch_assoc($result_total);

$sheet->setCellValue('A' . $row, 'Total Pasien')
      ->mergeCells('A' . $row . ':J' . $row)
      ->getStyle('A' . $row . ':J' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->setCellValue('K' . $row, $totals['total'] ?? 0);
$sheet->getStyle('A' . $row . ':K' . $row)->getFont()->setBold(true);
$sheet->getStyle('A' . $row . ':K' . $row)->getBorders()        ->getAllBorders()
      ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

$row += 2;

$sheet->setCellValue('A' . $row, 'Kepala Ruangan Instalasi UTDRS')
      ->mergeCells('A' . $row . ':K' . $row)
      ->getStyle('A' . $row . ':K' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':K' . $row)->getFont()->setName('Times New Roman');

$row ++;
$sheet->getRowDimension($row)->setRowHeight(60);

$drawing = new Drawing();
$drawing->setName('Signature');
$drawing->setDescription('Signature');
$drawing->setPath('../assets/images/sri.png');
$drawing->setHeight(80); 
$drawing->setCoordinates('K' . $row);
$drawing->setWorksheet($sheet);

$row ++;

$sheet->setCellValue('A' . $row, 'Sri Normayani, A.Md AK, SKM')
      ->mergeCells('A' . $row . ':K' . $row)
      ->getStyle('A' . $row . ':K' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
      $sheet->getStyle('A' . $row . ':K' . $row)->getFont()->setName('Times New Roman');
$row ++; 

$sheet->setCellValue('A' . $row, 'NIP. 19730723 199311 2 001')
      ->mergeCells('A' . $row . ':K' . $row)
      ->getStyle('A' . $row . ':K' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':K' . $row)->getFont()->setName('Times New Roman');

$writer = new Xls($spreadsheet);
$writer->save('php://output');
?>
