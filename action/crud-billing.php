<?php
include "../koneksi.php";
// Memeriksa apakah form disubmit
if (isset($_POST['bcreate'])) {
    // Ambil data dari form
    $id_forward_worksheet = $_POST['id_forward_billing']; // ID dari tabel tbl_forward_worksheet
    $tanggal = $_POST['ttgl']; // Tanggal dari form

    // Query untuk memasukkan data ke tbl_report
    $query = "
        INSERT INTO tbl_report2 (id_forward_billing, tanggal)
        VALUES ('$id_forward_worksheet', '$tanggal')
    ";

    // Menjalankan query
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data berhasil ditemukan');
                document.location= '../billing-report.php'; // Redireksi ke halaman yang diinginkan
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditemukan');
                document.location= '../billing-report.php'; // Redireksi ke halaman yang diinginkan
              </script>";
    }
}
?>