<?php
include "../koneksi.php";

// Set header untuk file Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Lembar_Kerja_Apheresis_UTDRS.xls"');
header('Cache-Control: max-age=0');

// Membuka file Excel dalam format HTML
echo "<html xmlns:x='urn:schemas-microsoft-com:office:excel'>";
echo "<head><style>";
echo "table { border-collapse: collapse; width: 100%; }";
echo "td, th { border: 1px solid black; padding: 2px; text-align: center; }";
echo "</style></head><body>";

// Judul
echo "<h4 style='text-align:center; margin-bottom:5px'>Lembar Kerja Pemeriksaan Apheresis</h4>";
echo "<h4 style='text-align:center; margin-top:0px'>Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan " . date('F Y') . "</h4>";
echo "<br>";

// Header tabel
echo "<table>";
echo "<tr>
        <th rowspan=2>No</th>
        <th rowspan=2>Hari, Tanggal</th>
        <th rowspan=2>Nama Pasien</th>
        <th rowspan=2>NO. RMK</th>
        <th rowspan=2>Ruangan</th>
        <th rowspan=2>Umur</th>
        <th rowspan=2>Diagnosa</th>
        <th rowspan=2>Dokter Yang Meminta</th>
        <th rowspan=2>Jenis Terapi</th>
        <th rowspan=2>Status</th>
    </tr>";

echo "<tr>
    </tr>";

// Ambil data dari database
$query = "SELECT * FROM tbl_apheresis";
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
    echo "<td>" . $no . "</td>";
    echo "<td>" . $data['tanggal'] . "</td>";
    echo "<td>" . $data['nama_pasien'] . "</td>";
    echo "<td>" . $data['no_rmk'] . "</td>";
    echo "<td>" . $data['ruangan'] . "</td>";
    echo "<td>" . $data['umur'] . "</td>";
    echo "<td>" . $data['diagnosa'] . "</td>";
    echo "<td>" . $data['dokter'] . "</td>";
    echo "<td>" . $data['terapi'] . "</td>";
    echo "<td>" . $data['status'] . "</td>";
    echo "</tr>";
}

echo "</table><br>";

// Menambahkan ruang untuk tanda tangan
echo "<div class='right-align' style='text-align:right'>";
echo "Kepala Ruangan Instalasi UTDRS<br>";
echo "<img src>";
echo "Sri Normayani, A.Md AK, SKM<br>";
echo "NIP. 19730723 199311 2 001<br>";
echo "</div>";

echo "</body></html>";
?>
