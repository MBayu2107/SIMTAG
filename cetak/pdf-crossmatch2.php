<?php

require_once '../vendor/autoload.php'; // Path sesuai dengan instalasi Dompdf Anda
use Dompdf\Dompdf;
use Dompdf\Options;

// Koneksi database
include "../koneksi.php";

// Inisialisasi Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('isRemoteEnabled', true); 

$dompdf = new Dompdf($options);



$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
// Query untuk mengambil data dari dua tabel yang berelasi
$query = "
    SELECT cm.id_crossmatch, cm.nama_pasien, cm.ruangan, cm.golda_a, cm.golda_b, cm.golda_ab, cm.golda_o,
           cm.diagnosa, cm.dokter, cm.hasil, cm.nama_pemeriksa, cm.jumlah_kantong,
           nk.no_kantong, nk.rhesus, nk.wb, nk.prc
    FROM tbl_crossmatch AS cm
    LEFT JOIN tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch
";

if (!empty($start_date) && !empty($end_date)) {
    $query .= " WHERE cm.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$totalGolda = [
    'golda_a' => 0,
    'golda_b' => 0,
    'golda_ab' => 0,
    'golda_o' => 0,
    'wb' => 0,
    'prc' => 0,
    'jumlah_kantong' => 0,
];

$result = mysqli_query($koneksi, $query);

// Inisialisasi array untuk mengelompokkan data
$dataGrouped = [];

$totalGolda['wb'] = 0;  // Reset to 0
$totalGolda['prc'] = 0; 
while ($data = mysqli_fetch_assoc($result)) {
    $id_crossmatch = $data['id_crossmatch'];

    // Jika id_crossmatch belum ada dalam array, buat entri baru
    if (!isset($dataGrouped[$id_crossmatch])) {
        $dataGrouped[$id_crossmatch] = [
            'nama_pasien' => $data['nama_pasien'],
            'ruangan' => $data['ruangan'],
            'golda_a' => $data['golda_a'],
            'golda_b' => $data['golda_b'],
            'golda_ab' => $data['golda_ab'],
            'golda_o' => $data['golda_o'],
            'diagnosa' => $data['diagnosa'],
            'dokter' => $data['dokter'],
            'hasil' => $data['hasil'],
            'nama_pemeriksa' => $data['nama_pemeriksa'],
            'jumlah_kantong' => $data['jumlah_kantong'],
            'no_kantong' => [],
            'rhesus' => [],
            'wb' => [],
            'prc' => []
        ];
    }

    // Tambahkan data nomor kantong, rhesus, WB, dan PRC ke dalam array
    $dataGrouped[$id_crossmatch]['no_kantong'][] = $data['no_kantong'];
    $dataGrouped[$id_crossmatch]['rhesus'][] = $data['rhesus'] ? '+' : '';
    $dataGrouped[$id_crossmatch]['wb'][] = $data['wb'] ? 'V' : '';
    $dataGrouped[$id_crossmatch]['prc'][] = $data['prc'] ? 'V' : '';

    // Inisialisasi array untuk total tanpa duplikasi
    $totalGolda = [
        'golda_a' => 0,
        'golda_b' => 0,
        'golda_ab' => 0,
        'golda_o' => 0,
        'wb' => 0,
        'prc' => 0,
        'jumlah_kantong' => 0,
    ];

    // Hitung total berdasarkan data yang sudah dikelompokkan
    foreach ($dataGrouped as $data) {
        $totalGolda['golda_a'] += (int)($data['golda_a'] ?? 0);
        $totalGolda['golda_b'] += (int)($data['golda_b'] ?? 0);
        $totalGolda['golda_ab'] += (int)($data['golda_ab'] ?? 0);
        $totalGolda['golda_o'] += (int)($data['golda_o'] ?? 0);
        $totalGolda['jumlah_kantong'] += (int)($data['jumlah_kantong'] ?? 0);

        // Hitung jumlah WB dan PRC
        $totalGolda['wb'] += count(array_filter($data['wb'], fn($wb) => $wb === 'V'));
        $totalGolda['prc'] += count(array_filter($data['prc'], fn($prc) => $prc === 'V'));
    }

}

setlocale(LC_TIME, 'id_ID.UTF-8');

// Format bulan dan tahun
$bulan_tahun = strftime('%B %Y'); // Contoh output: Desember 2024

// Mulai membuat HTML
$html = "
<html>
<head>
    <style>
        body { font-family: 'Times', sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid black; text-align: center; }
        th { font-weight: bold; }
        .title { text-align: center; font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>
    <div class='title'>
        Lembar Kerja Pemeriksaan Crossmatch
    </div>
    <div class='title'>
        Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan $bulan_tahun
    </div>
    <table style='margin-top: 50px;'>
    <small>
        Tanggal: " . ($start_date ?: '-') . " s/d " . ($end_date ?: '-') . "
    </small>
        <thead>
            <tr>
                <th rowspan=2>No</th>
                <th rowspan=2>Nama Pasien</th>
                <th rowspan=2>Ruangan</th>
                <th rowspan=2>Nomor Kantong</th>
                <th colspan=4>Pemeriksaan Gol Darah</th>
                <th rowspan=2>Rh</th>
                <th rowspan=2>WB</th>
                <th rowspan=2>PRC</th>
                <th rowspan=2>Diagnosa</th>
                <th rowspan=2>Dokter Yang Meminta</th>
                <th rowspan=2>Hasil</th>
                <th rowspan=2>Nama Pemeriksa</th>
                <th rowspan=2>Jumlah Kantong</th>
            </tr>
            <tr>
                <th>A</th>
                <th>B</th>
                <th>AB</th>
                <th>O</th>
            </tr>
        </thead>
        <tbody>";

// Tambahkan data yang sudah dikelompokkan ke dalam tabel
$no = 1;
foreach ($dataGrouped as $data) {
    $html .= "
        <tr>
            <td>$no</td>
            <td>" . $data['nama_pasien'] . "</td>
            <td>" . $data['ruangan'] . "</td>
            <td>" . implode("<br>", $data['no_kantong']) . "</td>
            <td>" . $data['golda_a'] . "</td>
            <td>" . $data['golda_b'] . "</td>
            <td>" . $data['golda_ab'] . "</td>
            <td>" . $data['golda_o'] . "</td>
            <td>" . implode("<br>", $data['rhesus']) . "</td>
            <td>" . implode("<br>", $data['wb']) . "</td>
            <td>" . implode("<br>", $data['prc']) . "</td>
            <td>" . $data['diagnosa'] . "</td>
            <td>" . $data['dokter'] . "</td>
            <td>" . $data['hasil'] . "</td>
            <td>" . $data['nama_pemeriksa'] . "</td>
            <td>" . $data['jumlah_kantong'] . "</td>
        </tr>";
    $no++;
}

$html .= "</tbody>
          <tfoot>
            <tr>
                <th colspan=4>Total</th>
                <th>" . $totalGolda['golda_a'] . "</th>
                <th>" . $totalGolda['golda_b'] . "</th>
                <th>" . $totalGolda['golda_ab'] . "</th>
                <th>" . $totalGolda['golda_o'] . "</th>
                <th></th>
                <th>" . $totalGolda['wb'] . "</th>
                <th>" . $totalGolda['prc'] . "</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>" . $totalGolda['jumlah_kantong'] . "</th>
            </tr>
        </tfoot>
    </table>
    <div style='margin-top: 50px; text-align: center;'>
        <table style='width: 100%; border: none;'>
            <tr>
                <td style='width: 80%; text-align: center; border: none;'>
                    
                </td>
                <td class style='width: 0%; text-align: center; border: none;'>
                    Kepala Ruangan UTDRS
                    <br>
                    <img src='http://localhost/SIMTAG/assets/images/sri.png' style='width: 80px;'/>
                    <br>
                    <strong>Sri Normayani, A.Md AK, SKM</strong>
                    <br>
                    NIP. 19730723 199311 2 001
                </td>
            </tr>
        </table>
    </div>
</body>
</html>";

// Load HTML ke Dompdf
$dompdf->loadHtml($html);

// Set ukuran kertas A3 dan orientasi landscape
$dompdf->setPaper('A3', 'landscape');

// Render PDF
$dompdf->render();

// Menampilkan PDF di browser
$dompdf->stream("Lembar_Kerja_Crossmatch.pdf", array("Attachment" => false));
?>
