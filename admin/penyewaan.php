
<?php
$data_penyewaan = $db->show("penyewaan");
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Penyewaan</h3>
      </div>
      <div class="card-body">
<div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Penggarap</th>
              <th>Lahan</th>
              <th>Tanggal Mulai</th>
              <th>Tanggal Selesai</th>
              <th>Total Biaya</th>
              <th>Status Penyewaan</th>
              <th>Keputusan Akhir Lahan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($data_penyewaan as $d) {
                $pengajuan = $db->get("pengajuan_sewa",[
                    'id_pengajuan' => $d['id_pengajuan']
                ]);

                $penggarap = $db->get("users",[
                    'id_user' => $pengajuan['id_user']
                ]);

                $lahan = $db->get("lahan",[
                    'id_lahan' => $pengajuan['id_lahan']
                ]);
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $penggarap['nama_lengkap']; ?></td>
                <td><?php echo $lahan['kode_lahan']; ?></td>
                <td><?php echo $d['tanggal_mulai']; ?></td>
                <td><?php echo $d['tanggal_selesai']; ?></td>
                <td>Rp <?php echo number_format($d['total_biaya'],0,',','.'); ?></td>
                <td><span class="badge status-<?php echo $d['status_penyewaan']; ?>"><?php echo str_replace('_',' ',$d['status_penyewaan']); ?></span></td>
                <td><span class="badge status-<?php echo $d['keputusan_akhir_lahan']; ?>"><?php echo str_replace('_',' ',$d['keputusan_akhir_lahan']); ?></span></td>
                <td>
                  <?php if($d['status_penyewaan'] == 'aktif'){ ?>
                    <a href="./?page=selesaikan-penyewaan&id=<?php echo $d['id_penyewaan']; ?>" class="btn btn-primary btn-sm">Selesaikan</a>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>

            <?php if (count($data_penyewaan) == 0) { ?>
              <tr>
                <td colspan="9" class="text-center">Belum ada data penyewaan.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
</div>
      </div>
    </div>
  </div>
</div>
