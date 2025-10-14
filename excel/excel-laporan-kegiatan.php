<?php
include "../koneksi.php";

// Set header untuk file Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Laporan_Kegiatan_UTDRS.xls"');
header('Cache-Control: max-age=0');

// Membuka file Excel dalam format HTML
echo "<html xmlns:x='urn:schemas-microsoft-com:office:excel'>";
echo "<head><style>";
echo "table { border-collapse: collapse; width: 100%; }";
echo "td, th { border: 1px solid black; padding: 2px; text-align: center; }";
echo "</style></head><body>";

// Judul
echo "<h2 style='text-align:center; margin-bottom:5px'>LAPORAN KEGIATAN INSTALASI UTDRS ULIN BANJARMASIN</h2>";
echo "<h2 style='text-align:center; margin-top:0px'>BULAN " . strtoupper(date('F Y')) . "</h2>";
echo "<br>";

// Header tabel
echo "<table>";
echo "<tr>
        <th rowspan=2>Tanggal</th>
        <th rowspan=2>Jumlah Pasien</th>
        <th colspan=2>Jenis Kelamin</th>
        <th colspan=2>Jenis Darah</th>
        <th colspan=4>Crossmatch + Golongan Darah</th>
        <th rowspan=2>Jumlah Crossmatch</th>
        <th rowspan=2>Phlebotomy</th>
        <th rowspan=2>Apheresis</th>
        <th rowspan=2>Coomb Tes</th>
        <th rowspan=2>Gol. Darah</th>
        <th rowspan=2>Total Pemeriksaan</th>
    </tr>";
echo "<tr>
        <th>L</th>
        <th>P</th>
        <th>WB</th>
        <th>PRC</th>
        <th>A</th>
        <th>B</th>
        <th>AB</th>
        <th>O</th>
    </tr>";

// Ambil data dari database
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

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " WHERE c.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$query .= " GROUP BY c.tanggal ORDER BY c.tanggal DESC";

$tampil = mysqli_query($koneksi, $query);
$no = 0;

$total_values = [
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
];

// Menampilkan data
while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    echo "<tr style='text-align:center;'>";
    echo "<td>" . $data['tanggal'] . "</td>";
    echo "<td>" . $data['jumlah_pasien'] . "</td>";
    echo "<td>" . $data['lelaki'] . "</td>";
    echo "<td>" . $data['perempuan'] . "</td>";
    echo "<td>" . $data['wb'] . "</td>";
    echo "<td>" . $data['prc'] . "</td>";
    echo "<td>" . $data['golda_a'] . "</td>";
    echo "<td>" . $data['golda_b'] . "</td>";
    echo "<td>" . $data['golda_ab'] . "</td>";
    echo "<td>" . $data['golda_o'] . "</td>";
    echo "<td>" . $data['jumlah_crossmatch'] . "</td>";
    echo "<td>" . $data['phlebotomy'] . "</td>";
    echo "<td>" . $data['apheresis'] . "</td>";
    echo "<td>" . $data['coombtes'] . "</td>";
    echo "<td>" . $data['cek_golda'] . "</td>";
    echo "<td>" . $data['total_pemeriksaan'] . "</td>";
    echo "</tr>";

    // Menambahkan total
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
}

// Menambahkan baris total di footer tabel
echo "<tr style='font-weight:bold;'>";
echo "<td><b>Total</b></td>";
foreach ($total_values as $value) {
    echo "<td><b>" . $value . "</b></td>";
}
echo "</tr>";

echo "</table><br>";

// Menambahkan ruang untuk tanda tangan
echo "<div class='right-align' style='text-align:right'>";
echo "Kepala Ruangan Instalasi UTDRS<br>";
echo "<br><br><br>";
echo "Sri Normayani, A.Md AK, SKM<br>";
echo "NIP. 19730723 199311 2 001<br>";
echo "</div>";

echo "</body></html>";
?>
