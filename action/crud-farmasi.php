<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_farmasi (tanggal, no_farmasi, nama_barang, satuan, stok_awal, stok_masuk, stok_keluar, stok_akhir, permintaan) VALUES ('$_POST[ttgl]', '$_POST[tnomor]', '$_POST[tnama]', '$_POST[tsatuan]', '$_POST[tawal]', '$_POST[tmasuk]', '$_POST[tkeluar]', '$_POST[takhir]', '$_POST[tpermintaan]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../farmasi.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../farmasi.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_farmasi SET tanggal = '$_POST[ttgl]', no_farmasi = '$_POST[tnomor]', nama_barang = '$_POST[tnama]', satuan = '$_POST[tsatuan]', stok_awal = '$_POST[tawal]', stok_masuk = '$_POST[tmasuk]', stok_keluar = '$_POST[tkeluar]', stok_akhir = '$_POST[takhir]', permintaan = '$_POST[tpermintaan]' WHERE id_farmasi = '$_POST[id_farmasi]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../farmasi.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../farmasi.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_farmasi WHERE id_farmasi = '$_POST[id_farmasi]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_farmasi AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../farmasi.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../farmasi.php';
                  </script>";
        }
    }
?>
