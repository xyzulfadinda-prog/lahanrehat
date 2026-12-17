
<?php
$id=$_GET['id'];

$d=$db->get("lahan", [
  'id_lahan' => $id
]);
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3>Detail Lahan</h3>
    <p class="text-secondary">
      Informasi lengkap lahan yang tersedia.
    </p>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Informasi Lahan</h3>
      </div>

      <div class="card-body">

        <?php if($d['foto_lahan']!=""){ ?>
          <div class="mb-3">
            <label class="form-label">Foto Lahan</label>
            <br>
            <img src="../assets/img/<?php echo $d['foto_lahan']; ?>"
                 class="img-fluid rounded" style="max-width:350px; width:100%;" role="button"
                 data-bs-toggle="modal"
                 data-bs-target="#modalFoto">
          </div>

          <div class="modal fade" id="modalFoto" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Foto Lahan</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                  <img src="../assets/img/<?php echo $d['foto_lahan']; ?>"
                       class="img-fluid">
                </div>
              </div>
            </div>
          </div>
        <?php } ?>

        <div class="mb-3">
          <label class="form-label">Lokasi Lahan di Google Maps</label>
          <br>

          <div style="width:100%; max-width:700px;">
            <iframe
              src="https://www.google.com/maps?q=<?php echo urlencode($d['koordinat']); ?>&output=embed"
              width="100%"
              height="300"
              style="border:0; max-width:100%;"
              allowfullscreen=""
              loading="lazy">
            </iframe>
          </div>

          <a href="https://www.google.com/maps?q=<?php echo urlencode($d['koordinat']); ?>"
             target="_blank"
             class="btn btn-primary btn-sm mt-2">
            Buka di Google Maps
          </a>
        </div>

        <div style="width:100%; max-width:700px;">
<div class="table-responsive">
          <table class="table table-bordered">
            <tr>
              <th>Kode Lahan</th>
              <td><?php echo $d['kode_lahan']; ?></td>
            </tr>
            <tr>
              <th>Lokasi</th>
              <td><?php echo $d['lokasi']; ?></td>
            </tr>
            <tr>
              <th>Koordinat</th>
              <td><?php echo $d['koordinat']; ?></td>
            </tr>
            <tr>
              <th>Luas Lahan</th>
              <td><?php echo $d['luas_lahan']; ?> m²</td>
            </tr>
            <tr>
              <th>Deskripsi</th>
              <td><?php echo $d['deskripsi']; ?></td>
            </tr>
            <tr>
              <th>Kondisi Tanah</th>
              <td><?php echo $d['kondisi_tanah']; ?></td>
            </tr>
            <tr>
              <th>Sumber Air</th>
              <td><?php echo $d['sumber_air']; ?></td>
            </tr>
            <tr>
              <th>Akses Jalan</th>
              <td><?php echo $d['akses_jalan']; ?></td>
            </tr>
            <tr>
              <th>Harga 6 Bulan</th>
              <td>Rp <?php echo number_format($d['harga_6_bulan'],0,',','.'); ?></td>
            </tr>
            <tr>
              <th>Harga 1 Tahun</th>
              <td>Rp <?php echo number_format($d['harga_1_tahun'],0,',','.'); ?></td>
            </tr>
          </table>
</div>
        </div>

        <a href="?page=ajukan-sewa&id=<?php echo $d['id_lahan']; ?>"
           class="btn btn-success">
          Ajukan Sewa
        </a>

        <a href="?page=cari-lahan" class="btn btn-secondary">
          Kembali
        </a>

      </div>
    </div>

  </div>
</div>
