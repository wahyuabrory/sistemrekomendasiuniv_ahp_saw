<?php
session_start();
if (!isset($_SESSION['username'])) {
  echo "<script>alert('Anda Belum Login, Silahkan Login'); window.location = 'index.php';</script>";
}
session_write_close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>User</title>

  <link rel="icon" href="assets/img/icon.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="assets/css/main.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">

</head>
<style>
  body {
    font-family: "Verdana";
  }
</style>

<body id="page-top">

  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background: #167395">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" style="color: white">
        <div class="sidebar-brand-icon">
        </div>
        <div class="sidebar-brand-text mx-3">Sistem Pendukung Keputusan<sup></sup></div>
      </a>

      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item">
        <a class="nav-link" href="dashboard.php">
          <i class="fas fa-home"></i>
          <span>Home</span></a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="?url=bobot">
          <i class="fas fa-balance-scale"></i>
          <span>Pembobotan Kriteria</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true" aria-controls="collapsePages">
          <i class="fas fa-fw fa-file-alt"></i>
          <span>Data</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="?url=alternatif">Alternatif</a>
            <a class="collapse-item" href="?url=kriteria">Kriteria</a>
          </div>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
          <i class="fas fa-fw fa-dice-d20"></i>
          <span>Matriks</span>
        </a>
        <div id="collapseThree" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="?url=mtrxkeputusan">Keputusan</a>
            <a class="collapse-item" href="?url=mtrxternormalisasi">Ternormalisasi</a>
          </div>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="?url=nilaipreferensi">
          <i class="fas fa-trophy"></i>
          <span>Hasil Ranking SAW</span></a>
      </li>

            <hr class="sidebar-divider d-none d-md-block">

      <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
          <i class="fas fa-door-open"></i>
          <span>Keluar</span></a>
      </li>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">

      <div id="content">

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <?php require 'routes/router.php'; ?>

        </div>
      </div>
    </div>
  </div>

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
      <div class="modal-header" style="background: linear-gradient(135deg, #167395 0%, #0d4f66 100%); border: none;">
        <h5 class="modal-title" id="logoutModalLabel" style="font-weight: bold; color: white;">Konfirmasi Logout</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 1;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 25px; text-align: center;">
        <p style="font-size: 1.1rem; color: #2c3e50; margin-bottom: 25px;">Apakah Anda yakin ingin keluar dari sistem?</p>
        <a href="logout.php" class="btn" style="background: linear-gradient(135deg, #167395 0%, #0d4f66 100%); color: white; padding: 10px 30px; border-radius: 25px; font-weight: 600; margin-right: 10px;">Ya</a>
        <button type="button" class="btn" data-dismiss="modal" style="background: #6c757d; color: white; padding: 10px 30px; border-radius: 25px; font-weight: 600;">Batal</button>
      </div>
    </div>
  </div>
</div>


  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="assets/js/main.js"></script>

</body>

</html>