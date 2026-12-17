
<?php
// Menghitung jumlah lahan tersedia
$total_lahan = $db->countWhere("lahan", [
  'status_lahan' => 'tersedia'
]);

// Menghitung jumlah pengajuan milik Penggarap
$total_pengajuan = $db->countWhere("pengajuan_sewa", [
  'id_user' => $_SESSION['id_user']
]);
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-1">Dashboard Penggarap</h3>
    <p class="text-secondary">
      Selamat datang di Sistem Informasi LAHANREHAT.
    </p>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card card-success card-outline">
      <div class="card-body">
        <h4>
          Halo, <?php echo htmlspecialchars($nama); ?>!
        </h4>

        <p class="mb-0">
          Selamat datang di LAHANREHAT.
          Temukan dan ajukan penyewaan lahan kosong
          untuk dimanfaatkan menjadi lahan produktif.
        </p>
      </div>
    </div>

    <div class="row">

      <div class="col-lg-6 col-12">
        <div class="small-box text-bg-success">
          <div class="inner">
            <h3><?php echo $total_lahan; ?></h3>
            <p>Lahan Tersedia</p>
          </div>
          <div class="small-box-icon">
            <i class="bi bi-geo-alt"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-6 col-12">
        <div class="small-box text-bg-primary">
          <div class="inner">
            <h3><?php echo $total_pengajuan; ?></h3>
            <p>Pengajuan Sewa Saya</p>
          </div>
          <div class="small-box-icon">
            <i class="bi bi-file-earmark-text"></i>
          </div>
        </div>
      </div>

    </div>

  </div>
</div>
