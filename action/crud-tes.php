<?php
include('../koneksi.php'); // Pastikan path ke file koneksi benar

// Pastikan form data sudah diterima
if (isset($_POST['bcreate'])) {
    $tanggal = $_POST['ttgl'];
    $id_crossmatch = $_POST['id_crossmatch'];
    $id_phlebotomy = $_POST['id_phlebotomy'];
    $id_apheresis = $_POST['id_apheresis'];
    $id_coombtes = $_POST['id_coombtes'];
    $id_golda = $_POST['id_golda'];

    $query = "INSERT INTO tbl_laporan_kegiatan (tanggal, id_crossmatch, id_phlebotomy, id_apheresis, id_coombtes, id_golda)
              VALUES ('$tanggal', '$id_crossmatch', '$id_phlebotomy', '$id_apheresis', '$id_coombtes', '$id_golda')";
    mysqli_query($koneksi, $query);

    // Eksekusi query
    if($create){
        echo "<script>
                alert('ADD DATA SUCCESSFULLY');
                document.location= '../laporan-kegiatan.php';
              </script>";
    } else {
        echo "<script>
                alert('ADD DATA FAILED: " . mysqli_error($koneksi) . "');
                document.location= '../laporan-kegiatan.php';
              </script>";
    }
}
?>
