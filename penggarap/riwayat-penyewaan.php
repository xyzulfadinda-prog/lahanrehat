<?php
$id_user = $_SESSION['id_user'];

$data = $db->sql("
    SELECT penyewaan.*, pengajuan_sewa.durasi_sewa, lahan.kode_lahan, lahan.lokasi
    FROM penyewaan
    JOIN pengajuan_sewa ON penyewaan.id_pengajuan = pengajuan_sewa.id_pengajuan
    JOIN lahan ON pengajuan_sewa.id_lahan = lahan.id_lahan
    WHERE pengajuan_sewa.id_user = '$id_user'
");
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3>Riwayat Penyewaan</h3>
    <p class="text-secondary">
      Daftar lahan yang sedang atau pernah Anda sewa.
    </p>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Riwayat Penyewaan</h3>
      </div>

      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Lahan</th>
              <th>Lokasi</th>
              <th>Durasi Sewa</th>
              <th>Tanggal Mulai</th>
              <th>Tanggal Selesai</th>
              <th>Total Biaya</th>
              <th>Status</th>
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
              <td><?php echo str_replace('_',' ',$d['durasi_sewa']); ?></td>
              <td><?php echo $d['tanggal_mulai']; ?></td>
              <td><?php echo $d['tanggal_selesai']; ?></td>
              <td>
                Rp <?php echo number_format($d['total_biaya'],0,',','.'); ?>
              </td>
              <td>
                <span class="badge status-<?php echo $d['status_penyewaan']; ?>"><?php echo $d['status_penyewaan']; ?></span>
              </td>
            </tr>
            <?php
            }
            ?>

            <?php if(count($data)==0){ ?>
            <tr>
              <td colspan="8" class="text-center">
                Belum ada riwayat penyewaan.
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
