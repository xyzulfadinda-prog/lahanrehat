
<?php
$page='dashboard';

if(isset($_GET['page'])){
  $page=$_GET['page'];
}

switch($page){
  case 'dashboard':
    require_once 'dashboard.php';
    break;

  case 'cari-lahan':
    require_once 'cari-lahan.php';
    break;

  case 'detail-lahan':
    require_once 'detail-lahan.php';
    break;

  case 'ajukan-sewa':
    require_once 'ajukan-sewa.php';
    break;

  case 'riwayat-pengajuan':
    require_once 'riwayat-pengajuan.php';
    break;

  case 'pembayaran':
  require_once 'pembayaran.php';
  break;

  case 'riwayat-penyewaan':
  require_once 'riwayat-penyewaan.php';
  break;

  default:
    require_once 'dashboard.php';
    break;
}
?>
