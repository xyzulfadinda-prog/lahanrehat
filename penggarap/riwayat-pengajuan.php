
<?php
$data = $db->sql("SELECT pengajuan_sewa.*, lahan.kode_lahan, lahan.lokasi
                  FROM pengajuan_sewa
                  JOIN lahan ON pengajuan_sewa.id_lahan = lahan.id_lahan
                  WHERE pengajuan_sewa.id_user = '".$_SESSION['id_user']."'");
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3>Riwayat Pengajuan</h3>
    <p class="text-secondary">
      Daftar pengajuan sewa lahan yang pernah dikirim.
    </p>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Pengajuan Sewa</h3>
      </div>

      <div class="card-body">
<div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Lahan</th>
              <th>Lokasi</th>
              <th>Durasi Sewa</th>
              <th>Tanggal Mulai</th>
              <th>Total Biaya</th>
              <th>Status Pengajuan</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $no=1;
            foreach($data as $d){
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['kode_lahan']; ?></td>
                <td><?php echo $d['lokasi']; ?></td>
                <td>
                  <?php
                  if($d['durasi_sewa']=="6_bulan"){
                    echo "6 Bulan";
                  }else{
                    echo "1 Tahun";
                  }
                  ?>
                </td>
                <td><?php echo $d['tanggal_mulai']; ?></td>
                <td>Rp <?php echo number_format($d['total_biaya'],0,',','.'); ?></td>
                <td><span class="badge status-<?php echo $d['status_pengajuan']; ?>"><?php echo str_replace('_',' ',$d['status_pengajuan']); ?></span></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
</div>
      </div>
    </div>

  </div>
</div>
