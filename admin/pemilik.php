
<?php
$tcari=$_POST['tcari'];

if(empty($tcari)){
  $data_pemilik = $db->show("pemilik_lahan");
}else{
  $data_pemilik = $db->sql("select * from pemilik_lahan where nama_pemilik like '%$tcari%'");
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">

      <div class="card-header">
        <h3 class="card-title">Data Pemilik Lahan</h3>

        <div class="card-tools">
          <a href="./?page=form-pemilik" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Pemilik
          </a>
        </div>
      </div>

      <div class="card-body">
<form method="post" action="#">
        <div class="input-group mb-3">
          <input type="text" name="tcari" class="form-control" placeholder="cari nama pemilik"
          value="<?php echo $tcari; ?>">
          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
        </div>
      </form>
<div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Pemilik</th>
              <th>No. HP</th>
              <th>Alamat</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $no = 1;
            foreach ($data_pemilik as $d) {
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama_pemilik']; ?></td>
                <td><?php echo $d['no_hp']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                  <a href="./?page=form-pemilik&id=<?php echo $d['id_pemilik']; ?>" class="btn btn-warning btn-sm">
                    Edit
                  </a>

                  <a href="./?page=hapus-pemilik&id=<?php echo $d['id_pemilik']; ?>" onclick="return confirm('Apakah data akan dihapus?')" class="btn btn-danger btn-sm">
                    Hapus
                  </a>
                </td>
              </tr>
            <?php } ?>

            <?php if (count($data_pemilik) == 0) { ?>
              <tr>
                <td colspan="5" class="text-center"><?php
                if(empty($tcari)){
                  echo "Belum ada data pemilik lahan.";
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
