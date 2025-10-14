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
              <a href="home.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="top"
                data-bs-custom-class="custom-tooltip-danger" data-bs-title="Logout" style="color: red;">
                <i class="bi bi-power fs-4"></i>
              </a>
              <!-- <a href="#" data-bs-toggle="tooltip" data-bs-placement="top"
                data-bs-custom-class="custom-tooltip-warning" data-bs-title="Settings">
                <i class="bi bi-gear-fill fs-4"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end shadow">
                  <a class="dropdown-item d-flex align-items-center" href="home.php?logout=<?php echo $user_id; ?>" style="padding-left: 100px; color: red;">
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
              <li class="active current-page">
                <a href="#">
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
                <a href="home.php?logout=<?php echo $user_id; ?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip-danger" data-bs-title="Logout" class="d-flex p-2 border rounded-2" style="color: red;">
                  <i class="bi bi-power fs-4 lh-1"></i>
                </a>
                <!-- <a href="settings.html" data-bs-toggle="tooltip" data-bs-placement="left"
                  data-bs-custom-class="custom-tooltip-warning" data-bs-title="Settings"
                  class="d-flex p-2 border rounded-2">
                  <i class="bi bi-gear fs-4 lh-1"></i>
                </a> -->
                <!-- <div class="dropdown-menu dropdown-menu-end shadow">
                  <a class="dropdown-item d-flex align-items-center" href="profile.html"><i
                      class="bi bi-person fs-4 me-2"></i>Profile</a>
                  <a class="dropdown-item d-flex align-items-center" style="color: red;" href="home.php?logout=<?php echo $user_id; ?>"><i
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
              <li class="breadcrumb-item" aria-current="page">Dashboard</li>
            </ol>
          </div>
          <div class="app-body">
          <?php
            $query_crossmatch = "SELECT COUNT(*) as nama_pasien FROM tbl_crossmatch";
            $query_coombtes = "SELECT COUNT(*) as nama_pasien FROM tbl_coombtes";
            $query_apheresis = "SELECT COUNT(*) as nama_pasien FROM tbl_apheresis";
            $query_cekgolda = "SELECT COUNT(*) as nama_pasien FROM tbl_golda";
            $query_phlebotomy = "SELECT COUNT(*) as nama_pasien FROM tbl_phlebotomy";
            $query_evidence = "SELECT SUM(harga_satuan * jumlah_kirim) as total FROM tbl_evidence";

            $crossmatch_result = $koneksi->query($query_crossmatch)->fetch_assoc();
            $coombtes_result = $koneksi->query($query_coombtes)->fetch_assoc();
            $apheresis_result = $koneksi->query($query_apheresis)->fetch_assoc();
            $cekgolda_result = $koneksi->query($query_cekgolda)->fetch_assoc();
            $phlebotomy_result = $koneksi->query($query_phlebotomy)->fetch_assoc();
            $evidence_result = $koneksi->query($query_evidence)->fetch_assoc();

            $crossmatch_count = $crossmatch_result['nama_pasien'];
            $coombtes_count = $coombtes_result['nama_pasien'];
            $apheresis_count = $apheresis_result['nama_pasien'];
            $cekgolda_count = $cekgolda_result['nama_pasien'];
            $phlebotomy_count = $phlebotomy_result['nama_pasien'];
            $evidence_count = $evidence_result['total'];
          ?>
            <div class="row">
              <div class="col-xxl-3 col-sm-6 col-12">
                <div class="card mb-4 shadow-sm" style="border: 1px solid var(--bs-primary);">
                  <div class="card-body d-flex align-items-center p-0">
                    <div class="p-4">
                      <i class="bi bi-heart-pulse-fill fs-1 lh-1 text-danger"></i>
                    </div>
                    <div class="py-4">
                      <h5 class="text-primary fw-light m-0">Crossmatch</h5>
                      <h1 class="text-primary m-0"><?= $crossmatch_count ?></h1>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xxl-3 col-sm-6 col-12">
                <div class="card mb-4 shadow-sm" style="border: 1px solid var(--bs-primary);">
                  <div class="card-body d-flex align-items-center p-0">
                    <div class="p-4">
                      <i class="bi bi-heart-pulse-fill fs-1 lh-1 text-danger"></i>
                    </div>
                    <div class="py-4">
                      <h5 class="text-primary fw-light m-0">Coomb's Tes</h5>
                      <h1 class="text-primary m-0"><?= $coombtes_count ?></h1>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xxl-3 col-sm-6 col-12">
                <div class="card mb-4 shadow-sm" style="border: 1px solid var(--bs-primary);">
                  <div class="card-body d-flex align-items-center p-0">
                    <div class="p-4">
                      <i class="bi bi-heart-pulse-fill fs-1 lh-1 text-danger"></i>
                    </div>
                    <div class="py-4">
                      <h5 class="text-primary fw-light m-0">Apheresis</h5>
                      <h1 class="text-primary m-0"><?= $apheresis_count ?></h1>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xxl-3 col-sm-6 col-12">
                <div class="card mb-4 shadow-sm" style="border: 1px solid var(--bs-primary);">
                  <div class="card-body d-flex align-items-center p-0">
                    <div class="p-4">
                      <i class="bi bi-heart-pulse-fill fs-1 lh-1 text-danger"></i>
                    </div>
                    <div class="py-4">
                      <h5 class="text-primary fw-light m-0">Cek Golongan Darah</h5>
                      <h1 class="text-primary m-0"><?= $cekgolda_count ?></h1>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xxl-3 col-sm-6 col-12">
                <div class="card mb-4 shadow-sm" style="border: 1px solid var(--bs-primary);">
                  <div class="card-body d-flex align-items-center p-0">
                    <div class="p-4">
                      <i class="bi bi-heart-pulse-fill fs-1 lh-1 text-danger"></i>
                    </div>
                    <div class="py-4">
                      <h5 class="text-primary fw-light m-0">Phlebotomy</h5>
                      <h1 class="text-primary m-0"><?= $phlebotomy_count ?></h1>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xxl-3 col-sm-6 col-12">
                <div class="card mb-4 shadow-sm" style="border: 1px solid var(--bs-primary);">
                  <div class="card-body d-flex align-items-center p-0" >
                    <div class="p-4">
                      <i class="bi bi-hospital-fill fs-1 lh-1 text-danger"></i>
                    </div>
                    <div class="py-4">
                      <h5 class="text-primary fw-light m-0">BAKHP & Reagensia</h5>
                      <h1 class="text-primary m-0"><?= $evidence_count ?></h1>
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
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.overlayScrollbars.min.js"></script>
    <script src="assets/js/custom-scrollbar.js"></script>
    <script src="assets/js/apexcharts.min.js"></script>
    <script src="assets/js/activity-report.js"></script>
    <script src="assets/js/deals.js"></script>
    <script src="assets/js/sparkline.js"></script>
    <script src="assets/js/sparkline2.js"></script>
    <script src="assets/js/raty.js"></script>
    <script src="assets/js/raty-custom.js"></script>
    <script src="assets/js/custom.js"></script>
  </body>
</html>

