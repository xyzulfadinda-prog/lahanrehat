
<?php
$tcari=$_POST['tcari'];

if(empty($tcari)){
  $data_penggarap = $db->getWhere("users",[
      'role' => 'penggarap'
  ]);
}else{
  $data_penggarap = $db->sql("select * from users where role='penggarap' and nama_lengkap like '%$tcari%'");
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Penggarap</h3>
      </div>
      <div class="card-body">
<form method="post" action="#">
        <div class="input-group mb-3">
          <input type="text" name="tcari" class="form-control" placeholder="cari nama penggarap"
          value="<?php echo $tcari; ?>">
          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
        </div>
      </form>
<div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Lengkap</th>
              <th>Username</th>
              <th>Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($data_penggarap as $d) {
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama_lengkap']; ?></td>
                <td><?php echo $d['username']; ?></td>
                <td><?php echo $d['role']; ?></td>
                <td>
                  <a href="./?page=hapus-penggarap&id=<?php echo $d['id_user']; ?>" onclick="return confirm('Apakah data akan dihapus?')" class="btn btn-danger btn-sm">Hapus</a>
                </td>
              </tr>
            <?php } ?>

            <?php if (count($data_penggarap) == 0) { ?>
              <tr>
                <td colspan="5" class="text-center"><?php
                if(empty($tcari)){
                  echo "Belum ada data penggarap.";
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
