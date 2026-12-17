
<?php
session_start();
error_reporting(0);
date_default_timezone_set("asia/jakarta");

if(!isset($_SESSION['penggarap'])){
  header("location: ../");
  exit;
}

$nama=$_SESSION['nama_lengkap'];
$hal = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

require_once '../config.php';
$db=new Database();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LAHANREHAT | Dashboard Penggarap</title>

  <meta name="theme-color" content="#1f4a36">

  <!-- Plugin pendukung (lokal) -->
  <link rel="stylesheet" href="../assets/plugins/overlayscrollbars/css/overlayscrollbars.min.css">
  <link rel="stylesheet" href="../assets/bootstrap-icons/bootstrap-icons.min.css">

  <!-- AdminLTE (sudah memuat gaya Bootstrap 5) -->
  <link rel="stylesheet" href="../assets/css/adminlte.css">

  <!-- Tema LAHANREHAT (selalu dimuat paling akhir) -->
  <link rel="stylesheet" href="../assets/css/lahanrehat.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

  <!-- Navbar -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#">
            <i class="bi bi-list"></i>
          </a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <span class="nav-link">
            <i class="bi bi-person-circle"></i>
            <span class="d-none d-sm-inline"><?php echo htmlspecialchars($nama); ?></span>
          </span>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
      <a href="./" class="brand-link text-decoration-none">
        <i class="bi bi-tree-fill"></i>
        <span class="brand-text fw-bold">LAHANREHAT</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" role="menu">

          <li class="nav-item">
            <a href="./" class="nav-link <?php if($hal=='dashboard'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-speedometer2"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-header">MENU PENGGARAP</li>

          <li class="nav-item">
            <a href="?page=cari-lahan" class="nav-link <?php if($hal=='cari-lahan' || $hal=='detail-lahan'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-geo-alt"></i>
              <p>Cari Lahan</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="./?page=cari-lahan" class="nav-link <?php if($hal=='ajukan-sewa'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-file-earmark-text"></i>
              <p>Pengajuan Sewa</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="?page=riwayat-pengajuan" class="nav-link <?php if($hal=='riwayat-pengajuan'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-clock-history"></i>
              <p>Riwayat Pengajuan</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="?page=pembayaran" class="nav-link <?php if($hal=='pembayaran'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-wallet2"></i>
              <p>Pembayaran</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="?page=riwayat-penyewaan" class="nav-link <?php if($hal=='riwayat-penyewaan'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-calendar-check"></i>
              <p>Riwayat Penyewaan</p>
            </a>
          </li>

          <li class="nav-header">AKUN</li>

          <li class="nav-item">
            <a href="../logout.php" class="nav-link text-danger">
              <i class="nav-icon bi bi-box-arrow-right"></i>
              <p>Logout</p>
            </a>
          </li>

        </ul>
              <!-- Versi aplikasi (bawah sidebar, seperti SIAKAD) -->
        <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
          <label style="color: white">Ver 1.0</label>
        </div>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="app-main">
    <?php require_once 'route.php'; ?>
  </main>

  <!-- Footer -->
  <footer class="app-footer">
    <strong>LAHANREHAT</strong>
    - Sistem Informasi Pengelolaan Penyewaan Lahan Kosong.
  </footer>

</div>

<!-- JavaScript (lokal) -->
<script src="../assets/plugins/overlayscrollbars/js/overlayscrollbars.browser.es6.min.js"></script>
<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
<script>
  // Scrollbar sidebar (dimatikan di HP agar tidak mengganggu sentuhan)
  document.addEventListener('DOMContentLoaded', function () {
    const sidebarWrapper = document.querySelector('.sidebar-wrapper');
    const isMobile = window.innerWidth <= 992;
    if (sidebarWrapper && window.OverlayScrollbarsGlobal && !isMobile) {
      OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
        scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
      });
    }
  });
</script>

</body>
</html>
