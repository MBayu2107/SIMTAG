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

    $query = "SELECT 
                c.tanggal,
                COUNT(DISTINCT c.nama_pasien) AS jumlah_pasien,
                SUM(CASE WHEN c.jenis_kelamin = 'Laki-Laki' THEN 1 ELSE 0 END) AS lelaki,
                SUM(CASE WHEN c.jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) AS perempuan,
                SUM(k.wb) AS wb, 
                SUM(k.prc) AS prc,  
                SUM(c.golda_a) AS golda_a,  
                SUM(c.golda_b) AS golda_b,  
                SUM(c.golda_ab) AS golda_ab,  
                SUM(c.golda_o) AS golda_o,  
                COUNT(c.id_crossmatch) AS jumlah_crossmatch,
                (SELECT COUNT(*) FROM tbl_phlebotomy p WHERE p.tanggal = c.tanggal) AS phlebotomy,
                (SELECT COUNT(*) FROM tbl_apheresis a WHERE a.tanggal = c.tanggal) AS apheresis,
                (SELECT COUNT(*) FROM tbl_coombtes co WHERE co.tanggal = c.tanggal) AS coombtes,
                (SELECT COUNT(*) FROM tbl_golda g WHERE g.tanggal = c.tanggal) AS cek_golda,
                (COUNT(c.id_crossmatch) + 
                (SELECT COUNT(*) FROM tbl_phlebotomy p WHERE p.tanggal = c.tanggal) +
                (SELECT COUNT(*) FROM tbl_apheresis a WHERE a.tanggal = c.tanggal) +
                (SELECT COUNT(*) FROM tbl_coombtes co WHERE co.tanggal = c.tanggal) +
                (SELECT COUNT(*) FROM tbl_golda g WHERE g.tanggal = c.tanggal)) AS total_pemeriksaan
            FROM tbl_crossmatch c
            LEFT JOIN tbl_kantong k ON c.id_crossmatch = k.id_crossmatch";

    
    if ($start_date && $end_date) {
        $query .= " WHERE c.tanggal BETWEEN '$start_date' AND '$end_date'";
    }

    $query .= " GROUP BY c.tanggal ORDER BY c.tanggal DESC";

    // Eksekusi query
    $tampil = mysqli_query($koneksi, $query);

    if (!$tampil) {
        die("Error query: " . mysqli_error($koneksi));
    }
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
              <a href="laporan-kegiatan.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="top"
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
                    <a href="#">Activity Report</a>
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
                <a href="laporan-kegiatan.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip-danger" data-bs-title="Logout" class="d-flex p-2 border rounded-2" style="color: red;">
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
                    <h5 class="card-title">Activity Report</h5>
                  </div>
                  
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table bg-light table-hover table-striped-columns align-middle">
                        <thead class="table-group-divider">
                        <a href="cetak/pdf-laporan-kegiatan.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-outline-success float-end" style="margin-right: 4px; margin-bottom: 3px;">
                          <i class="bi bi-file-earmark-pdf-fill fs-5"></i>PDF
                        </a>
                        <a href="excel/excel-laporan-kegiatan2.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-outline-success float-end" style="margin-right: 4px;">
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
                            <th rowspan="2">Jumlah Pasien</th>
                            <th colspan="2">Jenis Kelamin</th>
                            <th colspan="2">Jenis Darah</th>
                            <th colspan="4">Crossmatch</th>
                            <th rowspan="2">Jumlah Crossmatch</th>
                            <th rowspan="2">Phlebotomy</th>
                            <th rowspan="2">Apheresis</th>
                            <th rowspan="2">Coomb's Tes</th>
                            <th rowspan="2">Golongan Darah</th>
                            <th rowspan="2">Total Pemeriksaan</th>
                          </tr>
                          <tr style="text-align: center;">
                            <th>L</th>
                            <th>P</th>
                            <th>WB</th>
                            <th>PRC</th>
                            <th>A</th>
                            <th>B</th>
                            <th>AB</th>
                            <th>O</th>
                          </tr>
                        </thead>
                        <tbody class="table-group-divider">
                        <?php
                            $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
                            $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

                            $no = 1;
                            $total_pasien = 0;
                            $total_lelaki = 0;
                            $total_perempuan = 0;
                            $total_wb = 0;
                            $total_prc = 0;
                            $total_golda_a = 0;
                            $total_golda_b = 0;
                            $total_golda_ab = 0;
                            $total_golda_o = 0;
                            $total_crossmatch = 0;
                            $total_phlebotomy = 0;
                            $total_apheresis = 0;
                            $total_coombtes = 0;
                            $total_golda = 0;
                            $total_pemeriksaan = 0;

                            $query = "SELECT c.tanggal,
                                          COUNT(DISTINCT c.nama_pasien) AS jumlah_pasien,
                                          (
                                              SELECT COUNT(DISTINCT c2.nama_pasien)
                                              FROM tbl_crossmatch c2
                                              WHERE c2.jenis_kelamin = 'Laki-Laki' AND c2.tanggal = c.tanggal
                                          ) AS lelaki,
                                          (
                                              SELECT COUNT(DISTINCT c2.nama_pasien)
                                              FROM tbl_crossmatch c2
                                              WHERE c2.jenis_kelamin = 'Perempuan' AND c2.tanggal = c.tanggal
                                          ) AS perempuan,
                                          COUNT(DISTINCT CASE WHEN k.wb IS NOT NULL AND k.wb != '' THEN k.id_kantong END) AS wb,
                                          COUNT(DISTINCT CASE WHEN k.prc IS NOT NULL AND k.prc != '' THEN k.id_kantong END) AS prc, 
                                          (
                                              SELECT SUM(golda_a)
                                              FROM (
                                                  SELECT DISTINCT id_crossmatch, golda_a, tanggal
                                                  FROM tbl_crossmatch
                                              ) AS unique_crossmatch_a
                                              WHERE unique_crossmatch_a.tanggal = c.tanggal
                                          ) AS golda_a,
                                          (
                                              SELECT SUM(golda_b)
                                              FROM (
                                                  SELECT DISTINCT id_crossmatch, golda_b, tanggal
                                                  FROM tbl_crossmatch
                                              ) AS unique_crossmatch_b
                                              WHERE unique_crossmatch_b.tanggal = c.tanggal
                                          ) AS golda_b,
                                          (
                                              SELECT SUM(golda_ab)
                                              FROM (
                                                  SELECT DISTINCT id_crossmatch, golda_ab, tanggal
                                                  FROM tbl_crossmatch
                                              ) AS unique_crossmatch_ab
                                              WHERE unique_crossmatch_ab.tanggal = c.tanggal
                                          ) AS golda_ab,
                                          (
                                              SELECT SUM(golda_o)
                                              FROM (
                                                  SELECT DISTINCT id_crossmatch, golda_o, tanggal
                                                  FROM tbl_crossmatch
                                              ) AS unique_crossmatch_o
                                              WHERE unique_crossmatch_o.tanggal = c.tanggal
                                          ) AS golda_o,
                                          (
                                              SELECT SUM(jumlah_kantong)
                                              FROM (
                                                  SELECT DISTINCT id_crossmatch, jumlah_kantong, tanggal
                                                  FROM tbl_crossmatch
                                              ) AS unique_crossmatch
                                              WHERE unique_crossmatch.tanggal = c.tanggal
                                          ) AS jumlah_crossmatch,
                                          (SELECT COUNT(*) FROM tbl_phlebotomy p WHERE p.tanggal = c.tanggal) AS phlebotomy,
                                          (SELECT COUNT(*) FROM tbl_apheresis a WHERE a.tanggal = c.tanggal) AS apheresis,
                                          (SELECT COUNT(*) FROM tbl_coombtes co WHERE co.tanggal = c.tanggal) AS coombtes,
                                          (SELECT COUNT(*) FROM tbl_golda g WHERE g.tanggal = c.tanggal) AS cek_golda,
                                          (COUNT(c.id_crossmatch) + 
                                          (SELECT COUNT(*) FROM tbl_phlebotomy p WHERE p.tanggal = c.tanggal) +
                                          (SELECT COUNT(*) FROM tbl_apheresis a WHERE a.tanggal = c.tanggal) +
                                          (SELECT COUNT(*) FROM tbl_coombtes co WHERE co.tanggal = c.tanggal) +
                                          (SELECT COUNT(*) FROM tbl_golda g WHERE g.tanggal = c.tanggal)) AS total_pemeriksaan
                                    FROM tbl_crossmatch c
                                    LEFT JOIN tbl_kantong k ON c.id_crossmatch = k.id_crossmatch";

                            if ($start_date && $end_date) {
                              $query .= " WHERE c.tanggal BETWEEN '$start_date' AND '$end_date'";
                            }

                            $query .= " GROUP BY c.tanggal ORDER BY c.tanggal DESC";

                            $tampil = mysqli_query($koneksi, $query);

                            if (!$tampil) {
                                die("Error query: " . mysqli_error($koneksi));
                            }

                            while ($data = mysqli_fetch_array($tampil)) :
                          ?>
                          <tr style="text-align: center;">
                            <td><?= $no++ ?></td>
                            <td><?= $data['tanggal'] ?></td>
                            <td><?= $data['jumlah_pasien'] ?></td>
                            <td><?= $data['lelaki'] ?></td>
                            <td><?= $data['perempuan'] ?></td>
                            <td><?= $data['wb'] ?></td>
                            <td><?= $data['prc'] ?></td>
                            <td><?= $data['golda_a'] ?></td>
                            <td><?= $data['golda_b'] ?></td>
                            <td><?= $data['golda_ab'] ?></td>
                            <td><?= $data['golda_o'] ?></td>
                            <td><?= $data['jumlah_crossmatch'] ?></td>
                            <td><?= $data['phlebotomy'] ?></td>
                            <td><?= $data['apheresis'] ?></td>
                            <td><?= $data['coombtes'] ?></td>
                            <td><?= $data['cek_golda'] ?></td>
                            <td><?= $data['total_pemeriksaan'] ?></td>
                          </tr>
                          <?php
                            $total_pasien += $data['jumlah_pasien'];
                            $total_lelaki += $data['lelaki'];
                            $total_perempuan += $data['perempuan'];
                            $total_wb += $data['wb'];
                            $total_prc += $data['prc'];
                            $total_golda_a += $data['golda_a'];
                            $total_golda_b += $data['golda_b'];
                            $total_golda_ab += $data['golda_ab'];
                            $total_golda_o += $data['golda_o'];
                            $total_crossmatch += $data['jumlah_crossmatch'];
                            $total_phlebotomy += $data['phlebotomy'];
                            $total_apheresis += $data['apheresis'];
                            $total_coombtes += $data['coombtes'];
                            $total_golda += $data['cek_golda'];
                            $total_pemeriksaan += $data['total_pemeriksaan'];
                            endwhile;
                          ?>
                        </tbody>
                        <tfoot>
                            <tr style="text-align: center;">
                                <th colspan="2">Total</th>
                                <th><?= $total_pasien ?></th>
                                <th><?= $total_lelaki ?></th>
                                <th><?= $total_perempuan ?></th>
                                <th><?= $total_wb ?></th>
                                <th><?= $total_prc ?></th>
                                <th><?= $total_golda_a ?></th>
                                <th><?= $total_golda_b ?></th>
                                <th><?= $total_golda_ab ?></th>
                                <th><?= $total_golda_o ?></th>
                                <th><?= $total_crossmatch ?></th>
                                <th><?= $total_phlebotomy ?></th>
                                <th><?= $total_apheresis ?></th>
                                <th><?= $total_coombtes ?></th>
                                <th><?= $total_golda ?></th>
                                <th><?= $total_pemeriksaan ?></th>
                            </tr>
                        </tfoot>
                      </table>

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

