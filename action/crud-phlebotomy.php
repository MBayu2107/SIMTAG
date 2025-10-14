<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_phlebotomy (tanggal, nama_pasien, no_rmk, ruangan, umur, diagnosa, dokter, no_kantong, golda_a, golda_b, golda_ab, golda_o, rhesus, wb, nama_pemeriksa, volume, status) VALUES ('$_POST[ttgl]', '$_POST[tpasien]', '$_POST[trmk]', '$_POST[truangan]', '$_POST[tumur]', '$_POST[tdiagnosa]', '$_POST[tdokter]', '$_POST[tnokantong]', '$_POST[tgoldaa]', '$_POST[tgoldab]', '$_POST[tgoldaab]', '$_POST[tgoldao]', '$_POST[trh]', '$_POST[twb]', '$_POST[tpemeriksa]', '$_POST[tvolume]', '$_POST[tstatus]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../phlebotomy.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../phlebotomy.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_phlebotomy SET tanggal = '$_POST[ttgl]', nama_pasien = '$_POST[tpasien]', no_rmk = '$_POST[trmk]', ruangan = '$_POST[truangan]', umur = '$_POST[tumur]', diagnosa = '$_POST[tdiagnosa]', dokter = '$_POST[tdokter]', no_kantong = '$_POST[tnokantong]', golda_a = '$_POST[tgoldaa]', golda_b = '$_POST[tgoldab]', golda_ab = '$_POST[tgoldaab]', golda_o = '$_POST[tgoldao]', rhesus = '$_POST[trh]', wb = '$_POST[twb]', nama_pemeriksa = '$_POST[tpemeriksa]', volume = '$_POST[tvolume]', status = '$_POST[tstatus]' WHERE id_phlebotomy = '$_POST[id_phlebotomy]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../phlebotomy.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../phlebotomy.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_phlebotomy WHERE id_phlebotomy = '$_POST[id_phlebotomy]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_phlebotomy AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../phlebotomy.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../phlebotomy.php';
                  </script>";
        }
    }
?>
