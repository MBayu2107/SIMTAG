<?php
include "../koneksi.php";

if (isset($_POST['bcreate'])) {
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['ttgl']);
    $nama_pasien = mysqli_real_escape_string($koneksi, $_POST['tpasien']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['tkelamin']);
    $ruangan = mysqli_real_escape_string($koneksi, $_POST['truangan']);
    $golda_a = mysqli_real_escape_string($koneksi, $_POST['tgoldaa']);
    $golda_b = mysqli_real_escape_string($koneksi, $_POST['tgoldab']);
    $golda_ab = mysqli_real_escape_string($koneksi, $_POST['tgoldaab']);
    $golda_o = mysqli_real_escape_string($koneksi, $_POST['tgoldao']);
    $diagnosa = mysqli_real_escape_string($koneksi, $_POST['tdiagnosa']);
    $dokter = mysqli_real_escape_string($koneksi, $_POST['tdokter']);
    $hasil = mysqli_real_escape_string($koneksi, $_POST['thasil']);
    $nama_pemeriksa = mysqli_real_escape_string($koneksi, $_POST['tpemeriksa']);
    $jumlah_kantong = mysqli_real_escape_string($koneksi, $_POST['tjmlhkantong']);

    $create = mysqli_query($koneksi, "INSERT INTO tbl_crossmatch 
        (tanggal, nama_pasien, jenis_kelamin, ruangan, golda_a, golda_b, golda_ab, golda_o, diagnosa, dokter, hasil, nama_pemeriksa, jumlah_kantong) 
        VALUES 
        ('$tanggal', '$nama_pasien', '$jenis_kelamin', '$ruangan', '$golda_a', '$golda_b', '$golda_ab', '$golda_o', '$diagnosa', '$dokter', '$hasil', '$nama_pemeriksa', '$jumlah_kantong')");

    if ($create) {
        $id_crossmatch = mysqli_insert_id($koneksi);

            if (isset($_POST['no_kantong_create']) && is_array($_POST['no_kantong_create'])) {
                foreach ($_POST['no_kantong_create'] as $index => $no_kantong) {
                    $rhesus = isset($_POST['rhesus_create'][$index]) ? (is_array($_POST['rhesus_create'][$index]) ? implode(',', $_POST['rhesus_create'][$index]) : $_POST['rhesus_create'][$index]) : '';
                    $wb = isset($_POST['wb_create'][$index]) ? (is_array($_POST['wb_create'][$index]) ? implode(',', $_POST['wb_create'][$index]) : $_POST['wb_create'][$index]) : '';
                    $prc = isset($_POST['prc_create'][$index]) ? (is_array($_POST['prc_create'][$index]) ? implode(',', $_POST['prc_create'][$index]) : $_POST['prc_create'][$index]) : '';

                    if (!empty($no_kantong)) {
                        $insert_kantong = mysqli_query($koneksi, "INSERT INTO tbl_kantong (id_crossmatch, no_kantong, rhesus, wb, prc) 
                            VALUES ('$id_crossmatch', '$no_kantong', '$rhesus', '$wb', '$prc')");

                        if (!$insert_kantong) {
                            echo "Gagal insert ke tbl_kantong. Error: " . mysqli_error($koneksi);
                        }
                    }
                }
            }


        echo "<script>
                alert('ADD DATA SUCCESSFULLY');
                document.location= '../crossmatch.php';  // Halaman setelah data berhasil disimpan
              </script>";
    } else {
        echo "<script>
                alert('ADD DATA FAILED');
                document.location= '../crossmatch.php';  // Halaman jika gagal
              </script>";
    }
}
?>


<?php
include "../koneksi.php";

if (isset($_POST['bedit'])) {
     $edit_crossmatch = mysqli_query($koneksi, "UPDATE tbl_crossmatch 
        SET tanggal = '$_POST[ttgl]', 
            nama_pasien = '$_POST[tpasien]', 
            jenis_kelamin = '$_POST[tkelamin]', 
            ruangan = '$_POST[truangan]', 
            golda_a = '$_POST[tgoldaa]', 
            golda_b = '$_POST[tgoldab]', 
            golda_ab = '$_POST[tgoldaab]', 
            golda_o = '$_POST[tgoldao]', 
            diagnosa = '$_POST[tdiagnosa]', 
            dokter = '$_POST[tdokter]', 
            hasil = '$_POST[thasil]', 
            nama_pemeriksa = '$_POST[tpemeriksa]', 
            jumlah_kantong = '$_POST[tjmlhkantong]' 
        WHERE id_crossmatch = '$_POST[id_crossmatch]'");

        if ($edit_crossmatch) {
            echo "<script>
                    alert('EDIT DATA UMUM BERHASIL');
                    document.location= '../crossmatch.php';
                </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA UMUM GAGAL');
                    document.location= '../crossmatch.php';
                </script>";
        }
    }
?>

<?php
include "../koneksi.php";

if (isset($_POST['beditkantong'])) {
    $id_crossmatch = $_POST['id_crossmatch'];

    foreach ($_POST['no_kantong'] as $index => $no_kantong_edit) {
        $rhesus_edit = implode(',', $_POST['rhesus'][$no_kantong_edit] ?? []);
        $wb_edit = implode(',', $_POST['wb'][$no_kantong_edit] ?? []);
        $prc_edit = implode(',', $_POST['prc'][$no_kantong_edit] ?? []);
        
        $old_no_kantong = isset($_POST['old_no_kantong'][$index]) ? $_POST['old_no_kantong'][$index] : $no_kantong_edit;

        if ($old_no_kantong !== $no_kantong_edit) {
            $update_kantong = mysqli_query($koneksi, "UPDATE tbl_kantong 
                SET no_kantong = '$no_kantong_edit', rhesus = '$rhesus_edit', wb = '$wb_edit', prc = '$prc_edit' 
                WHERE id_crossmatch = '$id_crossmatch' AND no_kantong = '$old_no_kantong'");
        } else {
            $update_kantong = mysqli_query($koneksi, "UPDATE tbl_kantong 
                SET rhesus = '$rhesus_edit', wb = '$wb_edit', prc = '$prc_edit' 
                WHERE id_crossmatch = '$id_crossmatch' AND no_kantong = '$no_kantong_edit'");
        }

        if (!$update_kantong) {
            die("Error Update Kantong: " . mysqli_error($koneksi));
        }
    }

    echo "<script>
            alert('EDIT DATA KANTONG BERHASIL');
            document.location= '../crossmatch.php';
        </script>";
} else {
    echo "<script>
            alert('EDIT DATA KANTONG GAGAL');
            document.location= '../crossmatch.php';
        </script>";
}
?>


<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $id_crossmatch = $_POST['id_crossmatch'];
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_kantong WHERE id_crossmatch = '$id_crossmatch'");

        if ($delete) {
            $delete_crossmatch = mysqli_query($koneksi, "DELETE FROM tbl_crossmatch WHERE id_crossmatch = '$id_crossmatch'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_kantong AUTO_INCREMENT = 1");
            mysqli_query($koneksi, "ALTER TABLE tbl_crossmatch AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../crossmatch.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../crossmatch.php';
                  </script>";
        }
        }
    }
?>
