
<?php
if($_GET['id']){
    $id = $_GET['id'];
    $d = $db->get("pemilik_lahan",[
        'id_pemilik' => $id
    ]);
}

if($_POST['csimpan']){
    $tnama = $_POST['tnama'];
    $tnohp = $_POST['tnohp'];
    $talamat = $_POST['talamat'];

    if($_GET['id']){
        $db->save("pemilik_lahan",[
            'nama_pemilik' => $tnama,
            'no_hp' => $tnohp,
            'alamat' => $talamat
        ],[
            'id_pemilik' => $_GET['id']
        ]);

        echo "<script>alert('Data Pemilik Berhasil Diubah!');</script>";
    }else{
        $db->insert("pemilik_lahan",[
            'nama_pemilik' => $tnama,
            'no_hp' => $tnohp,
            'alamat' => $talamat
        ]);

        echo "<script>alert('Data Pemilik Berhasil Disimpan!');</script>";
    }

    echo "<script>window.location.assign('./?page=pemilik');</script>";
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">

      <div class="card-header">
        <h3 class="card-title">
          <?php
          if($_GET['id']){
              echo "Edit Pemilik Lahan";
          }else{
              echo "Tambah Pemilik Lahan";
          }
          ?>
        </h3>
      </div>

      <div class="card-body">
        <form method="post">

          <div class="form-group">
            <label>Nama Pemilik</label>
            <input type="text" name="tnama" class="form-control"
              value="<?php echo $d['nama_pemilik']; ?>" required>
          </div>

          <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="tnohp" class="form-control"
              value="<?php echo $d['no_hp']; ?>" required>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="talamat" class="form-control" required><?php echo $d['alamat']; ?></textarea>
          </div>

          <button type="submit" name="csimpan" value="1" class="btn btn-primary">
            Simpan
          </button>

          <a href="./?page=pemilik" class="btn btn-secondary">
            Kembali
          </a>

        </form>
      </div>

    </div>
  </div>
</div>
