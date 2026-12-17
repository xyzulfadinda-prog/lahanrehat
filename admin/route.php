
<?php
$page='dashboard';

if(isset($_GET['page'])){
  $page=$_GET['page'];
}

switch($page){

  case 'dashboard':
    require_once 'dashboard.php';
    break;

  case 'pemilik':
    require_once 'pemilik.php';
    break;

  case 'form-pemilik':
    require_once 'form-pemilik.php';
    break;

  case 'hapus-pemilik':
    require_once 'delete-pemilik.php';
    break;

  case 'lahan':
    require_once 'lahan.php';
    break;

  case 'form-lahan':
    require_once 'form-lahan.php';
    break;

  case 'hapus-lahan':
    require_once 'delete-lahan.php';
    break;

  case 'penggarap':
    require_once 'penggarap.php';
    break;

  case 'hapus-penggarap':
    require_once 'delete-penggarap.php';
    break;

  case 'pengajuan':
    require_once 'pengajuan.php';
    break;

  case 'setujui-pengajuan':
    require_once 'setujui-pengajuan.php';
    break;

  case 'tolak-pengajuan':
    require_once 'tolak-pengajuan.php';
    break;

  case 'pembayaran':
    require_once 'pembayaran.php';
    break;

  case 'verifikasi-pembayaran':
    require_once 'verifikasi-pembayaran.php';
    break;

  case 'tolak-pembayaran':
    require_once 'tolak-pembayaran.php';
    break;

  case 'serahkan-pembayaran':
    require_once 'serahkan-pembayaran.php';
    break;

  case 'penyewaan':
    require_once 'penyewaan.php';
    break;

  case 'selesaikan-penyewaan':
    require_once 'selesaikan-penyewaan.php';
    break;

  case 'laporan':
    require_once 'laporan.php';
    break;

  default:
    require_once 'dashboard.php';
    break;
}
?>
