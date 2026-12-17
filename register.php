<?php
session_start();
error_reporting(0);
if($_POST['cregister']){
  $tnama=$_POST['tnama'];
  $tuser=$_POST['tuser'];
  $tpass=$_POST['tpass'];

  require_once 'config.php';

  $db=new Database();
  $ada=$db->countWhere("users",[
    'username'=>$tuser
  ]);

  if($ada>0){
    echo "<script>alert('Username Sudah Digunakan!');</script>";
  }else{
    $hash=md5($tpass);
    
    $db->insert("users",[
      'nama_lengkap'=>$tnama,
      'username'=>$tuser,
      'password'=>$hash,
      'role'=>'penggarap'
    ]);
    echo "<script>alert('Pendaftaran Berhasil! Silakan Login.');</script>";
    echo "<script>window.location.assign('login.php');</script>";
  }

}



?>


<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>LAHANREHAT | Register Page</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
        }
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#1f4a36" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="LAHANREHAT | Register Page" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="LAHANREHAT - Sistem Informasi Pendataan dan Penyewaan Lahan Kosong Berbasis Web Tingkat Desa."
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="./assets/plugins/overlayscrollbars/css/overlayscrollbars.min.css" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="./assets/bootstrap-icons/bootstrap-icons.min.css" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
    <link rel="stylesheet" href="./assets/css/lahanrehat.css" />
    <!--end::Required Plugin(AdminLTE)-->
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="register-page bg-success-subtle">
    <main class="register-box">
      <div class="card card-outline card-success shadow-lg rounded-3">
        <div class="card-header text-center py-3">
          <div class="mb-2">
            <span class="badge rounded-circle text-bg-success p-3 shadow-sm">
              <i class="bi bi-tree-fill fs-4"></i>
            </span>
          </div>
          <a href="./" class="h2 fw-bold text-decoration-none">
            LAHAN<span class="text-success">REHAT</span>
          </a>
          <p class="mb-0 text-secondary small mt-1">Pendaftaran Akun Penggarap Baru</p>
        </div>
        <div class="card-body register-card-body p-4">
          <p class="register-box-msg text-secondary pb-3">Buat akun untuk mulai menyewa lahan</p>

          <form action="#" method="post">
            <label class="visually-hidden" for="regNama">Nama Lengkap</label>
            <div class="input-group mb-3">
              <span class="input-group-text text-success">
                <i class="bi bi-person-badge"></i>
              </span>
              <input id="regNama" name="tnama" type="text" class="form-control" placeholder="Nama Lengkap" required />
            </div>
            <label class="visually-hidden" for="regUser">Username</label>
            <div class="input-group mb-3">
              <span class="input-group-text text-success">
                <i class="bi bi-person-fill"></i>
              </span>
              <input id="regUser" name="tuser" type="text" class="form-control" placeholder="Username" required />
            </div>
            <label class="visually-hidden" for="regPass">Password</label>
            <div class="input-group mb-3">
              <span class="input-group-text text-success">
                <i class="bi bi-lock-fill"></i>
              </span>
              <input
                name="tpass"
                id="regPass"
                type="password"
                class="form-control"
                placeholder="Password"
                required
              />
            </div>

            <div class="d-grid gap-2 mt-3">
              <input type="submit" class="btn btn-success fw-semibold py-2" name="cregister" value="Daftar Sekarang" />
            </div>
          </form>

          <hr class="my-3" />
          <p class="mb-0 text-center small">
            Sudah punya akun?
            <a href="login.php" class="text-success fw-semibold text-decoration-none">Masuk di sini</a>
          </p>
        </div>
        <!-- /.register-card-body -->
      </div>
    </main>
    <!-- /.register-box -->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="./assets/plugins/overlayscrollbars/js/overlayscrollbars.browser.es6.min.js"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="./assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="./assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->
  </body>
  <!--end::Body-->
</html>