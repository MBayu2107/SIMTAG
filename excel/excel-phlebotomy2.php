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
header('Content-Disposition: attachment;filename="Lembar_Kerja_Phlebotomy_UTDRS.xls"');
header('Cache-Control: max-age=0');

$sheet->setCellValue('A1', 'Lembar Kerja Pemeriksaan Phlebotomy')
      ->mergeCells('A1:R1')
      ->getStyle('A1:R1')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:R1')->getFont()->setBold(true)->setSize(14)  ->setName('Times New Roman');
$sheet->setCellValue('A2', 'Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan ' . date('F Y'))
      ->mergeCells('A2:R2')
      ->getStyle('A2:R2')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2:R2')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');

$sheet->setCellValue('A4', 'No')
      ->mergeCells('A4:A5')
      ->setCellValue('B4', 'Nama Pasien')
      ->mergeCells('B4:B5')
      ->setCellValue('C4', 'Tanggal Permintaan')
      ->mergeCells('C4:C5')
      ->setCellValue('D4', 'NO. RMK')
      ->mergeCells('D4:D5')
      ->setCellValue('E4', 'Ruangan')
      ->mergeCells('E4:E5')
      ->setCellValue('F4', 'Umur')
      ->mergeCells('F4:F5')
      ->setCellValue('G4', 'Diagnosa')
      ->mergeCells('G4:G5')
      ->setCellValue('H4', 'Dokter Yang Meminta')
      ->mergeCells('H4:H5')
      ->setCellValue('I4', 'Nomor Kantong')
      ->mergeCells('I4:I5')
      ->setCellValue('J4', 'Pemeriksaan Gol Darah')
      ->mergeCells('J4:M4')
      ->setCellValue('N4', 'Rh')
      ->mergeCells('N4:N5')
      ->setCellValue('O4', 'WB')
      ->mergeCells('O4:O5')
      ->setCellValue('P4', 'Nama Pemeriksa')
      ->mergeCells('P4:P5')
      ->setCellValue('Q4', 'Volume')
      ->mergeCells('Q4:Q5')
      ->setCellValue('R4', 'Status')
      ->mergeCells('R4:R5');

$sheet->setCellValue('J5', 'A')
      ->setCellValue('K5', 'B')
      ->setCellValue('L5', 'AB')
      ->setCellValue('M5', 'O');

$sheet->getStyle('A4:r4')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('J5:M5')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('A4:R4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A5:R5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A4:R4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('J5:M5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

$sheet->getColumnDimension('A')->setWidth(5);   
$sheet->getColumnDimension('B')->setWidth(20); 
$sheet->getColumnDimension('C')->setWidth(25);  
$sheet->getColumnDimension('D')->setWidth(15);  
$sheet->getColumnDimension('E')->setWidth(15);  
$sheet->getColumnDimension('F')->setWidth(15); 
$sheet->getColumnDimension('G')->setWidth(25);  
$sheet->getColumnDimension('H')->setWidth(30); 
$sheet->getColumnDimension('I')->setWidth(20);  
$sheet->getColumnDimension('J')->setWidth(8);
$sheet->getColumnDimension('K')->setWidth(8);
$sheet->getColumnDimension('L')->setWidth(8);
$sheet->getColumnDimension('M')->setWidth(8);
$sheet->getColumnDimension('N')->setWidth(6);
$sheet->getColumnDimension('O')->setWidth(6);
$sheet->getColumnDimension('P')->setWidth(20);
$sheet->getColumnDimension('Q')->setWidth(15);
$sheet->getColumnDimension('R')->setWidth(15);

$sheet->getRowDimension(1)->setRowHeight(30); 
$sheet->getRowDimension(2)->setRowHeight(25); 
$sheet->getRowDimension(3)->setRowHeight(20);
$sheet->getRowDimension(4)->setRowHeight(20);

$query = "SELECT * FROM tbl_phlebotomy";
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);
$row = 6;
$no = 0;

while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    $sheet->setCellValue('A' . $row, $no)
          ->setCellValue('B' . $row, $data['nama_pasien'])
          ->setCellValue('C' . $row, $data['tanggal'])
          ->setCellValue('D' . $row, $data['no_rmk'])
          ->setCellValue('E' . $row, $data['ruangan'])
          ->setCellValue('F' . $row, $data['umur'])
          ->setCellValue('G' . $row, $data['diagnosa'])
          ->setCellValue('H' . $row, $data['dokter'])
          ->setCellValue('I' . $row, $data['no_kantong'])
          ->setCellValue('J' . $row, $data['golda_a'])
          ->setCellValue('K' . $row, $data['golda_b'])
          ->setCellValue('L' . $row, $data['golda_ab'])
          ->setCellValue('M' . $row, $data['golda_o'])
          ->setCellValue('N' . $row, $data['rhesus']);

          $wb = !empty($data['wb']) ? '✅' : '';
          $sheet->setCellValue('O' . $row, $wb)

          ->setCellValue('P' . $row, $data['nama_pemeriksa'])
          ->setCellValue('Q' . $row, $data['volume'])
          ->setCellValue('R' . $row, $data['status']);

    $sheet->getStyle('A' . $row . ':R' . $row)->getFont()->setName('Times New Roman');
    $sheet->getStyle('A' . $row . ':R' . $row)->getBorders()->getAllBorders()
        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $row++;
}

$query_total = "SELECT COUNT(nama_pasien) AS total FROM tbl_phlebotomy";
if ($start_date && $end_date) {
    $query_total .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$result_total = mysqli_query($koneksi, $query_total);
$totals = mysqli_fetch_assoc($result_total);

$sheet->setCellValue('A' . $row, 'Total Pasien')
      ->mergeCells('A' . $row . ':Q' . $row)
      ->getStyle('A' . $row . ':Q' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->setCellValue('R' . $row, $totals['total'] ?? 0);
$sheet->getStyle('A' . $row . ':R' . $row)->getFont()->setBold(true);
$sheet->getStyle('A' . $row . ':R' . $row)->getBorders()        ->getAllBorders()
      ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

$row += 2;

$sheet->setCellValue('A' . $row, 'Kepala Ruangan Instalasi UTDRS')
      ->mergeCells('A' . $row . ':R' . $row)
      ->getStyle('A' . $row . ':R' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':R' . $row)->getFont()->setName('Times New Roman');

$row ++;
$sheet->getRowDimension($row)->setRowHeight(60);

$drawing = new Drawing();
$drawing->setName('Signature');
$drawing->setDescription('Signature');
$drawing->setPath('../assets/images/sri.png');
$drawing->setHeight(80); 
$drawing->setCoordinates('R' . $row);
$drawing->setWorksheet($sheet);

$row ++;

$sheet->setCellValue('A' . $row, 'Sri Normayani, A.Md AK, SKM')
      ->mergeCells('A' . $row . ':R' . $row)
      ->getStyle('A' . $row . ':R' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
      $sheet->getStyle('A' . $row . ':R' . $row)->getFont()->setName('Times New Roman');
$row ++; 

$sheet->setCellValue('A' . $row, 'NIP. 19730723 199311 2 001')
      ->mergeCells('A' . $row . ':R' . $row)
      ->getStyle('A' . $row . ':R' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':R' . $row)->getFont()->setName('Times New Roman');

$writer = new Xls($spreadsheet);
$writer->save('php://output');
?>
