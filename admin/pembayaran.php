
<?php
$data_pembayaran = $db->show("pembayaran");
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Pembayaran</h3>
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
              <th>Metode</th>
              <th>Jumlah Bayar</th>
              <th>Tanggal Bayar</th>
              <th>Bukti Transfer</th>
              <th>Status Verifikasi</th>
              <th>Status Penyerahan</th>
              <th>Aksi</th>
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
                <td><?php echo $d['metode_pembayaran']; ?></td>
                <td>Rp <?php echo number_format($d['jumlah_bayar'],0,',','.'); ?></td>
                <td><?php echo $d['tanggal_bayar']; ?></td>

                <td>
                  <?php if($d['bukti_transfer']!=""){ ?>
                    <img src="../assets/img/<?php echo $d['bukti_transfer']; ?>"
                         width="100"
                         class="img-fluid rounded"
                         role="button"
                         data-bs-toggle="modal"
                         data-bs-target="#modalBukti<?php echo $d['id_pembayaran']; ?>">
                  <?php }else{ ?>
                    Belum ada bukti
                  <?php } ?>
                </td>

                <td><span class="badge status-<?php echo $d['status_verifikasi']; ?>"><?php echo str_replace('_',' ',$d['status_verifikasi']); ?></span></td>
                <td><span class="badge status-<?php echo $d['status_penyerahan']; ?>"><?php echo str_replace('_',' ',$d['status_penyerahan']); ?></span></td>

                <td>
                  <?php if($d['status_verifikasi'] == 'menunggu'){ ?>
                    <a href="./?page=verifikasi-pembayaran&id=<?php echo $d['id_pembayaran']; ?>" class="btn btn-success btn-sm">Verifikasi</a>

                    <a href="./?page=tolak-pembayaran&id=<?php echo $d['id_pembayaran']; ?>" class="btn btn-danger btn-sm">Tolak</a>
                  <?php } ?>

                  <?php if($d['status_verifikasi'] == 'terverifikasi' && $d['status_penyerahan'] == 'belum_diserahkan'){ ?>
                    <a href="./?page=serahkan-pembayaran&id=<?php echo $d['id_pembayaran']; ?>" class="btn btn-primary btn-sm">Serahkan Uang</a>
                  <?php } ?>
                </td>
              </tr>

            <?php } ?>

            <?php if (count($data_pembayaran) == 0) { ?>
              <tr>
                <td colspan="11" class="text-center">Belum ada data pembayaran.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
</div>

        <?php foreach($data_pembayaran as $d){ ?>
          <?php if($d['bukti_transfer']!=""){ ?>

            <div class="modal fade" id="modalBukti<?php echo $d['id_pembayaran']; ?>" tabindex="-1">
              <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Bukti Transfer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>

                  <div class="modal-body text-center">
                    <img src="../assets/img/<?php echo $d['bukti_transfer']; ?>"
                         class="img-fluid">
                  </div>
                </div>
              </div>
            </div>

          <?php } ?>
        <?php } ?>

      </div>
    </div>
  </div>
</div>
