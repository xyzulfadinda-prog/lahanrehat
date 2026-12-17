<?php
session_start();
error_reporting(0);
date_default_timezone_set("asia/jakarta");

if(!isset($_SESSION['admin'])){
  header("location: ../");
  exit;
}

require_once '../config.php';
$db=new Database();

// Judul halaman dan menu aktif (untuk header, breadcrumb, dan sidebar)
$hal = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

$judul = [
  'dashboard'   => 'Dashboard',
  'pemilik'     => 'Data Pemilik Lahan',
  'form-pemilik'=> 'Form Pemilik Lahan',
  'lahan'       => 'Data Lahan',
  'form-lahan'  => 'Form Lahan',
  'penggarap'   => 'Data Penggarap',
  'pengajuan'   => 'Pengajuan Sewa',
  'pembayaran'  => 'Pembayaran',
  'penyewaan'   => 'Data Penyewaan',
  'laporan'     => 'Laporan'
];
$judul_hal = isset($judul[$hal]) ? $judul[$hal] : 'Dashboard';

// halaman form / aksi ikut menyalakan menu induknya
$induk = [
  'form-pemilik'          => 'pemilik',
  'hapus-pemilik'         => 'pemilik',
  'form-lahan'            => 'lahan',
  'hapus-lahan'           => 'lahan',
  'hapus-penggarap'       => 'penggarap',
  'setujui-pengajuan'     => 'pengajuan',
  'tolak-pengajuan'       => 'pengajuan',
  'verifikasi-pembayaran' => 'pembayaran',
  'tolak-pembayaran'      => 'pembayaran',
  'serahkan-pembayaran'   => 'pembayaran',
  'selesaikan-penyewaan'  => 'penyewaan'
];
$aktif = isset($induk[$hal]) ? $induk[$hal] : $hal;
if(!isset($judul[$aktif])){ $aktif = 'dashboard'; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#1f4a36">
  <title>LAHANREHAT | <?php echo $judul_hal; ?></title>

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
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka menu">
            <i class="bi bi-list"></i>
          </a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <span class="nav-link">
            <i class="bi bi-person-circle"></i>
            <span class="d-none d-sm-inline">
              <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
            </span>
          </span>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../logout.php" aria-label="Keluar">
            <i class="bi bi-box-arrow-right"></i>
          </a>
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
      <nav class="mt-2" aria-label="Menu utama">
        <ul class="nav sidebar-menu flex-column" role="menu">

          <li class="nav-item">
            <a href="./?page=dashboard" class="nav-link <?php if($aktif=='dashboard'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-speedometer2"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-header">KELOLA DATA</li>

          <li class="nav-item">
            <a href="./?page=pemilik" class="nav-link <?php if($aktif=='pemilik'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-person"></i>
              <p>Data Pemilik Lahan</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="./?page=lahan" class="nav-link <?php if($aktif=='lahan'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-tree"></i>
              <p>Data Lahan</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="./?page=penggarap" class="nav-link <?php if($aktif=='penggarap'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-people"></i>
              <p>Data Penggarap</p>
            </a>
          </li>

          <li class="nav-header">TRANSAKSI</li>

          <li class="nav-item">
            <a href="./?page=pengajuan" class="nav-link <?php if($aktif=='pengajuan'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-file-earmark-text"></i>
              <p>Pengajuan Sewa</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="./?page=pembayaran" class="nav-link <?php if($aktif=='pembayaran'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-wallet2"></i>
              <p>Pembayaran</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="./?page=penyewaan" class="nav-link <?php if($aktif=='penyewaan'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-calendar-check"></i>
              <p>Data Penyewaan</p>
            </a>
          </li>

          <li class="nav-header">LAINNYA</li>

          <li class="nav-item">
            <a href="./?page=laporan" class="nav-link <?php if($aktif=='laporan'){ echo 'active'; } ?>">
              <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
              <p>Laporan</p>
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

    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6">
            <h1 class="mb-0 fs-3"><?php echo $judul_hal; ?></h1>
          </div>
          <div class="col-sm-6">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item"><a href="./?page=dashboard">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul_hal; ?></li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">

        <?php
          require_once 'route.php';
        ?>

      </div>
    </div>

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
