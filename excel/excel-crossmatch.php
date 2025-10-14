<?php
include "../koneksi.php";

// Set header untuk file Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Lembar_Kerja_Crossmatch_UTDRS.xls"');
header('Cache-Control: max-age=0');

// Membuka file Excel dalam format HTML
echo "<html xmlns:x='urn:schemas-microsoft-com:office:excel'>";
echo "<head><style>";
echo "table { border-collapse: collapse; width: 100%; }";
echo "td, th { border: 1px solid black; padding: 2px; text-align: center; }";
echo "</style></head><body>";

// Judul
echo "<h4 style='text-align:center; margin-bottom:5px'>Lembar Kerja Pemeriksaan Crossmatch</h4>";
echo "<h4 style='text-align:center; margin-top:0px'>Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan " . date('F Y') . "</h4>";
echo "<br>";

// Menangani parameter tanggal
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    // Pastikan format tanggal sudah benar sebelum ditampilkan
    $start_date_formatted = date('d F Y', strtotime($start_date));
    $end_date_formatted = date('d F Y', strtotime($end_date));

    // Tampilkan rentang tanggal
    echo "<p style='text-align:left; font-weight:bold;'>Rentang Tanggal: " . $start_date_formatted . " sampai " . $end_date_formatted . "</p>";
}

// Header tabel
echo "<table>";
echo "<tr>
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
    </tr>";
echo "<tr>
        <th>A</th>
        <th>B</th>
        <th>AB</th>
        <th>O</th>
    </tr>";

// Query utama dengan GROUP_CONCAT
$query = "SELECT cm.*, 
                GROUP_CONCAT(nk.no_kantong ORDER BY nk.no_kantong SEPARATOR ', ') AS no_kantong, 
                GROUP_CONCAT(nk.rhesus ORDER BY nk.no_kantong SEPARATOR ', ') AS rhesus,
                GROUP_CONCAT(nk.wb ORDER BY nk.no_kantong SEPARATOR ', ') AS wb,
                GROUP_CONCAT(nk.prc ORDER BY nk.no_kantong SEPARATOR ', ') AS prc
          FROM tbl_crossmatch AS cm
          LEFT JOIN tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch
          WHERE 1=1";

if ($start_date && $end_date) {
    $query .= " AND cm.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$query .= " GROUP BY cm.id_crossmatch ORDER BY cm.id_crossmatch DESC";

$tampil = mysqli_query($koneksi, $query);
$no = 0;

// Menampilkan data
while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    if ($no == 1) {
        echo "<p style='text-align:left;'> " . date('d F Y', strtotime($data['tanggal'])) . "</p>";
    }

    echo "<tr style='text-align:center;'>";
    echo "<td>" . $no . "</td>";
    echo "<td>" . $data['nama_pasien'] . "</td>";
    echo "<td>" . $data['ruangan'] . "</td>";
    echo "<td>" . str_replace(',', '<br>', $data['no_kantong']) . "</td>";
    echo "<td>" . $data['golda_a'] . "</td>";
    echo "<td>" . $data['golda_b'] . "</td>";
    echo "<td>" . $data['golda_ab'] . "</td>";
    echo "<td>" . $data['golda_o'] . "</td>";
    echo "<td>" . $data['rhesus'] . "</td>";
    
    // Tanda centang untuk WB dan PRC
    echo "<td>";
    $wb_items = explode(',', $data['wb']);
    foreach ($wb_items as $item) {
        if (trim($item) !== '') {
            echo "&#9989;<br>"; 
        }
    }
    echo "</td>";
    
    echo "<td>";
    $prc_items = explode(',', $data['prc']);
    foreach ($prc_items as $item) {
        if (trim($item) !== '') {
            echo "&#9989;<br>"; 
        }
    }
    echo "</td>";

    echo "<td>" . $data['diagnosa'] . "</td>";
    echo "<td>" . $data['dokter'] . "</td>";
    echo "<td>" . $data['hasil'] . "</td>";
    echo "<td>" . $data['nama_pemeriksa'] . "</td>";
    echo "<td>" . $data['jumlah_kantong'] . "</td>";
    echo "</tr>";
}

// Query untuk menghitung total
$query_total = "SELECT 
                    (
                        SELECT SUM(golda_a)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_a
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_a
                    ) AS total_a,
                    (
                        SELECT SUM(golda_b)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_b
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_b
                    ) AS total_b,
                    (
                        SELECT SUM(golda_ab)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_ab
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_ab
                    ) AS total_ab,
                    (
                        SELECT SUM(golda_o)
                        FROM (
                            SELECT DISTINCT id_crossmatch, golda_o
                            FROM tbl_crossmatch
                        ) AS unique_crossmatch_o
                    ) AS total_o,
                    COUNT(DISTINCT CASE WHEN nk.wb IS NOT NULL AND nk.wb != '' THEN nk.id_kantong END) AS total_wb,
                    COUNT(DISTINCT CASE WHEN nk.prc IS NOT NULL AND nk.prc != '' THEN nk.id_kantong END) AS total_prc,
                    (
                    SELECT SUM(jumlah_kantong)
                    FROM (
                        SELECT DISTINCT id_crossmatch, jumlah_kantong
                        FROM tbl_crossmatch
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

// Menambahkan baris total di footer tabel
echo "<tr>";
echo "<td colspan='4'><b>Total Golongan Darah/WB/PRC</b></td>";
echo "<td><b>" . ($totals['total_a'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_b'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_ab'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_o'] ?? 0) . "</b></td>";
echo "<td></td>"; // Kolom Rh kosong
echo "<td><b>" . ($totals['total_wb'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_prc'] ?? 0) . "</b></td>";
echo "<td colspan='4'></td>"; // Kolom lain diabaikan
echo "<td><b>" . ($totals['total_kantong'] ?? 0) . "</b></td>";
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
