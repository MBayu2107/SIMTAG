<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_apheresis (tanggal, nama_pasien, no_rmk, ruangan, umur, diagnosa, dokter, terapi, status) VALUES ('$_POST[ttgl]', '$_POST[tpasien]', '$_POST[trmk]', '$_POST[truangan]', '$_POST[tumur]', '$_POST[tdiagnosa]', '$_POST[tdokter]', '$_POST[tterapi]', '$_POST[tstatus]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../apheresis.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../apheresis.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_apheresis SET tanggal = '$_POST[ttgl]', nama_pasien = '$_POST[tpasien]', no_rmk = '$_POST[trmk]', ruangan = '$_POST[truangan]', umur = '$_POST[tumur]', diagnosa = '$_POST[tdiagnosa]', dokter = '$_POST[tdokter]', terapi = '$_POST[tterapi]', status = '$_POST[tstatus]' WHERE id_apheresis = '$_POST[id_apheresis]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../apheresis.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../apheresis.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_apheresis WHERE id_apheresis = '$_POST[id_apheresis]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_apheresis AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../apheresis.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../apheresis.php';
                  </script>";
        }
    }
?>
