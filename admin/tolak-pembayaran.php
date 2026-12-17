
<?php
$id = $_GET['id'];

if(!empty($id)){
    $d = $db->get("pembayaran",[
        'id_pembayaran' => $id
    ]);
}

if($_POST['csimpan']){
    $tcatatan = $_POST['tcatatan'];

    $db->save("pembayaran",[
        'status_verifikasi' => 'ditolak',
        'id_verifikator' => $_SESSION['id_user'],
        'tanggal_verifikasi' => date('Y-m-d H:i:s'),
        'catatan_verifikasi' => $tcatatan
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
        <h3 class="card-title">Tolak Pembayaran</h3>
      </div>
      <div class="card-body">
        <form method="post">
          <div class="form-group">
            <label>Alasan Penolakan</label>
            <textarea name="tcatatan" class="form-control" required></textarea>
          </div>
          <button type="submit" name="csimpan" value="1" class="btn btn-danger">Simpan</button>
          <a href="./?page=pembayaran" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</div>
