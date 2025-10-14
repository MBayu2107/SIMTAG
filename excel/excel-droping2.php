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
      ->setOrientation(PageSetup::ORIENTATION_PORTRAIT);

$sheet->getPageMargins()->setTop(0.5);
$sheet->getPageMargins()->setRight(0.5);
$sheet->getPageMargins()->setLeft(0.5);
$sheet->getPageMargins()->setBottom(0.5);

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Data_Droping_UTDRS.xls"');
header('Cache-Control: max-age=0');

$sheet->setCellValue('A1', 'Data Droping dari UDD PMI dan Jumlah Pelayanan diUTDRS Ulin Banjarmasin')
      ->mergeCells('A1:M1')
      ->getStyle('A1:M1')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:M1')->getFont()->setBold(true)->setSize(14)  ->setName('Times New Roman');
$sheet->setCellValue('A2', 'Berdasarkan Status Pembayaran Pasien Bulan ' . date('F Y'))
      ->mergeCells('A2:M2')
      ->getStyle('A2:M2')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2:M2')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');

$sheet->setCellValue('A4', 'Tanggal')
      ->mergeCells('A4:A5')
      ->setCellValue('B4', 'Jenis Darah')
      ->mergeCells('B4:B5')
      ->setCellValue('C4', 'Golongan Darah')
      ->mergeCells('C4:F4')
      ->setCellValue('G4', 'Total Distribusi')
      ->mergeCells('G4:G5')
      ->setCellValue('F4', 'BPJS')
      ->mergeCells('F4:F5')
      ->setCellValue('H4', 'JamKesDa/Prov')
      ->mergeCells('H4:H5')
      ->setCellValue('I4', 'Dana Pendamping')
      ->mergeCells('I4:I5')
      ->setCellValue('J4', 'Umum')
      ->mergeCells('J4:J5')
      ->setCellValue('K4', 'Pihak Ketiga')
      ->mergeCells('K4:K5')
      ->setCellValue('L4', 'Total')
      ->mergeCells('L4:L5')
      ->setCellValue('M4', 'Status')
      ->mergeCells('M4:M5');

$sheet->setCellValue('C5', 'A')
      ->setCellValue('D5', 'B')
      ->setCellValue('E5', 'AB')
      ->setCellValue('F5', 'O')
      ->setCellValue('B6', 'WB')
      ->setCellValue('B7', 'PRC');

$sheet->getStyle('A4:M4')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('C5:F5')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('B6:B7')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('A4:M4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A5:M5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A4:M4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('E5:F5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

$sheet->getColumnDimension('A')->setWidth(15);   
$sheet->getColumnDimension('B')->setWidth(15); 
$sheet->getColumnDimension('C')->setWidth(6);  
$sheet->getColumnDimension('D')->setWidth(6);  
$sheet->getColumnDimension('E')->setWidth(6);  
$sheet->getColumnDimension('F')->setWidth(6); 
$sheet->getColumnDimension('G')->setWidth(20);  
$sheet->getColumnDimension('H')->setWidth(20); 
$sheet->getColumnDimension('I')->setWidth(20);  
$sheet->getColumnDimension('J')->setWidth(20);
$sheet->getColumnDimension('K')->setWidth(15);
$sheet->getColumnDimension('L')->setWidth(15);
$sheet->getColumnDimension('M')->setWidth(15);

$sheet->getRowDimension(1)->setRowHeight(30); 
$sheet->getRowDimension(2)->setRowHeight(25); 
$sheet->getRowDimension(3)->setRowHeight(20);
$sheet->getRowDimension(4)->setRowHeight(20);
$sheet->getRowDimension(5)->setRowHeight(20);
$sheet->getRowDimension(6)->setRowHeight(-1);
$sheet->getStyle('A6:P6')->getAlignment()->setWrapText(true); 
$sheet->getRowDimension(7)->setRowHeight(20);

$query = "SELECT tanggal, golda_a_wb, golda_b_wb, golda_ab_wb, golda_o_wb, golda_a_prc, golda_b_prc, golda_ab_prc, golda_o_prc,
                    total_distribusi, bpjs, jamkesda, dana_pendamping, umum, pihak_ketiga, 
                 (bpjs + jamkesda + dana_pendamping + umum + pihak_ketiga) AS total
          FROM tbl_droping";
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$result = mysqli_query($koneksi, $query);
$row = 6;
$no = 0;

while ($data = mysqli_fetch_assoc($result)) {
    $no++;
    $sheet->mergeCells('A' . $row . ':A' . ($row + 1))
          ->setCellValue('A' . $row, $data['tanggal'])
          ->setCellValue('B' . $row, 'WB')
          ->setCellValue('C' . $row, $data['golda_a_wb'])
          ->setCellValue('D' . $row, $data['golda_b_wb'])
          ->setCellValue('E' . $row, $data['golda_ab_wb'])
          ->setCellValue('F' . $row, $data['golda_o_wb'])
          ->setCellValue('B' . ($row + 1), 'PRC')
          ->setCellValue('C' . ($row + 1), $data['golda_a_prc'])
          ->setCellValue('D' . ($row + 1), $data['golda_b_prc'])
          ->setCellValue('E' . ($row + 1), $data['golda_ab_prc'])
          ->setCellValue('F' . ($row + 1), $data['golda_o_prc'])
          ->mergeCells('G' . $row . ':G' . ($row + 1)) 
          ->setCellValue('G' . $row, $data['total_distribusi'])
          ->mergeCells('H' . $row . ':H' . ($row + 1))
          ->setCellValue('H' . $row, $data['bpjs'])
          ->mergeCells('I' . $row . ':I' . ($row + 1)) 
          ->setCellValue('I' . $row, $data['jamkesda'])
          ->mergeCells('J' . $row . ':J' . ($row + 1)) 
         ->setCellValue('J' . $row, $data['dana_pendamping'])
         ->mergeCells('K' . $row . ':K' . ($row + 1)) 
         ->setCellValue('K' . $row, $data['umum'])
         ->mergeCells('L' . $row . ':L' . ($row + 1))
         ->setCellValue('L' . $row, $data['pihak_ketiga'])
         ->mergeCells('M' . $row . ':M' . ($row + 1))
         ->setCellValue('M' . $row, $data['total']);
    $sheet->getStyle('A' . $row . ':M' . $row)->getFont()->setName('Times New Roman');
    $sheet->getStyle('A' . $row . ':M' . ($row + 1))->getBorders()->getAllBorders()
        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $row += 2;
}

$query_total = "SELECT 
    SUM(total_distribusi) AS ttotal_distribusi,
    SUM(bpjs) AS total_bpjs,
    SUM(jamkesda) AS total_jamkesda,
    SUM(dana_pendamping) AS total_danapendamping,
    SUM(umum) AS total_umum,
    SUM(pihak_ketiga) AS total_pihakketiga,
    SUM(bpjs + jamkesda + dana_pendamping + umum + pihak_ketiga) AS grand_total
    FROM tbl_droping";

if ($start_date && $end_date) {
    $query_total .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$totalResult = mysqli_query($koneksi, $query_total);
$totals = mysqli_fetch_assoc($totalResult);

$sheet->setCellValue('A' . $row, 'Total')
      ->mergeCells('A' . $row . ':F' . $row)
      ->getStyle('A' . $row . ':F' . $row)
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->setCellValue('G' . $row, $totals['ttotal_distribusi'])
      ->setCellValue('H' . $row, $totals['total_bpjs'])
      ->setCellValue('I' . $row, $totals['total_jamkesda'])
      ->setCellValue('J' . $row, $totals['total_danapendamping'])
      ->setCellValue('K' . $row, $totals['total_umum'])
      ->setCellValue('L' . $row, $totals['total_pihakketiga'])
      ->setCellValue('M' . $row, $totals['grand_total']);
$sheet->getStyle('A' . $row . ':M' . $row)->getFont()->setBold(true);
$sheet->getStyle('A' . $row . ':M' . $row)->getBorders()        ->getAllBorders()
      ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

$row += 2;

$sheet->setCellValue('A' . $row, 'Kepala Instalasi UTDRS')
    ->mergeCells('A' . $row . ':F' . $row)
    ->getStyle('A' . $row . ':F' . $row)
    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
$sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setName('Times New Roman');

$sheet->setCellValue('G' . $row, 'Kepala Ruangan Instalasi UTDRS')
    ->mergeCells('G' . $row . ':M' . $row)
    ->getStyle('G' . $row . ':M' . $row)
    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('G' . $row . ':M' . $row)->getFont()->setName('Times New Roman');

$row++;
$sheet->getRowDimension($row)->setRowHeight(60);

$drawingVivin = new Drawing();
$drawingVivin->setName('Signature');
$drawingVivin->setDescription('Signature');
$drawingVivin->setPath('../assets/images/dr.Vivin.png');
$drawingVivin->setHeight(80);
$drawingVivin->setCoordinates('A' . $row);
$drawingVivin->setWorksheet($sheet);

$drawingSri = new Drawing();
$drawingSri->setName('Signature');
$drawingSri->setDescription('Signature');
$drawingSri->setPath('../assets/images/sri.png');
$drawingSri->setHeight(80);
$drawingSri->setCoordinates('M' . $row);
$drawingSri->setWorksheet($sheet);

$row++;

$sheet->setCellValue('A' . $row, 'dr. Wivina Riza Devi, Sp. PK (K)')
    ->mergeCells('A' . $row . ':F' . $row)
    ->getStyle('A' . $row . ':F' . $row)
    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
$sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setName('Times New Roman');

$sheet->setCellValue('G' . $row, 'Sri Normayani, A.Md AK, SKM')
    ->mergeCells('G' . $row . ':M' . $row)
    ->getStyle('G' . $row . ':M' . $row)
    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('G' . $row . ':M' . $row)->getFont()->setName('Times New Roman');

$row++;

$sheet->setCellValue('A' . $row, 'NIP. 19721022 200212 2 005')
    ->mergeCells('A' . $row . ':F' . $row)
    ->getStyle('A' . $row . ':F' . $row)
    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
$sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setName('Times New Roman');

$sheet->setCellValue('G' . $row, 'NIP. 19730723 199311 2 001')
    ->mergeCells('G' . $row . ':M' . $row)
    ->getStyle('G' . $row . ':M' . $row)
    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('G' . $row . ':M' . $row)->getFont()->setName('Times New Roman');

$writer = new Xls($spreadsheet);
$writer->save('php://output');
?>
