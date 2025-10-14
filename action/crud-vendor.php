<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_vendor (tanggal, no_vendor, principal, nama_barang, merk, satuan, stok_awal, stok_masuk, stok_keluar, stok_akhir, permintaan) VALUES ('$_POST[ttgl]', '$_POST[tnomor]', '$_POST[tprincipal]', '$_POST[tnama]', '$_POST[tmerk]', '$_POST[tsatuan]', '$_POST[tawal]', '$_POST[tmasuk]', '$_POST[tkeluar]', '$_POST[takhir]', '$_POST[tpermintaan]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../vendor.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../vendor.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_vendor SET tanggal = '$_POST[ttgl]', no_vendor = '$_POST[tnomor]', principal = '$_POST[tprincipal]', nama_barang = '$_POST[tnama]', merk = '$_POST[tmerk]', satuan = '$_POST[tsatuan]', stok_awal = '$_POST[tawal]', stok_masuk = '$_POST[tmasuk]', stok_keluar = '$_POST[tkeluar]', stok_akhir = '$_POST[takhir]', permintaan = '$_POST[tpermintaan]' WHERE id_vendor = '$_POST[id_vendor]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../vendor.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../vendor.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_vendor WHERE id_vendor = '$_POST[id_vendor]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_vendor AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../vendor.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../vendor.php';
                  </script>";
        }
    }
?>
