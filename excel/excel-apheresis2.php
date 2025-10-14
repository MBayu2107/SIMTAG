<?php
require '../vendor/autoload.php';
include "../koneksi.php";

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
header('Content-Disposition: attachment;filename="Lembar_Kerja_Apheresis_UTDRS.xls"');
header('Cache-Control: max-age=0');

$sheet->setCellValue('A1', 'Lembar Kerja Pemeriksaan Apheresis')
      ->mergeCells('A1:J1')
      ->getStyle('A1:J1')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:J1')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');
$sheet->setCellValue('A2', 'Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan ' . date('F Y'))
      ->mergeCells('A2:J2')
      ->getStyle('A2:J2')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2:J2')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');

$sheet->setCellValue('A3', 'No')
      ->setCellValue('B3', 'Hari, Tanggal')
      ->setCellValue('C3', 'Nama Pasien')
      ->setCellValue('D3', 'NO. RMK')
      ->setCellValue('E3', 'Ruangan')
      ->setCellValue('F3', 'Umur')
      ->setCellValue('G3', 'Diagnosa')
      ->setCellValue('H3', 'Dokter Yang Meminta')
      ->setCellValue('I3', 'Jenis Terapi')
      ->setCellValue('J3', 'Status');

$sheet->getStyle('A3:J3')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('A3:J3')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A3:J3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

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

$sheet->getRowDimension(1)->setRowHeight(30); 
$sheet->getRowDimension(2)->setRowHeight(25); 
$sheet->getRowDimension(3)->setRowHeight(20);

$query_total_pasien = "SELECT COUNT(*) AS total_pasien 
                       FROM tbl_apheresis";

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query_total_pasien .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query_total_pasien);
$data = mysqli_fetch_array($tampil);
$total_pasien = $data['total_pasien'];

$query = "SELECT * FROM tbl_apheresis";
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);
$row = 4; 
$no = 0;
while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    $sheet->setCellValue('A' . $row, $no)
          ->setCellValue('B' . $row, $data['tanggal'])
          ->setCellValue('C' . $row, $data['nama_pasien'])
          ->setCellValue('D' . $row, $data['no_rmk'])
          ->setCellValue('E' . $row, $data['ruangan'])
          ->setCellValue('F' . $row, $data['umur'])
          ->setCellValue('G' . $row, $data['diagnosa'])
          ->setCellValue('H' . $row, $data['dokter'])
          ->setCellValue('I' . $row, $data['terapi'])
          ->setCellValue('J' . $row, $data['status']);

      $sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setName('Times New Roman');
      $sheet->getStyle('A' . $row . ':J' . $row)->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $row++;
}

$sheet->setCellValue('A' . $row, 'Total Pasien')
      ->mergeCells('A' . $row . ':I' . $row)
      ->getStyle('A' . $row . ':I' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->setCellValue('J' . $row, $total_pasien);
$sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setBold(true);
$sheet->getStyle('A' . $row . ':J' . $row)->getBorders()->getAllBorders()
      ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

$row++;

$sheet->setCellValue('A' . $row, 'Kepala Ruangan Instalasi UTDRS')
      ->mergeCells('A' . $row . ':J' . $row)
      ->getStyle('A' . $row . ':J' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setName('Times New Roman');

$row ++;
$sheet->getRowDimension($row)->setRowHeight(60);

$drawing = new Drawing();
$drawing->setName('Signature');
$drawing->setDescription('Signature');
$drawing->setPath('../assets/images/sri.png');
$drawing->setHeight(80); 
$drawing->setCoordinates('J' . $row);
$drawing->setWorksheet($sheet);

$row ++; 

$sheet->setCellValue('A' . $row, 'Sri Normayani, A.Md AK, SKM')
      ->mergeCells('A' . $row . ':J' . $row)
      ->getStyle('A' . $row . ':J' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
      $sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setName('Times New Roman');
$row ++; 

$sheet->setCellValue('A' . $row, 'NIP. 19730723 199311 2 001')
      ->mergeCells('A' . $row . ':J' . $row)
      ->getStyle('A' . $row . ':J' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setName('Times New Roman');

$writer = new Xls($spreadsheet);
$writer->save('php://output');
?>
