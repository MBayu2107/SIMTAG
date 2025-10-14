<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_evidence (tanggal, no_evidence, item_barang, harga_satuan, jumlah_permintaan, jumlah_kirim, tujuan, asal) VALUES ('$_POST[ttgl]', '$_POST[tpengiriman]', '$_POST[titem]', '$_POST[tsatuan]', '$_POST[tpermintaan]', '$_POST[tkirim]', '$_POST[ttujuan]', '$_POST[tasal]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../evidence.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../evidence.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_evidence SET tanggal = '$_POST[ttgl]', no_evidence = '$_POST[tpengiriman]', item_barang = '$_POST[titem]', harga_satuan = '$_POST[tsatuan]', jumlah_permintaan = '$_POST[tpermintaan]', jumlah_kirim = '$_POST[tkirim]', tujuan = '$_POST[ttujuan]', asal = '$_POST[tasal]' WHERE id_evidence = '$_POST[id_evidence]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../evidence.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../evidence.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_evidence WHERE id_evidence = '$_POST[id_evidence]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_evidence AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../evidence.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../evidence.php';
                  </script>";
        }
    }
?>
