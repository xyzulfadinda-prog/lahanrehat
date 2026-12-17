
<?php
$id = $_GET['id'];

if(!empty($id)){
    $d = $db->get("penyewaan",[
        'id_penyewaan' => $id
    ]);
}

if($_POST['csimpan']){
    $tkeputusan = $_POST['tkeputusan'];

    $pengajuan = $db->get("pengajuan_sewa",[
        'id_pengajuan' => $d['id_pengajuan']
    ]);

    $db->save("penyewaan",[
        'status_penyewaan' => 'selesai',
        'keputusan_akhir_lahan' => $tkeputusan
    ],[
        'id_penyewaan' => $id
    ]);

    $db->save("lahan",[
        'status_lahan' => $tkeputusan
    ],[
        'id_lahan' => $pengajuan['id_lahan']
    ]);

    echo "<script>window.location.assign('./?page=penyewaan');</script>";
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Selesaikan Penyewaan</h3>
      </div>
      <div class="card-body">
        <form method="post">
          <div class="form-group">
            <label>Keputusan Akhir Kondisi Lahan</label>
            <select name="tkeputusan" class="form-control" required>
              <option value="">Pilih Kondisi Lahan</option>
              <option value="tersedia">Tersedia</option>
              <option value="tidak_tersedia">Tidak Tersedia</option>
            </select>
          </div>
          <button type="submit" name="csimpan" value="1" class="btn btn-primary">Simpan</button>
          <a href="./?page=penyewaan" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</div>
