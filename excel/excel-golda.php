<?php
include "../koneksi.php";

// Set header untuk file Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Lembar_Kerja_Golongan_Darah_UTDRS.xls"');
header('Cache-Control: max-age=0');

// Membuka file Excel dalam format HTML
echo "<html xmlns:x='urn:schemas-microsoft-com:office:excel'>";
echo "<head><style>";
echo "table { border-collapse: collapse; width: 100%; }";
echo "td, th { border: 1px solid black; padding: 2px; text-align: center; }";
echo "</style></head><body>";

// Judul
echo "<h4 style='text-align:center; margin-bottom:5px'>Lembar Kerja Pemeriksaan Golongan Darah</h4>";
echo "<h4 style='text-align:center; margin-top:0px'>Unit Transfusi Darah RSUD Ulin Banjarmasin Bulan " . date('F Y') . "</h4>";
echo "<br>";

// Header tabel
echo "<table>";
echo "<tr>
        <th rowspan=2>No</th>
        <th rowspan=2>Tanggal Permintaan</th>
        <th rowspan=2>Nama Pasien</th>
        <th rowspan=2>NO. RMK</th>
        <th rowspan=2>Ruangan</th>
        <th rowspan=2>Umur</th>
        <th rowspan=2>Diagnosa</th>
        <th rowspan=2>Dokter Yang Meminta</th>
        <th rowspan=2>Nomor Pemeriksaan (NO. Lab)</th>
        <th rowspan=2>Hasil</th>
        <th rowspan=2>Status</th>
    </tr>";

echo "<tr>
    </tr>";

// Ambil data dari database
$query = "SELECT * FROM tbl_golda";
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
    echo "<td>" . $data['no_pemeriksaan'] . "</td>";
    echo "<td>" . $data['hasil'] . "</td>";
    echo "<td>" . $data['status'] . "</td>";
    echo "</tr>";
}

// Query untuk menghitung total
$query_total = "SELECT 
    COUNT(nama_pasien) AS total
    FROM tbl_golda";

if ($start_date && $end_date) {
    $query_total .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
}

$result_total = mysqli_query($koneksi, $query_total);
$totals = mysqli_fetch_assoc($result_total);

// Menambahkan baris total di footer tabel
echo "<tr>";
echo "<td colspan=11><b> Total Pasien:" . ($totals['total'] ?? 0) . "</b></td>";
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
