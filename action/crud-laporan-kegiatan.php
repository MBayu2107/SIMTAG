<?php
    include "../koneksi.php";


    if(isset($_POST['bcreate'])) {
        $create = mysqli_query($koneksi, "INSERT INTO tbl_kegiatan (tanggal, jumlah_pasien, lelaki, perempuan, wb, prc, golda_a, golda_b, golda_ab, golda_o, jumlah_crossmatch, phlebotomy, apheresis, coombtes, cek_golda) VALUES ('$_POST[ttgl]', '$_POST[tpasien]', '$_POST[tlaki]', '$_POST[twanita]', '$_POST[twb]', '$_POST[tprc]', '$_POST[ta]', '$_POST[tb]', '$_POST[tab]', '$_POST[to]', '$_POST[tcross]', '$_POST[tphlebotomy]', '$_POST[tapheresis]', '$_POST[ttes]', '$_POST[tgol]')");

        if($create){
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../laporan-kegiatan.php';
                  </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../laporan-kegiatan.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bedit'])) {
        $edit = mysqli_query($koneksi, "UPDATE tbl_kegiatan SET tanggal = '$_POST[ttgl]', jumlah_pasien = '$_POST[tpasien]',lelaki = '$_POST[tlaki]', perempuan = '$_POST[twanita]', wb = '$_POST[twb]', prc = '$_POST[tprc]', golda_a = '$_POST[ta]', golda_b = '$_POST[tb]', golda_ab = '$_POST[tab]', golda_o = '$_POST[to]', jumlah_crossmatch = '$_POST[tcross]', phlebotomy = '$_POST[tphlebotomy]', apheresis = '$_POST[tapheresis]', coombtes = '$_POST[ttes]', cek_golda = '$_POST[tgol]' WHERE id_kegiatan = '$_POST[id_kegiatan]'");

        if($edit){
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../laporan-kegiatan.php';
                  </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../laporan-kegiatan.php';
                  </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_kegiatan WHERE id_kegiatan = '$_POST[id_kegiatan]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_kegiatan AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../laporan-kegiatan.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../laporan-kegiatan.php';
                  </script>";
        }
    }
?>
