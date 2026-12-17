
<?php
$data_pembayaran = $db->show("pembayaran");
$data_penyewaan = $db->show("penyewaan");
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Laporan Pembayaran</h3>
      </div>
      <div class="card-body">
<div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Penggarap</th>
              <th>Lahan</th>
              <th>Jenis Pembayaran</th>
              <th>Jumlah Bayar</th>
              <th>Tanggal Bayar</th>
              <th>Status Verifikasi</th>
              <th>Status Penyerahan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($data_pembayaran as $d) {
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
                <td><?php echo $d['jenis_pembayaran']; ?></td>
                <td>Rp <?php echo number_format($d['jumlah_bayar'],0,',','.'); ?></td>
                <td><?php echo $d['tanggal_bayar']; ?></td>
                <td><span class="badge status-<?php echo $d['status_verifikasi']; ?>"><?php echo str_replace('_',' ',$d['status_verifikasi']); ?></span></td>
                <td><span class="badge status-<?php echo $d['status_penyerahan']; ?>"><?php echo str_replace('_',' ',$d['status_penyerahan']); ?></span></td>
              </tr>
            <?php } ?>

            <?php if (count($data_pembayaran) == 0) { ?>
              <tr>
                <td colspan="8" class="text-center">Belum ada data pembayaran.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
</div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Laporan Penyewaan</h3>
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
              </tr>
            <?php } ?>

            <?php if (count($data_penyewaan) == 0) { ?>
              <tr>
                <td colspan="8" class="text-center">Belum ada data penyewaan.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
</div>
      </div>
    </div>
  </div>
</div>
