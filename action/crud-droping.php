<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_droping (tanggal, golda_a_wb, golda_b_wb, golda_ab_wb, golda_o_wb, total_distribusi, bpjs, jamkesda, dana_pendamping, umum, pihak_ketiga, golda_a_prc, golda_b_prc, golda_ab_prc, golda_o_prc) VALUES ('$_POST[ttgl]', '$_POST[tgoldaawb]', '$_POST[tgoldabwb]', '$_POST[tgoldaabwb]', '$_POST[tgoldaowb]', '$_POST[tdistribusi]', '$_POST[tbpjs]', '$_POST[tjamkesda]', '$_POST[tdanapendamping]', '$_POST[tumum]', '$_POST[tketiga]', '$_POST[tgoldaaprc]', '$_POST[tgoldabprc]', '$_POST[tgoldaabprc]', '$_POST[tgoldaoprc]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../droping.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../droping.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_droping SET tanggal = '$_POST[ttgl]', golda_a_wb = '$_POST[tgoldaawb]', golda_b_wb = '$_POST[tgoldabwb]', golda_ab_wb = '$_POST[tgoldaabwb]', golda_o_wb = '$_POST[tgoldaowb]', golda_a_prc = '$_POST[tgoldaaprc]', golda_b_prc = '$_POST[tgoldabprc]', golda_ab_prc = '$_POST[tgoldaabprc]', golda_o_prc = '$_POST[tgoldaoprc]', total_distribusi = '$_POST[tdistribusi]', bpjs = '$_POST[tbpjs]', jamkesda = '$_POST[tjamkesda]', dana_pendamping = '$_POST[tdanapendamping]', umum = '$_POST[tumum]', pihak_ketiga = '$_POST[tketiga]' WHERE id_droping = '$_POST[id_droping]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../droping.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../droping.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_droping WHERE id_droping = '$_POST[id_droping]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_droping AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../droping.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../droping.php';
                  </script>";
        }
    }
?>
