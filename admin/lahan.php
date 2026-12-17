
<?php
$tcari=$_POST['tcari'];

if(empty($tcari)){
  $data_lahan = $db->show("lahan");
}else{
  $data_lahan = $db->sql("select * from lahan where kode_lahan like '%$tcari%' or lokasi like '%$tcari%'");
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">

      <div class="card-header">
        <h3 class="card-title">Data Lahan</h3>

        <div class="card-tools">
          <a href="./?page=form-lahan" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Lahan
          </a>
        </div>
      </div>

      <div class="card-body">
<form method="post" action="#">
        <div class="input-group mb-3">
          <input type="text" name="tcari" class="form-control" placeholder="cari kode atau lokasi lahan"
          value="<?php echo $tcari; ?>">
          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
        </div>
      </form>
<div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Lahan</th>
              <th>Lokasi</th>
              <th>Luas Lahan</th>
              <th>Kondisi Tanah</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $no = 1;
            foreach ($data_lahan as $d) {
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['kode_lahan']; ?></td>
                <td><?php echo $d['lokasi']; ?></td>
                <td><?php echo $d['luas_lahan']; ?> m²</td>
                <td><?php echo $d['kondisi_tanah']; ?></td>
                <td><span class="badge status-<?php echo $d['status_lahan']; ?>"><?php echo str_replace('_',' ',$d['status_lahan']); ?></span></td>
                <td>
                  <a href="./?page=form-lahan&id=<?php echo $d['id_lahan']; ?>" class="btn btn-warning btn-sm">
                    Edit
                  </a>

                  <a href="./?page=hapus-lahan&id=<?php echo $d['id_lahan']; ?>" onclick="return confirm('Apakah data akan dihapus?')" class="btn btn-danger btn-sm">
                    Hapus
                  </a>
                </td>
              </tr>
            <?php } ?>

            <?php if (count($data_lahan) == 0) { ?>
              <tr>
                <td colspan="7" class="text-center"><?php
                if(empty($tcari)){
                  echo "Belum ada data lahan.";
                }else{
                  echo "Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font>";
                }
                ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
</div>
      </div>

    </div>
  </div>
</div>
