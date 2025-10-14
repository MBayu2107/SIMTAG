<?php
    include "../koneksi.php";
    if (isset($_POST['bcreate'])) {
        // Ambil data dari form input
        $tanggal = mysqli_real_escape_string($koneksi, $_POST['ttgl']);
        
        // Proses file upload
        $files = ['tcrossmatch', 'tcoombtes', 'tapheresis', 'tgolda', 'tphlebotomy'];
        $uploadedFiles = [];
        $allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt']; // Format dokumen yang diizinkan

        foreach ($files as $fileKey) {
            $fileName = $_FILES[$fileKey]['name'];
            $fileTmpName = $_FILES[$fileKey]['tmp_name'];
            $fileSize = $_FILES[$fileKey]['size'];
            $fileFolder = '../upload/' . $fileName;

            if (!empty($fileName)) {
                // Validasi tipe file
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                if (!in_array($fileExtension, $allowedTypes)) {
                    echo "<script>
                            alert('$fileKey file type not allowed! Only PDF, DOC, XLS, or TXT files are accepted.');
                            document.location= '../forward-worksheet.php';
                        </script>";
                    exit;
                }

                // Validasi ukuran file
                if ($fileSize > 5000000) { // Maksimal 5 MB
                    echo "<script>
                            alert('$fileKey file size is too large!');
                            document.location= '../forward-worksheet.php';
                        </script>";
                    exit;
                }

                // Pindahkan file ke folder upload
                if (move_uploaded_file($fileTmpName, $fileFolder)) {
                    $uploadedFiles[$fileKey] = $fileName; // Simpan nama file jika berhasil diunggah
                } else {
                    echo "<script>
                            alert('Failed to upload $fileKey file!');
                            document.location= '../forward-worksheet.php';
                        </script>";
                    exit;
                }
            } else {
                $uploadedFiles[$fileKey] = ''; // Jika file kosong, simpan string kosong
            }
        }

        // Masukkan data ke database
        $create = mysqli_query($koneksi, 
            "INSERT INTO tbl_forward_worksheet (tanggal, crossmatch, coomb_tes, apheresis, cek_golda, phlebotomy) 
            VALUES (
                '$tanggal', 
                '{$uploadedFiles['tcrossmatch']}', 
                '{$uploadedFiles['tcoombtes']}', 
                '{$uploadedFiles['tapheresis']}', 
                '{$uploadedFiles['tgolda']}', 
                '{$uploadedFiles['tphlebotomy']}'
            )"
        );

        if ($create) {
            echo "<script>
                    alert('ADD DATA SUCCESSFULLY');
                    document.location= '../forward-worksheet.php';
                </script>";
        } else {
            echo "<script>
                    alert('ADD DATA FAILED');
                    document.location= '../forward-worksheet.php';
                </script>";
        }
    }
?>


<?php
    include "../koneksi.php";
    if (isset($_POST['bedit'])) {
        // Ambil data dari form input
        $id = $_POST['id_forward_worksheet'];
        $tanggal = mysqli_real_escape_string($koneksi, $_POST['ttgl']);
        
        // Proses file upload
        $files = ['tcrossmatch', 'tcoombtes', 'tapheresis', 'tgolda', 'tphlebotomy'];
        $uploadedFiles = [];

        foreach ($files as $fileKey) {
            $fileName = $_FILES[$fileKey]['name'];
            $fileTmpName = $_FILES[$fileKey]['tmp_name'];
            $fileSize = $_FILES[$fileKey]['size'];
            $fileFolder = '../upload/' . $fileName;

            if (!empty($fileName)) {
                // Validasi tipe file
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                if (!in_array($fileExtension, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'])) {
                    echo "<script>
                            alert('Invalid File Type');
                            history.go(-1);
                            document.location= '../forward-worksheet.php';
                        </script>";
                    exit;
                }

                // Validasi ukuran file
                if ($fileSize > 5000000) { // Maksimal 5 MB
                    echo "<script>
                            alert('File Size too Large');
                            history.go(-1);
                            document.location= '../forward-worksheet.php';
                        </script>";
                    exit;
                }

                // Pindahkan file ke folder upload
                if (move_uploaded_file($fileTmpName, $fileFolder)) {
                    $uploadedFiles[$fileKey] = $fileName; // Simpan nama file jika berhasil diunggah
                } else {
                    $uploadedFiles[$fileKey] = '';
                }
            } else {
                $uploadedFiles[$fileKey] = ''; // Jika file kosong, simpan string kosong
            }
        }

        // Masukkan data ke database
        $updatequery =
            "UPDATE tbl_forward_worksheet 
            SET
                tanggal = '$tanggal', 
                crossmatch = '{$uploadedFiles['tcrossmatch']}', 
                coomb_tes = '{$uploadedFiles['tcoombtes']}', 
                apheresis = '{$uploadedFiles['tapheresis']}', 
                cek_golda ='{$uploadedFiles['tgolda']}', 
                phlebotomy = '{$uploadedFiles['tphlebotomy']}'
            WHERE id_forward_worksheet = '$id'";
        
        $update = mysqli_query($koneksi, $updatequery);

        if ($update) {
            echo "<script>
                    alert('EDIT DATA SUCCESSFULLY');
                    document.location= '../forward-worksheet.php';
                </script>";
        } else {
            echo "<script>
                    alert('EDIT DATA FAILED');
                    document.location= '../forward-worksheet.php';
                </script>";
        }
    }
?>

<?php
    include "../koneksi.php";

    if(isset($_POST['bdelete'])) {
        $delete = mysqli_query($koneksi, "DELETE FROM tbl_forward_worksheet WHERE id_forward_worksheet = '$_POST[id_forward_worksheet]'");

        if($delete){
            mysqli_query($koneksi, "ALTER TABLE tbl_forward_worksheet AUTO_INCREMENT = 1");
            echo "<script>
                    alert('DELETE DATA SUCCUESSFULLY');
                    document.location= '../forward-worksheet.php';
                  </script>";
        } else {
            echo "<script>
                    alert('DELETE DATA FAILED');
                    document.location= '../forward-worksheet.php';
                  </script>";
        }
    }
?>
