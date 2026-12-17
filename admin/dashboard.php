
<?php
// Menghitung jumlah data
$total_pemilik = count($db->show("pemilik_lahan"));
$total_lahan = count($db->show("lahan"));
$total_penggarap = $db->countWhere("users", [
  'role' => 'penggarap'
]);
$total_pengajuan = count($db->show("pengajuan_sewa"));
$total_pembayaran = count($db->show("pembayaran"));
$total_penyewaan = count($db->show("penyewaan"));
?>

<div class="row">

  <!-- Total Pemilik -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-primary">
      <div class="inner">
        <h3><?php echo $total_pemilik; ?></h3>
        <p>Total Pemilik Lahan</p>
      </div>
      <div class="small-box-icon">
        <i class="bi bi-person"></i>
      </div>
    </div>
  </div>

  <!-- Total Lahan -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-success">
      <div class="inner">
        <h3><?php echo $total_lahan; ?></h3>
        <p>Total Data Lahan</p>
      </div>
      <div class="small-box-icon">
        <i class="bi bi-tree"></i>
      </div>
    </div>
  </div>

  <!-- Total Penggarap -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-primary">
      <div class="inner">
        <h3><?php echo $total_penggarap; ?></h3>
        <p>Total Penggarap</p>
      </div>
      <div class="small-box-icon">
        <i class="bi bi-people"></i>
      </div>
    </div>
  </div>

  <!-- Total Pengajuan -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-success">
      <div class="inner">
        <h3><?php echo $total_pengajuan; ?></h3>
        <p>Total Pengajuan Sewa</p>
      </div>
      <div class="small-box-icon">
        <i class="bi bi-file-earmark-text"></i>
      </div>
    </div>
  </div>

  <!-- Total Pembayaran -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-primary">
      <div class="inner">
        <h3><?php echo $total_pembayaran; ?></h3>
        <p>Total Pembayaran</p>
      </div>
      <div class="small-box-icon">
        <i class="bi bi-wallet"></i>
      </div>
    </div>
  </div>

  <!-- Total Penyewaan -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-success">
      <div class="inner">
        <h3><?php echo $total_penyewaan; ?></h3>
        <p>Total Penyewaan</p>
      </div>
      <div class="small-box-icon">
        <i class="bi bi-calendar-check"></i>
      </div>
    </div>
  </div>

</div>
