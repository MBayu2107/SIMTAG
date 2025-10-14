<?php
include "../koneksi.php";

// Set header untuk file Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Data_Droping_UTDRS.xls"');
header('Cache-Control: max-age=0');

// Membuka file Excel dalam format HTML
echo "<html xmlns:x='urn:schemas-microsoft-com:office:excel'>";
echo "<head><style>";
echo "table { border-collapse: collapse; width: 100%; }";
echo "td, th { border: 1px solid black; padding: 2px; text-align: center; }";
echo "</style></head><body>";

// Judul
echo "<h4 style='text-align:center; margin-bottom:5px'>Data Droping dari UDD PMI dan Jumlah Pelayanan diUTDRS Ulin Banjarmasin</h4>";
echo "<h4 style='text-align:center; margin-top:0px'>Berdasarkan Status Pembayaran Pasien Bulan" . date('F Y') . "</h4>";
echo "<br>";

// Header tabel
echo "<table>";
echo "<tr>
        <th rowspan=2>Tanggal</th>
        <th rowspan=2>Jenis Darah</th>
        <th colspan=4>Golongan Darah</th>
        <th rowspan=2>Total Distribusi</th>
        <th rowspan=2>BPJS</th>
        <th rowspan=2>JamKesDa/Prov</th>
        <th rowspan=2>Dana Pendamping</th>
        <th rowspan=2>Umum</th>
        <th rowspan=2>Pihak Ketiga</th>
        <th rowspan=2>Total</th>
    </tr>";
echo "<tr>
        <th>A</th>
        <th>B</th>
        <th>AB</th>
        <th>O</th>
    </tr>";

// Ambil data dari database
$query = "SELECT tanggal, golda_a_wb, golda_b_wb, golda_ab_wb, golda_o_wb, golda_a_prc, golda_b_prc, golda_ab_prc, golda_o_prc,
                    total_distribusi, bpjs, jamkesda, dana_pendamping, umum, pihak_ketiga, 
                 (bpjs + jamkesda + dana_pendamping + umum + pihak_ketiga) AS total
          FROM tbl_droping";
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($start_date && $end_date) {
    $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$tampil = mysqli_query($koneksi, $query);
$no = 0;

// Menampilkan data
while ($data = mysqli_fetch_array($tampil)) {
    $no++;
    echo "<tr style='text-align:center;'>";
    echo "<td rowspan=2>" . $data['tanggal'] . "</td>";
    echo "<td>WB</td>";
    echo "<td>" . $data['golda_a_wb'] . "</td>";
    echo "<td>" . $data['golda_b_wb'] . "</td>";
    echo "<td>" . $data['golda_ab_wb'] . "</td>";
    echo "<td>" . $data['golda_o_wb'] . "</td>";
    echo "<td rowspan=2>" . $data['total_distribusi'] . "</td>";
    echo "<td rowspan=2>" . $data['bpjs'] . "</td>";
    echo "<td rowspan=2>" . $data['jamkesda'] . "</td>";
    echo "<td rowspan=2>" . $data['dana_pendamping'] . "</td>";
    echo "<td rowspan=2>" . $data['umum'] . "</td>";
    echo "<td rowspan=2>" . $data['pihak_ketiga'] . "</td>";
    echo "<td rowspan=2>" . $data['total'] . "</td>";
    echo "</tr>";
    
    echo "<tr style='text-align:center;'>";
    echo "<td>PRC</td>";
    echo "<td>" . $data['golda_a_prc'] . "</td>";
    echo "<td>" . $data['golda_b_prc'] . "</td>";
    echo "<td>" . $data['golda_ab_prc'] . "</td>";
    echo "<td>" . $data['golda_o_prc'] . "</td>";
    echo "</tr>";
}

// Query untuk menghitung total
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

$result_total = mysqli_query($koneksi, $query_total);
$totals = mysqli_fetch_assoc($result_total);

// Menambahkan baris total di footer tabel
echo "<tr>";
echo "<td colspan=6><b>Total</b></td>";
echo "<td><b>" . ($totals['ttotal_distribusi'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_bpjs'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_jamkesda'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_danapendamping'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_umum'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['total_pihakketiga'] ?? 0) . "</b></td>";
echo "<td><b>" . ($totals['grand_total'] ?? 0) . "</b></td>";
echo "</tr>";

echo "</table><br>";

echo "<table style='width:100%; border-collapse:collapse; text-align:center; items-align:center; margin-top:50px;'>";
echo "<tr margin:1000px;>";
echo "<td style='text-align:; width:20%; border:none; padding-right:1000px;'>";
echo "Kepala Instalasi UTDRS<br>";
echo "Ulin Banjarmasin<br>";
echo "<br><br><br>";
echo "dr. Wivina Riza Devi, Sp. PK (K)<br>";
echo "NIP. 19721022 200212 2 005<br>";
echo "</td>";
echo "<td style='border:none; width:1000px'></td>";
echo "<td style='text-align:; width:20%; border:none;'>";
echo "Kepala Ruangan Instalasi UTDRS<br>";
echo "<br><br><br>";
echo "Sri Normayani, A.Md AK, SKM<br>";
echo "NIP. 19730723 199311 2 001<br>";
echo "</td>";
echo "</tr>";
echo "</table>";


echo "</body></html>";
?>
