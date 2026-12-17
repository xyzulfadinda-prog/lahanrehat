
<?php
$data_pengajuan = $db->show("pengajuan_sewa");
?>

<div class="row">
  <div class="col-12">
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
              <th>Nama Penggarap</th>
              <th>Lahan</th>
              <th>Durasi Sewa</th>
              <th>Tanggal Mulai</th>
              <th>Total Biaya</th>
              <th>Tanggal Pengajuan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($data_pengajuan as $d) {
                $penggarap = $db->get("users",[
                    'id_user' => $d['id_user']
                ]);

                $lahan = $db->get("lahan",[
                    'id_lahan' => $d['id_lahan']
                ]);
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $penggarap['nama_lengkap']; ?></td>
                <td><?php echo $lahan['kode_lahan']; ?></td>
                <td><?php echo $d['durasi_sewa']; ?></td>
                <td><?php echo $d['tanggal_mulai']; ?></td>
                <td>Rp <?php echo number_format($d['total_biaya'],0,',','.'); ?></td>
                <td><?php echo $d['tanggal_pengajuan']; ?></td>
                <td><span class="badge status-<?php echo $d['status_pengajuan']; ?>"><?php echo str_replace('_',' ',$d['status_pengajuan']); ?></span></td>
                <td>
                  <?php if($d['status_pengajuan'] == 'menunggu_persetujuan'){ ?>
                    <a href="./?page=setujui-pengajuan&id=<?php echo $d['id_pengajuan']; ?>" class="btn btn-success btn-sm">Setujui</a>
                    <a href="./?page=tolak-pengajuan&id=<?php echo $d['id_pengajuan']; ?>" class="btn btn-danger btn-sm">Tolak</a>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>

            <?php if (count($data_pengajuan) == 0) { ?>
              <tr>
                <td colspan="9" class="text-center">Belum ada pengajuan sewa.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
</div>
      </div>
    </div>
  </div>
</div>
