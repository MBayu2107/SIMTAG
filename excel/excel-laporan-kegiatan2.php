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
header('Content-Disposition: attachment;filename="LAPORAN_KEGIATAN_UTDRS.xls"');
header('Cache-Control: max-age=0');

$sheet->setCellValue('A1', 'LAPORAN KEGIATAN INSTALASI UTDRS ULIN BANJARMASIN')
      ->mergeCells('A1:P1')
      ->getStyle('A1:P1')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:P1')->getFont()->setBold(true)->setSize(14)  ->setName('Times New Roman');
$sheet->setCellValue('A2', 'BULAN ' . date('F Y'))
      ->mergeCells('A2:P2')
      ->getStyle('A2:P2')
      ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2:P2')->getFont()->setBold(true)->setSize(14)->setName('Times New Roman');

$sheet->setCellValue('A4', 'Tanggal')
      ->mergeCells('A4:A5')
      ->setCellValue('B4', 'Jumlah Pasien')
      ->mergeCells('B4:B5')
      ->setCellValue('C4', 'Jenis Kelamin')
      ->mergeCells('C4:D4')
      ->setCellValue('E4', 'Jenis Darah')
      ->mergeCells('E4:F4')
      ->setCellValue('G4', 'Crossmatch')
      ->mergeCells('G4:J4')
      ->setCellValue('K4', 'Jumlah Crossmatch')
      ->mergeCells('K4:K5')
      ->setCellValue('L4', 'Phlebotomy')
      ->mergeCells('L4:L5')
      ->setCellValue('M4', 'Apheresis')
      ->mergeCells('M4:M5')
      ->setCellValue('N4', 'Coomb Test')
      ->mergeCells('N4:N5')
      ->setCellValue('O4', 'Golongan Darah')
      ->mergeCells('O4:O5')
      ->setCellValue('P4', 'Total Pemeriksaan')
      ->mergeCells('P4:P5');

$sheet->setCellValue('C5', 'L')
      ->setCellValue('D5', 'P')
      ->setCellValue('E5', 'WB')
      ->setCellValue('F5', 'PRC')
      ->setCellValue('G5', 'A')
      ->setCellValue('H5', 'B')
      ->setCellValue('I5', 'AB')
      ->setCellValue('J5', 'O');

$sheet->getStyle('A4:P4')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('C5:J5')->getFont()->setBold(true)->setName('Times New Roman');
$sheet->getStyle('A4:P4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A5:P5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
$sheet->getStyle('A4:P4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('C5:J5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

$sheet->getColumnDimension('A')->setWidth(15);   
$sheet->getColumnDimension('B')->setWidth(15); 
$sheet->getColumnDimension('C')->setWidth(6);  
$sheet->getColumnDimension('D')->setWidth(6);  
$sheet->getColumnDimension('E')->setWidth(6);  
$sheet->getColumnDimension('F')->setWidth(6); 
$sheet->getColumnDimension('G')->setWidth(6);  
$sheet->getColumnDimension('H')->setWidth(6); 
$sheet->getColumnDimension('I')->setWidth(6);  
$sheet->getColumnDimension('J')->setWidth(6);
$sheet->getColumnDimension('K')->setWidth(25);
$sheet->getColumnDimension('L')->setWidth(15);
$sheet->getColumnDimension('M')->setWidth(15);
$sheet->getColumnDimension('N')->setWidth(15);
$sheet->getColumnDimension('O')->setWidth(20);
$sheet->getColumnDimension('P')->setWidth(18);

$sheet->getRowDimension(1)->setRowHeight(30); 
$sheet->getRowDimension(2)->setRowHeight(25); 
$sheet->getRowDimension(3)->setRowHeight(20);
$sheet->getRowDimension(4)->setRowHeight(20);
$sheet->getRowDimension(5)->setRowHeight(20);
$sheet->getRowDimension(6)->setRowHeight(-1);
$sheet->getStyle('A6:P6')->getAlignment()->setWrapText(true); 

$total_values = array(
    'jumlah_pasien' => 0,
    'lelaki' => 0,
    'perempuan' => 0,
    'wb' => 0,
    'prc' => 0,
    'golda_a' => 0,
    'golda_b' => 0,
    'golda_ab' => 0,
    'golda_o' => 0,
    'jumlah_crossmatch' => 0,
    'phlebotomy' => 0,
    'apheresis' => 0,
    'coombtes' => 0,
    'cek_golda' => 0,
    'total_pemeriksaan' => 0
);

$query = "SELECT c.tanggal, 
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
                     FROM tbl_crossmatch
                     WHERE tanggal = c.tanggal
                 ) AS golda_a,
                 (
                     SELECT SUM(golda_b)
                     FROM tbl_crossmatch
                     WHERE tanggal = c.tanggal
                 ) AS golda_b,
                 (
                     SELECT SUM(golda_ab)
                     FROM tbl_crossmatch
                     WHERE tanggal = c.tanggal
                 ) AS golda_ab,
                 (
                     SELECT SUM(golda_o)
                     FROM tbl_crossmatch
                     WHERE tanggal = c.tanggal
                 ) AS golda_o,
                 (
                     SELECT SUM(jumlah_kantong)
                     FROM tbl_crossmatch
                     WHERE tanggal = c.tanggal
                 ) AS jumlah_crossmatch,
                 (SELECT COUNT(*) FROM tbl_phlebotomy WHERE tanggal = c.tanggal) AS phlebotomy,
                 (SELECT COUNT(*) FROM tbl_apheresis WHERE tanggal = c.tanggal) AS apheresis,
                 (SELECT COUNT(*) FROM tbl_coombtes WHERE tanggal = c.tanggal) AS coombtes,
                 (SELECT COUNT(*) FROM tbl_golda WHERE tanggal = c.tanggal) AS cek_golda,
                 (COUNT(c.id_crossmatch) + 
                  (SELECT COUNT(*) FROM tbl_phlebotomy WHERE tanggal = c.tanggal) +
                  (SELECT COUNT(*) FROM tbl_apheresis WHERE tanggal = c.tanggal) +
                  (SELECT COUNT(*) FROM tbl_coombtes WHERE tanggal = c.tanggal) +
                  (SELECT COUNT(*) FROM tbl_golda WHERE tanggal = c.tanggal)) AS total_pemeriksaan
          FROM tbl_crossmatch c
          LEFT JOIN tbl_kantong k ON c.id_crossmatch = k.id_crossmatch";

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " WHERE c.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$query .= " GROUP BY c.tanggal ORDER BY c.tanggal DESC";

$result = mysqli_query($koneksi, $query);


$row = 6;
$no = 0;

if (mysqli_num_rows($result) > 0) {
    $row_number = 6;
    while ($data = mysqli_fetch_assoc($result)) {
        $sheet->setCellValue('A' . $row_number, $data['tanggal'])
              ->setCellValue('B' . $row_number, $data['jumlah_pasien'])
              ->setCellValue('C' . $row_number, $data['lelaki'])
              ->setCellValue('D' . $row_number, $data['perempuan'])
              ->setCellValue('E' . $row_number, $data['wb'])
              ->setCellValue('F' . $row_number, $data['prc'])
              ->setCellValue('G' . $row_number, $data['golda_a'])
              ->setCellValue('H' . $row_number, $data['golda_b'])
              ->setCellValue('I' . $row_number, $data['golda_ab'])
              ->setCellValue('J' . $row_number, $data['golda_o'])
              ->setCellValue('K' . $row_number, $data['jumlah_crossmatch'])
              ->setCellValue('L' . $row_number, $data['phlebotomy'])
              ->setCellValue('M' . $row_number, $data['apheresis'])
              ->setCellValue('N' . $row_number, $data['coombtes'])
              ->setCellValue('O' . $row_number, $data['cek_golda'])
              ->setCellValue('P' . $row_number, $data['total_pemeriksaan']);

        $sheet->getStyle('A' . $row_number . ':P' . $row_number)->getFont()->setName('Times New Roman');
        $sheet->getStyle('A' . $row_number . ':P' . $row_number)->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $total_values['jumlah_pasien'] += $data['jumlah_pasien'];
        $total_values['lelaki'] += $data['lelaki'];
        $total_values['perempuan'] += $data['perempuan'];
        $total_values['wb'] += $data['wb'];
        $total_values['prc'] += $data['prc'];
        $total_values['golda_a'] += $data['golda_a'];
        $total_values['golda_b'] += $data['golda_b'];
        $total_values['golda_ab'] += $data['golda_ab'];
        $total_values['golda_o'] += $data['golda_o'];
        $total_values['jumlah_crossmatch'] += $data['jumlah_crossmatch'];
        $total_values['phlebotomy'] += $data['phlebotomy'];
        $total_values['apheresis'] += $data['apheresis'];
        $total_values['coombtes'] += $data['coombtes'];
        $total_values['cek_golda'] += $data['cek_golda'];
        $total_values['total_pemeriksaan'] += $data['total_pemeriksaan'];

    $sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setName('Times New Roman');
    $sheet->getStyle('A' . $row . ':P' . $row)->getBorders()->getAllBorders()
        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $row_number++;
    }
    
    $sheet->setCellValue('A' . $row_number, 'Total')
          ->setCellValue('B' . $row_number, $total_values['jumlah_pasien'])
          ->setCellValue('C' . $row_number, $total_values['lelaki'])
          ->setCellValue('D' . $row_number, $total_values['perempuan'])
          ->setCellValue('E' . $row_number, $total_values['wb'])
          ->setCellValue('F' . $row_number, $total_values['prc'])
          ->setCellValue('G' . $row_number, $total_values['golda_a'])
          ->setCellValue('H' . $row_number, $total_values['golda_b'])
          ->setCellValue('I' . $row_number, $total_values['golda_ab'])
          ->setCellValue('J' . $row_number, $total_values['golda_o'])
          ->setCellValue('K' . $row_number, $total_values['jumlah_crossmatch'])
          ->setCellValue('L' . $row_number, $total_values['phlebotomy'])
          ->setCellValue('M' . $row_number, $total_values['apheresis'])
          ->setCellValue('N' . $row_number, $total_values['coombtes'])
          ->setCellValue('O' . $row_number, $total_values['cek_golda'])
          ->setCellValue('P' . $row_number, $total_values['total_pemeriksaan']);

    $sheet->getStyle('A' . $row_number . ':P' . $row_number)->getFont()->setName('Times New Roman');
    $sheet->getStyle('A' . $row_number . ':P' . $row_number)->getBorders()->getAllBorders()
        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
}

$row += 5;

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
