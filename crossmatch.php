<?php
    include 'koneksi.php';
    session_start();
    $user_id = $_SESSION['user_id'];

    if (!isset($user_id)) {
        header('location:index.php');
    };
    if (isset($_GET['logout'])) {
        unset($user_id);
        session_destroy();
        header('location:index.php');
    }

    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

    $query = "SELECT * FROM tbl_crossmatch";
        if ($start_date && $end_date) {
            $query .= " WHERE tanggal BETWEEN '$start_date' AND '$end_date'";
        }
        $tampil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sistem Informasi-UTD RSUD Ulin</title>
    <meta name="description" content="Marketplace for Bootstrap Admin Dashboards" />
    <meta name="author" content="Bootstrap Gallery" />
    <link rel="shortcut icon" href="assets/images/utdrs.jpg" />
    <link rel="stylesheet" href="assets/css/bootstrap-icons.css" />
    <link rel="stylesheet" href="assets/css/main.min.css" />
    <link rel="stylesheet" href="assets/css/OverlayScrollbars.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  </head>

  <body>
    <div class="page-wrapper">
      <div class="main-container">
        <nav id="sidebar" class="sidebar-wrapper">
          <div class="app-brand p-4">
            <a href="index.html">
              <span style="color: white; font-size: x-large; font-weight: 900;">UTD RSUD Ulin</span>
            </a>
          </div>
          <ul class="profile-actions d-lg-flex d-none">
            <li class="dropdown">
              <a href="crossmatch.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="top"
                data-bs-custom-class="custom-tooltip-danger" data-bs-title="Logout" style="color: red;">
                <i class="bi bi-power fs-4"></i>
              </a>
              <!-- <a href="settings.html" data-bs-toggle="tooltip" data-bs-placement="top"
                data-bs-custom-class="custom-tooltip-warning" data-bs-title="Settings">
                <i class="bi bi-gear-fill fs-4"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end shadow">
                  <a class="logout dropdown-item d-flex align-items-center" href="laporan_kegiatan.php?logout=<?php echo $user_id; ?>" style="padding-left: 100px; color: red;">
                    <i class="bi bi-power fs-4 me-2"></i>
                    Logout
                  </a>
              </div> -->
            </li>
            <!-- <li>
              <a href="profile.html" data-bs-toggle="tooltip" data-bs-placement="top"
                data-bs-custom-class="custom-tooltip-info" data-bs-title="Profile">
                <i class="bi bi-person-square fs-4"></i>
              </a>
            </li> -->
            <li>
              <a href="https://wa.me/+62895636284405" data-bs-toggle="tooltip" data-bs-placement="top"
                data-bs-custom-class="custom-tooltip-success" data-bs-title="WhatsApp">
                <i class="bi bi-whatsapp fs-4"></i>
              </a>
            </li>
            <li>
              <a href="https://www.instagram.com/utd_rsulin" data-bs-toggle="tooltip" data-bs-placement="bottom"
                data-bs-custom-class="custom-tooltip-danger" data-bs-title="Instagram">
                <i class="bi bi-instagram fs-4"></i>
              </a>
            </li>
            <li>
              <a href="https://maps.app.goo.gl/r9CxiPx1ZUKK5JF88" data-bs-toggle="tooltip" data-bs-placement="bottom"
                data-bs-custom-class="custom-tooltip-success" data-bs-title="Maps">
                <i class="bi bi-geo-alt-fill fs-4"></i>
              </a>
            </li>
            <li>
              <a href="https://youtube.com/@rsudulinbanjarmasin7530?si=o5EXrNbx9aqeNPIN" data-bs-toggle="tooltip" data-bs-placement="bottom"
                data-bs-custom-class="custom-tooltip-danger" data-bs-title="Youtube">
                <i class="bi bi-youtube fs-4"></i>
              </a>
            </li>
          </ul>
          <div class="sidebarMenuScroll">
            <ul class="sidebar-menu">
              <li>
                <a href="home.php">
                  <i class="bi bi-grid-fill"></i>
                  <span class="menu-text">Dashboard</span>
                </a>
              </li>
              <li class="treeview">
                <a href="#">
                  <i class="bi bi-receipt"></i>
                  <span class="menu-text">Worksheet</span>
                </a>
                <ul class="treeview-menu">
                  <li>
                    <a href="#">Crossmatch</a>
                  </li>
                  <li>
                    <a href="coombtes.php">Coomb's Tes</a>
                  </li>
                  <li>
                    <a href="apheresis.php">Apheresis</a>
                  </li>
                  <li>
                    <a href="golongan-darah.php">Golongan Darah</a>
                  </li>
                  <li>
                    <a href="phlebotomy.php">Phlebotomy</a>
                  </li>
                  <li>
                    <a href="forward-worksheet.php">Forward</a>
                  </li>
                </ul>
              </li>
              <li class="treeview">
                <a href="#">
                  <i class="bi bi-stickies-fill"></i>
                  <span class="menu-text">Billing Report</span>
                </a>
                <ul class="treeview-menu">
                  <li>
                    <a href="laporan-kegiatan.php">Activity Report</a>
                  </li>
                  <li>
                    <a href="droping.php">Data Droping</a>
                  </li>
                  <li>
                    <a href="forward-billing.php">Forward</a>
                  </li>
                </ul>
              </li>
              <li class="treeview">
                <a href="#">
                  <i class="bi bi-bag-fill"></i>
                  <span class="menu-text">BAKHP & Reagensia</span>
                </a>
                <ul class="treeview-menu">
                  <li>
                    <a href="farmasi.php">Pharmacy</a>
                  </li>
                  <li>
                    <a href="vendor.php">Vendor</a>
                  </li>
                  <li>
                    <a href="forward-bakhp.php">Forward</a>
                  </li>
                  <li>
                    <a href="accept-bakhp.php">Accept</a>
                  </li>
                </ul>
              </li>
            </ul>
          </div>

        </nav>
        <div class="app-container">
          <div class="app-header d-flex align-items-center p-3">
            <div class="d-flex">
              <button class="btn btn-outline-primary me-2 toggle-sidebar" id="toggle-sidebar">
                <i class="bi bi-menu-button-wide-fill fs-5"></i>
              </button>
              <button class="btn btn-outline-primary me-2 pin-sidebar" id="pin-sidebar">
                <i class="bi bi-menu-button-wide-fill fs-5"></i>
              </button>
            </div>
            <div class="app-brand-sm d-md-none d-sm-block">
              <a href="home.php">
                <img src="assets/images/utdrs.jpg" class="logo" alt="Bootstrap Gallery" style="border-radius: 50%;">
              </a>
            </div>
            <div class="header-actions">
              <div class="search-container d-lg-block d-none me-2" style="display: flex; align-items: center;">
                <form action="" method="GET" class="d-flex align-items-center">
                  <input id="search" name="search" type="text" class="form-control me-2" style="width: 200px;" placeholder="Search" />
                  <button type="submit" class="btn btn-primary" style="border: none; width: 40px; height: 35px; cursor: pointer;">
                    <i class="bi bi-search" style="color: white;"></i>
                  </button>
                </form>
              </div>
              <div class="dropdown ms-3">
                <a href="crossmatch.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip-danger" data-bs-title="Logout" class="d-flex p-2 border rounded-2" style="color: red;">
                  <i class="bi bi-power fs-4 lh-1"></i>
                </a>
                <!-- <a href="settings.html" data-bs-toggle="tooltip" data-bs-placement="left"
                  data-bs-custom-class="custom-tooltip-warning" data-bs-title="Settings"
                  class="d-flex p-2 border rounded-2">
                  <i class="bi bi-gear fs-4 lh-1"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow">
                  <a class="dropdown-item d-flex align-items-center" href="profile.html"><i
                      class="bi bi-person fs-4 me-2"></i>Profile</a>
                  <a class="dropdown-item d-flex align-items-center" style="color: red;" href="laporan_kegiatan.php?logout=<?php echo $user_id; ?>"><i
                      class="bi bi-power fs-4 me-2"></i>Logout</a>
                </div> -->
              </div>
            </div>
          </div>
          <div class="app-hero-header d-flex align-items-start">
            <ol class="breadcrumb d-none d-lg-flex align-items-center">
              <li class="breadcrumb-item">
                <i class="bi bi-house-door-fill"></i>
                <a href="home.php">Home</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">Worksheet</li>
            </ol>
          </div>
          <div class="app-body">
            <div class="row">
              <div class="col-xxl-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">Crossmatch</h5>
                  </div>
                  
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table bg-light table-hover table-striped-columns align-middle" >
                        <thead class="table-group-divider">
                        <button type="button" class="btn btn-outline-primary mb-3 float-end" data-bs-toggle="modal" data-bs-target="#FormCreate">
                            <i class="bi bi-plus-square-fill fs-5"></i>
                            Add New
                        </button>
                        <a href="cetak/pdf-crossmatch2.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-outline-success float-end" style="margin-right: 4px;">
                          <i class="bi bi-file-earmark-pdf-fill fs-5"></i>PDF
                        </a>
                        <a href="excel/excel-crossmatch2.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-outline-success float-end" style="margin-right: 4px;">
                            <i class="bi bi-file-earmark-excel-fill fs-5"></i>
                            Excel
                        </a>
                        <div class='col-9 d-flex gap-2'>
                            <form method="GET" action="">
                                <div class="input-group">
                                    <span class="input-group-text" id="inputGroup-sizing-default">Start Date</span>
                                    <input type="date" class="form-control " name="start_date" value="<?= $start_date ?>" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text" id="inputGroup-sizing-default">End Date</span>
                                    <input type="date" class="form-control" name="end_date" value="<?= $end_date ?>" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>
                                <button type="submit" name="bfilter" class="btn btn-outline-primary" style="height: 38px;">
                                  <i class="bi bi-search fs-5"></i>
                                </button>
                            </form>
                        </div>
                          <tr style="text-align: center;">
                            <th rowspan="2">NO</th>
                            <th rowspan="2">Tanggal</th>
                            <th rowspan="2">Nama Pasien</th>
                            <th rowspan="2">Jenis Kelamin</th>
                            <th rowspan="2">Ruangan</th>
                            <th rowspan="2">Nomor Kantong</th>
                            <th colspan="4">Pemeriksaan Gol Darah</th>
                            <th rowspan="2">Rh</th>
                            <th rowspan="2">WB</th>
                            <th rowspan="2">PRC</th>
                            <th rowspan="2">Diagnosa</th>
                            <th rowspan="2">Dokter Yang Meminta</th>
                            <th rowspan="2">Hasil</th>
                            <th rowspan="2">Nama Pemeriksa</th>
                            <th rowspan="2">Jumlah Kantong</th>
                            <th rowspan="2">Action</th>
                          </tr>
                          <tr style="text-align: center;">
                            <th>A</th>
                            <th>B</th>
                            <th>AB</th>
                            <th>O</th>
                          </tr>
                        </thead>
                        <?php
                          $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
                          $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
                          $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
                          $query_total = "
                                          SELECT 
                                              (
                                                  SELECT SUM(golda_a)
                                                  FROM (
                                                      SELECT DISTINCT id_crossmatch, golda_a
                                                      FROM tbl_crossmatch
                                                      WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                                                  ) AS unique_crossmatch_a
                                              ) AS total_a,
                                              (
                                                  SELECT SUM(golda_b)
                                                  FROM (
                                                      SELECT DISTINCT id_crossmatch, golda_b
                                                      FROM tbl_crossmatch
                                                      WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                                                  ) AS unique_crossmatch_b
                                              ) AS total_b,
                                              (
                                                  SELECT SUM(golda_ab)
                                                  FROM (
                                                      SELECT DISTINCT id_crossmatch, golda_ab
                                                      FROM tbl_crossmatch
                                                      WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                                                  ) AS unique_crossmatch_ab
                                              ) AS total_ab,
                                              (
                                                  SELECT SUM(golda_o)
                                                  FROM (
                                                      SELECT DISTINCT id_crossmatch, golda_o
                                                      FROM tbl_crossmatch
                                                      WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                                                  ) AS unique_crossmatch_o
                                              ) AS total_o,
                                              COUNT(DISTINCT CASE WHEN nk.wb IS NOT NULL AND nk.wb != '' THEN nk.id_kantong END) AS total_wb,
                                              COUNT(DISTINCT CASE WHEN nk.prc IS NOT NULL AND nk.prc != '' THEN nk.id_kantong END) AS total_prc,
                                              (
                                                SELECT SUM(jumlah_kantong)
                                                FROM (
                                                    SELECT DISTINCT id_crossmatch, jumlah_kantong
                                                    FROM tbl_crossmatch
                                                    WHERE (tanggal BETWEEN '$start_date' AND '$end_date' OR ('$start_date' = '' AND '$end_date' = ''))
                                                ) AS unique_crossmatch
                                          ) AS total_kantong
                                          FROM 
                                              tbl_crossmatch AS cm
                                          LEFT JOIN 
                                              tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch";
                          
                          if (!empty($start_date) && !empty($end_date)) {
                            $query_total .= " AND cm.tanggal BETWEEN '$start_date' AND '$end_date'";
                          }
                          
                          if ($search) {
                              $query_total .= " AND (cm.tanggal LIKE '%$search%' 
                                              OR cm.nama_pasien LIKE '%$search%' 
                                              OR cm.ruangan LIKE '%$search%' 
                                              OR nk.no_kantong LIKE '%$search%' 
                                              OR cm.golda_a LIKE '%$search%' 
                                              OR cm.golda_b LIKE '%$search%' 
                                              OR cm.golda_ab LIKE '%$search%' 
                                              OR cm.golda_o LIKE '%$search%' 
                                              OR nk.rhesus LIKE '%$search%' 
                                              OR nk.wb LIKE '%$search%' 
                                              OR nk.prc LIKE '%$search%' 
                                              OR cm.diagnosa LIKE '%$search%' 
                                              OR cm.dokter LIKE '%$search%' 
                                              OR cm.hasil LIKE '%$search%' 
                                              OR cm.nama_pemeriksa LIKE '%$search%' 
                                              OR cm.jumlah_kantong LIKE '%$search%')";
                          
                          }
                          
                          $result_total = mysqli_query($koneksi, $query_total);
                          
                          if ($result_total) {
                              $totals = mysqli_fetch_assoc($result_total);
                          } else {
                              echo "Query Error: " . mysqli_error($koneksi);
                          }
                        ?>
                        <tfoot style="text-align: center;">
                          <tr>
                              <th colspan="6">Total Golongan Darah/WB/PRC</th>
                              <th><?= $totals['total_a'] ?></th>
                              <th><?= $totals['total_b'] ?></th>
                              <th><?= $totals['total_ab'] ?></th>
                              <th><?= $totals['total_o'] ?></th>
                              <th></th>
                              <th><?= $totals['total_wb'] ?></th>
                              <th><?= $totals['total_prc'] ?></th>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th><?= $totals['total_kantong'] ?></th>
                              <th>Total</th>
                          </tr>
                        </tfoot>
                        <?php
                            $no = 1;
                            $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
                            $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
                            
                            $query = "SELECT cm.*, 
                                            GROUP_CONCAT(nk.no_kantong ORDER BY nk.no_kantong SEPARATOR ', ') AS no_kantong, 
                                            GROUP_CONCAT(nk.rhesus ORDER BY nk.no_kantong SEPARATOR ', ') AS rhesus,
                                            GROUP_CONCAT(nk.wb ORDER BY nk.no_kantong SEPARATOR ', ') AS wb,
                                            GROUP_CONCAT(nk.prc ORDER BY nk.no_kantong SEPARATOR ', ') AS prc
                                      FROM tbl_crossmatch AS cm
                                      LEFT JOIN tbl_kantong AS nk ON cm.id_crossmatch = nk.id_crossmatch
                                      WHERE 1=1";
                            
                            if ($start_date && $end_date) {
                                $query .= " AND cm.tanggal BETWEEN '$start_date' AND '$end_date'";
                            }
  
                            if (isset($_GET['search'])) {
                                $search = mysqli_real_escape_string($koneksi, $_GET['search']);
                                if (isset($_GET['search']) && !empty($search)) {
                                  $query .= " AND (cm.tanggal LIKE '%$search%' 
                                               OR cm.nama_pasien LIKE '%$search%' 
                                               OR cm.ruangan LIKE '%$search%' 
                                               OR nk.no_kantong LIKE '%$search%' 
                                               OR cm.golda_a LIKE '%$search%' 
                                               OR cm.golda_b LIKE '%$search%' 
                                               OR cm.golda_ab LIKE '%$search%' 
                                               OR cm.golda_o LIKE '%$search%' 
                                               OR nk.rhesus LIKE '%$search%' 
                                               OR nk.wb LIKE '%$search%' 
                                               OR nk.prc LIKE '%$search%' 
                                               OR cm.diagnosa LIKE '%$search%' 
                                               OR cm.dokter LIKE '%$search%' 
                                               OR cm.hasil LIKE '%$search%' 
                                               OR cm.nama_pemeriksa LIKE '%$search%' 
                                               OR cm.jumlah_kantong LIKE '%$search%')";
                              }
                            }
  
                            $query .= " GROUP BY cm.id_crossmatch ORDER BY cm.id_crossmatch DESC";
                            $tampil = mysqli_query($koneksi, $query);
  
                            while($data = mysqli_fetch_array($tampil)) :
                          ?>
                        <tbody class="table-group-divider">
                          <tr style="text-align: center;">
                            <td><?= $no++ ?></td>
                            <td><?= $data['tanggal'] ?></td>
                            <td><?= $data['nama_pasien'] ?></td>
                            <td><?= $data['jenis_kelamin'] ?></td>
                            <td><?= $data['ruangan'] ?></td>
                            <td>
                              <?php
                                $no_kantong = $data['no_kantong'];
                                $no_kantong_arr = explode(',', $no_kantong);
                                echo implode('<br>', $no_kantong_arr);
                              ?>
                            </td>
                            <td><?= $data['golda_a'] ?></td>
                            <td><?= $data['golda_b'] ?></td>
                            <td><?= $data['golda_ab'] ?></td>
                            <td><?= $data['golda_o'] ?></td>
                            <td>
                              <?php
                                $rhesus_arr = explode(',', $data['rhesus']);
                                foreach ($rhesus_arr as $rhesus) {
                                    $rhesus = trim($rhesus);
                                    if ($rhesus === '+') {
                                        echo '+<br>';
                                    } elseif ($rhesus === '-') {
                                        echo '-<br>';
                                    } else {
                                    }
                                }
                              ?>
                            </td>
                            <td>
                              <?php 
                                $wb_items = explode(',', $data['wb']);
                                foreach ($wb_items as $item) {
                                    if (trim($item) !== '') {
                                        echo '✔️<br>'; 
                                    }
                                }
                              ?>
                            </td>
                            <td>
                              <?php 
                                $wb_items = explode(',', $data['prc']);
                                foreach ($wb_items as $item) {
                                    if (trim($item) !== '') {
                                        echo '✔️<br>';
                                    }
                                }
                              ?>
                            </td>
                            <td><?= $data['diagnosa'] ?></td>
                            <td><?= $data['dokter'] ?></td>
                            <td><?= $data['hasil'] ?></td>
                            <td><?= $data['nama_pemeriksa'] ?></td>
                            <td><?= $data['jumlah_kantong'] ?></td>
                            <td>
                                <a href="#" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#FormEdit<?= $no ?>"><i class="bi bi-pencil-fill" style="font-size: 12px;"></i></a>
                                <a href="#" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#EditKantongModal<?= $no ?>"><i class="bi bi-clipboard-heart-fill" style="font-size: 12px;" ></i></a>
                                <a href="#" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#FormDelete<?= $no ?>"><i class="bi bi-trash-fill" style="font-size: 12px;"></i></a>
                            </td>
                          </tr>
                        </tbody>
                        

                        <div class="modal fade modal-lg" id="FormEdit<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content bg-light" style="border: 4px solid var(--bs-primary);">
                                    <div class="modal-header bg-white">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Data</h1>
                                    </div>
                                    <form method="POST" action="action/crud-crossmatch.php">
                                        <input type="hidden" name="id_crossmatch" value="<?= $data['id_crossmatch'] ?>">
                                        <div class="modal-body row">
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Tanggal</label>
                                                <input type="date" class="form-control" name="ttgl" placeholder="Masukkan Tanggal" value="<?= $data['tanggal'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Nama Pasien</label>
                                                <input type="text" class="form-control" name="tpasien" placeholder="Masukkan Nama Pasien" value="<?= $data['nama_pasien'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                              
                                                <label class="form-label">Jenis Kelamin</label>
                                                <select class="form-select" name="tkelamin" id="">
                                                    <option value="<?= $data['jenis_kelamin'] ?>"><?= $data['jenis_kelamin'] ?></option>
                                                    <option value="Laki-Laki">Laki-Laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Ruangan</label>
                                                <input type="text" class="form-control" name="truangan" value="<?= $data['ruangan'] ?>">
                                            </div>
                                            <!-- <div class="mb-3 col-6" >
                                                <label class="form-label">Nomor Kantong</label>
                                                <div id="kantong_container_edit">
                                                    <?php
                                                      $kantong_query = "SELECT * FROM tbl_kantong WHERE id_crossmatch = '{$data['id_crossmatch']}'";
                                                      $kantong_result = mysqli_query($koneksi, $kantong_query);
                                                      while ($kantong = mysqli_fetch_assoc($kantong_result)) {
                                                          ?>
                                                          <div class="kantong-row-edit">
                                                              <input type="text" class="form-control" name="no_kantong_edit[]" placeholder="Masukkan Nomor Kantong" value="<?= $kantong['no_kantong'] ?>">
                                                              <input type="checkbox" name="rhesus_edit[<?= $kantong['no_kantong'] ?>][]" value="+" <?= ($kantong['rhesus'] == '+') ? 'checked' : ''; ?>> + (Positif)
                                                              <input type="checkbox" name="rhesus_edit[<?= $kantong['no_kantong'] ?>][]" value="-" <?= ($kantong['rhesus'] == '-') ? 'checked' : ''; ?>> - (Negatif)
                                                              <input type="checkbox" name="wb_edit[<?= $kantong['no_kantong'] ?>][]" value="WB" <?= ($kantong['wb'] == 'WB') ? 'checked' : ''; ?>> WB
                                                              <input type="checkbox" name="prc_edit[<?= $kantong['no_kantong'] ?>][]" value="PRC" <?= ($kantong['prc'] == 'PRC') ? 'checked' : ''; ?>> PRC
                                                          </div>
                                                          <?php
                                                      }
                                                    ?>
                                                </div>
                                            </div> -->
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Dokter Yang Meminta</label>
                                                <input type="text" class="form-control" name="tdokter" placeholder="Masukkan Dokter Yang Meminta" value="<?= $data['dokter'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Pemeriksaan Goloangan Darah B</label>
                                                <input type="text" class="form-control" name="tgoldab" placeholder="Masukkan Pemeriksaan Goloangan Darah B" value="<?= $data['golda_b'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Nama Pemeriksa</label>
                                                <input type="text" class="form-control" name="tpemeriksa" value="<?= $data['nama_pemeriksa'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Pemeriksaan Goloangan Darah O</label>
                                                <input type="text" class="form-control" name="tgoldao" placeholder="Masukkan Pemeriksaan Goloangan Darah O" value="<?= $data['golda_o'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Diagnosa</label>
                                                <input type="text" class="form-control" name="tdiagnosa" placeholder="Masukkan Diagnosa" value="<?= $data['diagnosa'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Pemeriksaan Goloangan Darah A</label>
                                                <input type="text" class="form-control" name="tgoldaa" placeholder="Masukkan Pemeriksaan Goloangan Darah A" value="<?= $data['golda_a'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Hasil</label>
                                                <input type="text" class="form-control" name="thasil" value="<?= $data['hasil'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Pemeriksaan Goloangan Darah AB</label>
                                                <input type="text" class="form-control" name="tgoldaab" placeholder="Masukkan Pemeriksaan Goloangan Darah AB" value="<?= $data['golda_ab'] ?>">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Jumlah Kantong</label>
                                                <input type="text" class="form-control" name="tjmlhkantong" value="<?= $data['jumlah_kantong'] ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-white">
                                            <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal"><i class="bi bi-x-square-fill fs-5"></i> Batal</button>
                                            <button type="submit" class="btn btn-outline-success" name="bedit"><i class="bi bi-check-square-fill fs-5"></i> Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade modal-sm" id="EditKantongModal<?= $no ?>" tabindex="-1" aria-labelledby="EditKantongLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content bg-light" style="border: 4px solid var(--bs-primary);">
                                    <div class="modal-header bg-white">
                                        <h5 class="modal-title" id="EditKantongLabel">Edit Kantong Darah</h5>
                                    </div>
                                    <form method="POST" action="action/crud-crossmatch.php">
                                        <input type="hidden" name="id_crossmatch" value="<?= $data['id_crossmatch'] ?>">
                                        <div class="modal-body">
                                            <?php
                                            $kantong_query = "SELECT * FROM tbl_kantong WHERE id_crossmatch = '{$data['id_crossmatch']}'";
                                            $kantong_result = mysqli_query($koneksi, $kantong_query);
                                            while ($kantong = mysqli_fetch_assoc($kantong_result)) {
                                                ?>
                                                <div class="kantong-row">
                                                    <input type="hidden" name="old_no_kantong[]" value="<?= $kantong['no_kantong'] ?>">
                                                    <input type="text" class="form-control mb-2" name="no_kantong[]" placeholder="Nomor Kantong" value="<?= $kantong['no_kantong'] ?>">
                                                    <div>
                                                        <label><input type="checkbox" name="rhesus[<?= $kantong['no_kantong'] ?>][]" value="+" <?= ($kantong['rhesus'] === '+') ? 'checked' : ''; ?>> Positif</label>
                                                        <label><input type="checkbox" name="rhesus[<?= $kantong['no_kantong'] ?>][]" value="-" <?= ($kantong['rhesus'] === '-') ? 'checked' : ''; ?>> Negatif</label>
                                                        <label><input type="checkbox" name="wb[<?= $kantong['no_kantong'] ?>][]" value="WB" <?= ($kantong['wb'] === 'WB') ? 'checked' : ''; ?>> WB</label>
                                                        <label><input type="checkbox" name="prc[<?= $kantong['no_kantong'] ?>][]" value="PRC" <?= ($kantong['prc'] === 'PRC') ? 'checked' : ''; ?>> PRC</label>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                        <div class="modal-footer bg-white">
                                            <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal"><i class="bi bi-x-square-fill fs-5"></i> Batal</button>
                                            <button type="submit" class="btn btn-outline-success" name="beditkantong"><i class="bi bi-check-square-fill fs-5"></i> Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                    
                        <div class="modal fade" id="FormDelete<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content bg-light" style="border: 4px solid var(--bs-primary);">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Konfirmasi Hapus Data</h1>
                                    </div>
                                    <form method="POST" action="action/crud-crossmatch.php">
                                        <input type="hidden" name="id_crossmatch" value="<?= $data['id_crossmatch']?>">
                                        <div class="modal-body bg-white">
                                            <h5 class="text-center">Apakah Anda Yakin Akan Menghapus Data Ini ?
                                                <br>
                                                <span class="text-danger"><?= $data['tanggal'] ?> - Jumlah Pasien <?= $data['nama_pasien'] ?> </span>
                                            </h5>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" >
                                              <i class="bi bi-x-square-fill fs-5"></i>
                                              Batal
                                            </button>
                                            <button type="submit" class="btn btn-outline-success" name="bdelete">
                                              <i class="bi bi-trash-fill fs-5"></i>
                                              Hapus
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>  

                        <?php endwhile; ?>
                      </table>

                      <div class="modal fade modal-lg" id="FormCreate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                          <div class="modal-dialog">
                              <div class="modal-content bg-light"  style="border: 4px solid var(--bs-primary);">
                                  <div class="modal-header bg-white">
                                      <h1 class="modal-tittle fs-5" id="staticBackdropLabel">Add New Data</h1>
                                  </div>
                                  <form method="POST" action="action/crud-crossmatch.php">
                                      <div class="modal-body row">
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Tanggal</label>
                                              <input type="date" class="form-control" name="ttgl" placeholder="Masukkan Tanggal">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Nama Pasien</label>
                                              <input type="text" class="form-control" name="tpasien" placeholder="Masukkan Nama Pasien">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Jenis Kelamin</label>
                                              <select class="form-select" name="tkelamin" id="">
                                                <option value="">Pilih Jenis Kelamin</option>
                                                <option value="Laki-Laki">Laki-Laki</option>
                                                <option value="Perempuan">Perempuan</option>
                                              </select>
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Ruangan</label>
                                              <input type="text" class="form-control" name="truangan" placeholder="Masukkan Ruangan">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Nomor Kantong</label>
                                              <div id="kantong_container_create">
                                                <div class="kantong-row-create">
                                                  <input type="text" class="form-control" name="no_kantong_create[]" placeholder="Masukkan Nomor Kantong">
                                                  <input type="checkbox" name="rhesus_create[]" value="+"> + (Positif)
                                                  <input type="checkbox" name="rhesus_create[]" value="-"> - (Negatif)
                                                  <input type="checkbox" name="wb_create[]" value="WB"> WB
                                                  <input type="checkbox" name="prc_create[]" value="PRC"> PRC
                                                  <button type="button" class="btn btn-outline-danger remove-row-create mt-2 mb-2">
                                                    <i class="bi bi-trash-fill fs-5" style="font-size: 12px;"></i>
                                                    Hapus
                                                  </button>
                                                </div>
                                              </div>
                                              <button type="button" class="btn btn-outline-primary add_btn_create">
                                                <i class="bi bi-plus-square-fill fs-5"></i>
                                                Tambah
                                              </button>
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Dokter Yang Meminta</label>
                                              <input type="text" class="form-control" name="tdokter" placeholder="Masukkan Dokter Yang Meminta">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Pemeriksaan Golongan Darah B</label>
                                              <input type="text" class="form-control" name="tgoldab" placeholder="Masukkan Pemeriksaan Golongan Darah B">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Nama Pemeriksa</label>
                                              <input type="text" class="form-control" name="tpemeriksa" placeholder="Masukkan Nama Pemeriksa">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Pemeriksaan Golongan Darah O</label>
                                              <input type="text" class="form-control" name="tgoldao" placeholder="Masukkan Pemeriksaan Golongan Darah O">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Diagnosa</label>
                                              <input type="text" class="form-control" name="tdiagnosa" placeholder="Masukkan Diagnosa">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Pemeriksaan Golongan Darah A</label>
                                              <input type="text" class="form-control" name="tgoldaa" placeholder="Masukkan Pemeriksaan Golongan Darah A">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Hasil</label>
                                              <input type="text" class="form-control" name="thasil" placeholder="Masukkan Hasil">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Pemeriksaan Golongan Darah AB</label>
                                              <input type="text" class="form-control" name="tgoldaab" placeholder="Masukkan Pemeriksaan Golongan Darah AB">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Jumlah Kantong</label>
                                              <input type="number" class="form-control" name="tjmlhkantong" placeholder="Masukkan Jumlah Kantong">
                                          </div>
                                      </div>
                                      <div class="modal-footer bg-white">
                                          <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" ><i class="bi bi-x-square-fill fs-5"></i> Batal</button>
                                          <button type="submit" class="btn btn-outline-success" name="bcreate"><i class="bi bi-check-square-fill fs-5"></i> Simpan</button>
                                      </div>
                                  </form>
                              </div>
                          </div>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="app-footer">
            <span>Coded By © 2024 Muhammad Bayu</span>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.overlayScrollbars.min.js"></script>
    <script src="assets/js/custom-scrollbar.js"></script>
    <script src="assets/js/custom.js"></script>
    <script>
      $(document).ready(function(){
        $(".add_btn_create").click(function(e) {
        e.preventDefault();
        console.log("Tombol Add diklik!");

        $("#kantong_container_create").append(`
          <div class="kantong-row-create">
            <input type="text" class="form-control" name="no_kantong_create[]" placeholder="Masukkan Nomor Kantong" style="color: black;">
            <input type="checkbox" name="rhesus_create[]" value="+"> + (Positif)
            <input type="checkbox" name="rhesus_create[]" value="-"> - (Negatif)
            <input type="checkbox" name="wb_create[]" value="WB"> WB
            <input type="checkbox" name="prc_create[]" value="PRC"> PRC
            <button type="button" class="btn btn-outline-danger remove-row-create mt-2 mb-2">
              <i class="bi bi-trash-fill fs-5" style="font-size: 12px;"></i>
              Hapus
            </button>
          </div>
        `);
          console.log("Oke");
        });

        $(document).on('click', '.remove-row-create', function (e) {
          e.preventDefault();
          $(this).closest('.kantong-row-create').remove();
        });
      });
    </script>
  </body>
</html> 