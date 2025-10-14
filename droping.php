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

    $query = "SELECT * FROM tbl_droping";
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

    <!-- Meta -->
    <meta name="description" content="Marketplace for Bootstrap Admin Dashboards" />
    <meta name="author" content="Bootstrap Gallery" />
    <link rel="shortcut icon" href="assets/images/utdrs.jpg" />

    <!-- *************
      ************ CSS Files *************
    ************* -->
    <link rel="stylesheet" href="assets/css/bootstrap-icons.css" />
    <link rel="stylesheet" href="assets/css/main.min.css" />

    <!-- *************
      ************ Vendor Css Files *************
    ************ -->

    <!-- Scrollbar CSS -->
    <link rel="stylesheet" href="assets/css/OverlayScrollbars.min.css" />

    
  </head>

  <body>

    <!-- Page wrapper start -->
    <div class="page-wrapper">

      <!-- Main container start -->
      <div class="main-container">

        <!-- Sidebar wrapper start -->
        <nav id="sidebar" class="sidebar-wrapper">

          <!-- App brand starts -->
          <div class="app-brand p-4">
            <a href="index.html">
              <span style="color: white; font-size: x-large; font-weight: 900;">UTD RSUD Ulin</span>
            </a>
          </div>
          <!-- App brand ends -->

          <!-- Sidebar profile actions starts -->
          <ul class="profile-actions d-lg-flex d-none">
            <li class="dropdown">
              <a href="droping.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="top"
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
          <!-- Sidebar profile actions ends -->

          <!-- Sidebar menu starts -->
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
                    <a href="crossmatch.php">Crossmatch</a>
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
                    <a href="#">Data Droping</a>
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
          <!-- Sidebar menu ends -->

        </nav>
        <!-- Sidebar wrapper end -->

        <!-- App container starts -->
        <div class="app-container">

          <!-- App header starts -->
          <div class="app-header d-flex align-items-center p-3">

            <!-- Toggle buttons start -->
            <div class="d-flex">
              <button class="btn btn-outline-primary me-2 toggle-sidebar" id="toggle-sidebar">
                <i class="bi bi-menu-button-wide-fill fs-5"></i>
              </button>
              <button class="btn btn-outline-primary me-2 pin-sidebar" id="pin-sidebar">
                <i class="bi bi-menu-button-wide-fill fs-5"></i>
              </button>
            </div>
            <!-- Toggle buttons end -->


            <!-- App brand sm start -->
            <div class="app-brand-sm d-md-none d-sm-block">
              <a href="home.php">
                <img src="assets/images/utdrs.jpg" class="logo" alt="Bootstrap Gallery" style="border-radius: 50%;">
              </a>
            </div>
            <!-- App brand sm end -->

            <!-- App header actions start -->
            <div class="header-actions">
              <div class="search-container d-lg-block d-none me-2" style="display: flex; align-items: center;">
                <!-- Search container start -->
                <form action="" method="GET" class="d-flex align-items-center">
                  <input id="search" name="search" type="text" class="form-control me-2" style="width: 200px;" placeholder="Search" />
                  <button type="submit" class="btn btn-primary" style="border: none; width: 40px; height: 35px; cursor: pointer;">
                    <i class="bi bi-search" style="color: white;"></i>
                  </button>
                </form>
                <!-- Search container end -->
              </div>
              <div class="dropdown ms-3">
                <a href="droping.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip-danger" data-bs-title="Logout" class="d-flex p-2 border rounded-2" style="color: red;">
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
            <!-- App header actions end -->

          </div>
          <!-- App header ends -->

          <!-- App hero header starts -->
          <div class="app-hero-header d-flex align-items-start">

            <!-- Breadcrumb start -->
            <ol class="breadcrumb d-none d-lg-flex align-items-center">
              <li class="breadcrumb-item">
                <i class="bi bi-house-door-fill"></i>
                <a href="home.php">Home</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">Billing Report</li>
            </ol>
            <!-- Breadcrumb end -->

            <!-- Sales stats start -->
            <!-- Sales stats end -->

          </div>
          <!-- App Hero header ends -->

          <!-- App body starts -->
          <div class="app-body">

            <!-- Row starts -->
            <!-- Row ends -->

            <!-- Row starts -->
            <!-- Row end -->

            <!-- Row start -->
            <!-- Row end -->

            <!-- Row start -->
            <div class="row">
              <div class="col-xxl-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">Data Droping</h5>
                  </div>
                  
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table bg-light table-hover table-striped-columns align-middle">
                        <thead class="table-group-divider">
                        <button type="button" class="btn btn-outline-primary mb-3 float-end" data-bs-toggle="modal" data-bs-target="#FormCreate">
                            <i class="bi bi-plus-square-fill fs-5"></i>
                            Add New
                        </button>
                        <a href="cetak/pdf-droping.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-outline-success float-end" style="margin-right: 4px;">
                          <i class="bi bi-file-earmark-pdf-fill fs-5"></i>PDF
                        </a>
                        <a href="excel/excel-droping2.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-outline-success float-end" style="margin-right: 4px;">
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
                            <th rowspan="2">Jenis Darah</th>
                            <th colspan="4">Golongan Darah</th>
                            <th rowspan="2">Total Distribusi</th>
                            <th rowspan="2">BPJS</th>
                            <th rowspan="2">JamKesDa/Prov</th>
                            <th rowspan="2">Dana Pendamping</th>
                            <th rowspan="2">Umum</th>
                            <th rowspan="2">Pihak Ketiga</th>
                            <th rowspan="2">Total</th>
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
                          
                          $query_total = "SELECT 
                              SUM(total_distribusi) AS ttotal_distribusi,
                              SUM(bpjs) AS total_bpjs,
                              SUM(jamkesda) AS total_jamkesda,
                              SUM(dana_pendamping) AS total_danapendamping,
                              SUM(umum) AS total_umum,
                              SUM(pihak_ketiga) AS total_pihakketiga,
                              SUM(bpjs + jamkesda + dana_pendamping + umum + pihak_ketiga) AS grand_total
                              FROM tbl_droping WHERE 1=1";
                          
                          if ($start_date && $end_date) {
                              $query_total .= " AND tanggal BETWEEN '$start_date' AND '$end_date'";
                          }
                          
                          if ($search) {
                              $query_total .= " AND (tanggal LIKE '%$search%' OR golda_a_wb LIKE '%$search%' OR golda_b_wb LIKE '%$search%' OR golda_a_prc LIKE '%$search%' OR golda_b_prc LIKE '%$search%' OR golda_ab_prc LIKE '%$search%' OR golda_o_prc LIKE '%$search%' OR golda_ab_wb LIKE '%$search%' OR golda_o_wb LIKE '%$search%' OR total_distribusi LIKE '%$search%' OR bpjs LIKE '%$search%' OR jamkesda LIKE '%$search%' OR dana_pendamping LIKE '%$search%' OR umum LIKE '%$search%' OR pihak_ketiga LIKE '%$search%' OR (bpjs + jamkesda + dana_pendamping + umum + pihak_ketiga) LIKE '%$search%')";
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
                              <th colspan="7">Total</th>
                              <th><?= $totals['ttotal_distribusi'] ?></th>
                              <th><?= $totals['total_bpjs'] ?></th>
                              <th><?= $totals['total_jamkesda'] ?></th>
                              <th><?= $totals['total_danapendamping'] ?></th>
                              <th><?= $totals['total_umum'] ?></th>
                              <th><?= $totals['total_pihakketiga'] ?></th>
                              <th><?= $totals['grand_total'] ?></th>
                              <th>Total</th>
                          </tr>
                        </tfoot>

                        <?php
                          $no = 1;
                          $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
                          $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

                          $query = "SELECT *, 
                              (bpjs + jamkesda + dana_pendamping + umum) AS total
                              FROM tbl_droping WHERE 1=1";

                          if ($start_date && $end_date) {
                              $query .= " AND tanggal BETWEEN '$start_date' AND '$end_date'";
                          }

                          if (isset($_GET['search'])) {
                              $search = mysqli_real_escape_string($koneksi, $_GET['search']);
                              $query .= " AND (tanggal LIKE '%$search%' OR golda_a_wb LIKE '%$search%' OR golda_b_wb LIKE '%$search%' OR golda_a_prc LIKE '%$search%' OR golda_b_prc LIKE '%$search%' OR golda_ab_prc LIKE '%$search%' OR golda_o_prc LIKE '%$search%' OR golda_ab_wb LIKE '%$search%' OR golda_o_wb LIKE '%$search%' OR total_distribusi LIKE '%$search%' OR bpjs LIKE '%$search%' OR jamkesda LIKE '%$search%' OR dana_pendamping LIKE '%$search%' OR umum LIKE '%$search%' OR pihak_ketiga LIKE '%$search%' OR (bpjs + jamkesda + dana_pendamping + umum + pihak_ketiga) LIKE '%$search%')";
                          }

                          $query .= " ORDER BY id_droping DESC";
                          $tampil = mysqli_query($koneksi, $query);

                          while($data = mysqli_fetch_array($tampil)) :
                        ?>

                        <tbody class="table-group-divider">
                          <tr style="text-align: center;">
                            <td rowspan="2"><?= $no++ ?></td>
                            <td rowspan="2"><?= $data['tanggal'] ?></td>
                            <td>WB</td>
                            <td ><?= $data['golda_a_wb'] ?></td>
                            <td ><?= $data['golda_b_wb'] ?></td>
                            <td ><?= $data['golda_ab_wb'] ?></td>
                            <td ><?= $data['golda_o_wb'] ?></td>
                            <td rowspan="2"><?= $data['total_distribusi'] ?></td>
                            <td rowspan="2"><?= $data['bpjs'] ?></td>
                            <td rowspan="2"><?= $data['jamkesda'] ?></td>
                            <td rowspan="2"><?= $data['dana_pendamping'] ?></td>
                            <td rowspan="2"><?= $data['umum'] ?></td>
                            <td rowspan="2"><?= $data['pihak_ketiga'] ?></td>
                            <td rowspan="2"><?= $data['total'] ?></td>
                            <td rowspan="2">
                                <a href="#" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#FormEdit<?= $no ?>"><i class="bi bi-pencil-fill" style="font-size: 12px;"></i></a>
                                <a href="#" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#FormDelete<?= $no ?>"><i class="bi bi-trash-fill" style="font-size: 12px;"></i></a>
                            </td>
                          </tr>
                          <tr style="text-align: center;">
                            <td>PRC</td>
                            <td><?= $data['golda_a_prc'] ?></td>
                            <td><?= $data['golda_b_prc'] ?></td>
                            <td><?= $data['golda_ab_prc'] ?></td>
                            <td><?= $data['golda_o_prc'] ?></td>
                          </tr>
                        </tbody>
                        

                        <div class="modal fade modal-lg" id="FormEdit<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content bg-light" style="border: 4px solid var(--bs-primary);">
                                    <div class="modal-header bg-white">
                                        <h1 class="modal-tittle fs-5" id="staticBackdropLabel">Edit Data</h1>
                                    </div>
                                    <form method="POST" action="action/crud-droping.php">
                                        <input type="hidden" name="id_droping" value="<?= $data['id_droping']?>">
                                        <div class="modal-body row">
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Tanggal</label>
                                                <input type="date" class="form-control" name="ttgl" value="<?= $data['tanggal'] ?>" placeholder="Masukkan Tanggal">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah B PRC</label>
                                                <input type="number" class="form-control" name="tgoldabprc" value="<?= $data['golda_b_prc'] ?>" placeholder="Masukkan Golongan Darah B PRC">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah B WB</label>
                                                <input type="number" class="form-control" name="tgoldabwb" value="<?= $data['golda_b_wb'] ?>" placeholder="Masukkan Golongan Darah B WB">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah O PRC</label>
                                                <input type="number" class="form-control" name="tgoldaoprc" value="<?= $data['golda_o_prc'] ?>" placeholder="Masukkan Golongan Darah O PRC">
                                            </div> 
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah O WB</label>
                                                <input type="number" class="form-control" name="tgoldaowb" value="<?= $data['golda_o_wb'] ?>" placeholder="Masukkan Golongan Darah O WB">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah A PRC</label>
                                                <input type="number" class="form-control" name="tgoldaaprc" value="<?= $data['golda_a_prc'] ?>" placeholder="Masukkan Golongan Darah A PRC">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah A WB</label>
                                                <input type="number" class="form-control" name="tgoldaawb" value="<?= $data['golda_a_wb'] ?>" placeholder="Masukkan Golongan Darah A WB">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah AB PRC</label>
                                                <input type="number" class="form-control" name="tgoldaabprc" value="<?= $data['golda_ab_prc'] ?>" placeholder="Masukkan Golongan Darah AB PRC">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Golongan Darah AB WB</label>
                                                <input type="number" class="form-control" name="tgoldaabwb" value="<?= $data['golda_ab_wb'] ?>" placeholder="Masukkan Golongan Darah AB WB">
                                            </div>
                                            
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Total Distribusi</label>
                                                <input type="number" class="form-control" name="tdistribusi" value="<?= $data['total_distribusi'] ?>" placeholder="Masukkan Total Distribusi">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">BPJS</label>
                                                <input type="number" class="form-control" name="tbpjs" value="<?= $data['bpjs'] ?>" placeholder="Masukkan BPJS">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">JamKesDa/Prov</label>
                                                <input type="number" class="form-control" name="tjamkesda" value="<?= $data['jamkesda'] ?>" placeholder="Masukkan JamKesDa/Prov">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Dana Pendamping</label>
                                                <input type="number" class="form-control" name="tdanapendamping" value="<?= $data['dana_pendamping'] ?>" placeholder="Masukkan Dana Pendamping">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Umum</label>
                                                <input type="number" class="form-control" name="tumum" value="<?= $data['umum'] ?>" placeholder="Masukkan Umum">
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Pihak Ketiga</label>
                                                <input type="number" class="form-control" name="tketiga" value="<?= $data['pihak_ketiga'] ?>" placeholder="Masukkan Pihak Ketiga">
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-white">
                                            <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" ><i class="bi bi-x-square-fill fs-5"></i> Batal</button>
                                            <button type="submit" class="btn btn-outline-success" name="bedit"><i class="bi bi-check-square-fill fs-5"></i> Simpan</button>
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
                                    <form method="POST" action="action/crud-droping.php">
                                        <input type="hidden" name="id_droping" value="<?= $data['id_droping']?>">
                                        <div class="modal-body bg-white">
                                            <h5 class="text-center">Apakah Anda Yakin Akan Menghapus Data Ini ?
                                                <br>
                                                <span class="text-danger"><?= $data['tanggal'] ?> - Total Distribusi <?= $data['total_distribusi'] ?> </span>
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
                              <div class="modal-content bg-light" style="border: 4px solid var(--bs-primary);">
                                  <div class="modal-header bg-white">
                                      <h1 class="modal-tittle fs-5" id="staticBackdropLabel">Add New Data</h1>
                                  </div>
                                  <form method="POST" action="action/crud-droping.php">
                                      <div class="modal-body row">
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Tanggal</label>
                                              <input type="date" class="form-control" name="ttgl" placeholder="Masukkan Tanggal">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah B PRC</label>
                                              <input type="number" class="form-control" name="tgoldabprc" placeholder="Masukkan Golongan Darah B PRC">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah B WB</label>
                                              <input type="number" class="form-control" name="tgoldabwb" placeholder="Masukkan Golongan Darah B WB">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah O PRC</label>
                                              <input type="number" class="form-control" name="tgoldaoprc" placeholder="Masukkan Golongan O PRC">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah O WB</label>
                                              <input type="number" class="form-control" name="tgoldaowb" placeholder="Masukkan Golongan O WB" >
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah A PRC</label>
                                              <input type="number" class="form-control" name="tgoldaaprc" placeholder="Masukkan Golongan Darah A PRC">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah A WB</label>
                                              <input type="number" class="form-control" name="tgoldaawb" placeholder="Masukkan Golongan Darah A WB">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah AB PRC</label>
                                              <input type="number" class="form-control" name="tgoldaabprc" placeholder="Masukkan Golongan AB PRC">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Golongan Darah AB WB</label>
                                              <input type="number" class="form-control" name="tgoldaabwb" placeholder="Masukkan Golongan AB WB">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Total Distribusi</label>
                                              <input type="number" class="form-control" name="tdistribusi" placeholder="Masukkan Total Distribusi">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">BPJS</label>
                                              <input type="number" class="form-control" name="tbpjs" placeholder="Masukkan BPJS">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">JamKesDa/Prov</label>
                                              <input type="number" class="form-control" name="tjamkesda" placeholder="Masukkan JamKesDa/Prov">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Dana Pendamping</label>
                                              <input type="number" class="form-control" name="tdanapendamping" placeholder="Masukkan Dana Pendamping">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Umum</label>
                                              <input type="number" class="form-control" name="tumum" placeholder="Masukkan Umum">
                                          </div>
                                          <div class="mb-3 col-6">
                                              <label class="form-label">Pihak Ketiga</label>
                                              <input type="number" class="form-control" name="tketiga" placeholder="Masukkan Pihak Ketiga">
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
            
            <!-- Row end -->

            <!-- Row start -->
            <!-- Row end -->

          </div>
          <!-- App body ends -->

          <!-- App footer start -->
          <div class="app-footer">
            <span>Coded By © 2024 Muhammad Bayu</span>
          </div>
          <!-- App footer end -->

        </div>
        <!-- App container ends -->

      </div>
      <!-- Main container end -->

    </div>
    <!-- Page wrapper end -->

    <!-- *************
      ************ JavaScript Files *************
    ************* -->
    <!-- Required jQuery first, then Bootstrap Bundle JS -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- *************
      ************ Vendor Js Files *************
    ************* -->

    <!-- Overlay Scroll JS -->
    <script src="assets/js/jquery.overlayScrollbars.min.js"></script>
    <script src="assets/js/custom-scrollbar.js"></script>

    <!-- Apex Charts -->
    <script src="assets/js/apexcharts.min.js"></script>
    <script src="assets/js/activity-report.js"></script>
    <script src="assets/js/deals.js"></script>
    <script src="assets/js/sparkline.js"></script>
    <script src="assets/js/sparkline2.js"></script>

    <!-- Rating -->
    <script src="assets/js/raty.js"></script>
    <script src="assets/js/raty-custom.js"></script>

    <!-- Custom JS files -->
    <script src="assets/js/custom.js"></script>
  </body>

</html>

