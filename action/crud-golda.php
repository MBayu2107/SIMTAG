<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_golda (tanggal, nama_pasien, no_rmk, ruangan, umur, diagnosa, dokter, no_pemeriksaan, hasil, status) VALUES ('$_POST[ttgl]', '$_POST[tpasien]', '$_POST[trmk]', '$_POST[truangan]', '$_POST[tumur]', '$_POST[tdiagnosa]', '$_POST[tdokter]', '$_POST[tnopemeriksaan]', '$_POST[thasil]', '$_POST[tstatus]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../golongan-darah.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../golongan-darah.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_golda SET tanggal = '$_POST[ttgl]', nama_pasien = '$_POST[tpasien]', no_rmk = '$_POST[trmk]', ruangan = '$_POST[truangan]', umur = '$_POST[tumur]', diagnosa = '$_POST[tdiagnosa]', dokter = '$_POST[tdokter]', no_pemeriksaan = '$_POST[tnopemeriksaan]', hasil = '$_POST[thasil]', status = '$_POST[tstatus]' WHERE id_golda = '$_POST[id_golda]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../golongan-darah.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../golongan-darah.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_golda WHERE id_golda = '$_POST[id_golda]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_golda AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../golongan-darah.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../golongan-darah.php';
                  </script>";
        }
    }
?>
