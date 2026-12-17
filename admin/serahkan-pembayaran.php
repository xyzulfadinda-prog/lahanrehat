
<?php
$id = $_GET['id'];

if(!empty($id)){
    $d = $db->get("pembayaran",[
        'id_pembayaran' => $id
    ]);
}

if($_POST['csimpan']){
    $ttanggal = $_POST['ttanggal'];
    $tcatatan = $_POST['tcatatan'];

    $db->save("pembayaran",[
        'status_penyerahan' => 'sudah_diserahkan',
        'tanggal_penyerahan' => $ttanggal,
        'catatan_penyerahan' => $tcatatan
    ],[
        'id_pembayaran' => $id
    ]);

    echo "<script>window.location.assign('./?page=pembayaran');</script>";
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Penyerahan Uang kepada Pemilik Lahan</h3>
      </div>
      <div class="card-body">
        <form method="post">
          <div class="form-group">
            <label>Tanggal Penyerahan</label>
            <input type="date" name="ttanggal" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Catatan Penyerahan</label>
            <textarea name="tcatatan" class="form-control" required></textarea>
          </div>
          <button type="submit" name="csimpan" value="1" class="btn btn-primary">Simpan</button>
          <a href="./?page=pembayaran" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</div>
