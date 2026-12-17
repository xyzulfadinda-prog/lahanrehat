
<?php
$data_pemilik = $db->show("pemilik_lahan");

if($_GET['id']){
    $id = $_GET['id'];
    $d = $db->get("lahan",[
        'id_lahan' => $id
    ]);
}

if($_POST['csimpan']){
    $tkode = $_POST['tkode'];
    $tpemilik = $_POST['tpemilik'];
    $tlokasi = $_POST['tlokasi'];
    $tkoordinat = $_POST['tkoordinat'];
    $tluas = $_POST['tluas'];
    $tdeskripsi = $_POST['tdeskripsi'];
    $tkondisi = $_POST['tkondisi'];
    $tair = $_POST['tair'];
    $takses = $_POST['takses'];
    $tharga6 = $_POST['tharga6'];
    $tharga1 = $_POST['tharga1'];

    $tfoto = $_FILES['tfoto']['name'];

    if($tfoto!=""){
        $tfoto = time()."_".$tfoto;
        move_uploaded_file($_FILES['tfoto']['tmp_name'], "../assets/img/".$tfoto);
    }else{
        if($_GET['id']){
            $tfoto = $d['foto_lahan'];
        }else{
            $tfoto = "";
        }
    }

    if($_GET['id']){
        $db->save("lahan",[
            'kode_lahan' => $tkode,
            'id_pemilik' => $tpemilik,
            'lokasi' => $tlokasi,
            'koordinat' => $tkoordinat,
            'luas_lahan' => $tluas,
            'deskripsi' => $tdeskripsi,
            'kondisi_tanah' => $tkondisi,
            'sumber_air' => $tair,
            'akses_jalan' => $takses,
            'foto_lahan' => $tfoto,
            'harga_6_bulan' => $tharga6,
            'harga_1_tahun' => $tharga1
        ],[
            'id_lahan' => $_GET['id']
        ]);
        echo "<script>alert('Data Lahan Berhasil Diubah!');</script>";
    }else{
        $db->insert("lahan",[
            'kode_lahan' => $tkode,
            'id_pemilik' => $tpemilik,
            'lokasi' => $tlokasi,
            'koordinat' => $tkoordinat,
            'luas_lahan' => $tluas,
            'deskripsi' => $tdeskripsi,
            'kondisi_tanah' => $tkondisi,
            'sumber_air' => $tair,
            'akses_jalan' => $takses,
            'foto_lahan' => $tfoto,
            'harga_6_bulan' => $tharga6,
            'harga_1_tahun' => $tharga1
        ]);
        echo "<script>alert('Data Lahan Berhasil Disimpan!');</script>";
    }

    echo "<script>window.location.assign('./?page=lahan');</script>";
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <?php if($_GET['id']){ echo "Edit Lahan"; }else{ echo "Tambah Lahan"; } ?>
        </h3>
      </div>

      <div class="card-body">
        <form method="post" enctype="multipart/form-data">

          <div class="form-group">
            <label>Kode Lahan</label>
            <input type="text" name="tkode" class="form-control" value="<?php echo $d['kode_lahan']; ?>" required>
          </div>

          <div class="form-group">
            <label>Nama Pemilik</label>
            <select name="tpemilik" class="form-select" required>
              <option value="">Pilih Pemilik</option>
              <?php foreach($data_pemilik as $p){ ?>
                <option value="<?php echo $p['id_pemilik']; ?>" <?php if($d['id_pemilik']==$p['id_pemilik']){ echo "selected"; } ?>>
                  <?php echo $p['nama_pemilik']; ?>
                </option>
              <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="tlokasi" class="form-control" value="<?php echo $d['lokasi']; ?>" required>
          </div>

          <div class="form-group">
            <label>Koordinat</label>
            <input type="text" name="tkoordinat" class="form-control" value="<?php echo $d['koordinat']; ?>">
          </div>

          <div class="form-group">
            <label>Luas Lahan (m²)</label>
            <input type="number" name="tluas" class="form-control" value="<?php echo $d['luas_lahan']; ?>" required>
          </div>

          <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="tdeskripsi" class="form-control"><?php echo $d['deskripsi']; ?></textarea>
          </div>

          <div class="form-group">
            <label>Kondisi Tanah</label>
            <input type="text" name="tkondisi" class="form-control" value="<?php echo $d['kondisi_tanah']; ?>" required>
          </div>

          <div class="form-group">
            <label>Sumber Air</label>
            <input type="text" name="tair" class="form-control" value="<?php echo $d['sumber_air']; ?>" required>
          </div>

          <div class="form-group">
            <label>Akses Jalan</label>
            <input type="text" name="takses" class="form-control" value="<?php echo $d['akses_jalan']; ?>" required>
          </div>

          <div class="form-group">
            <label>Foto Lahan</label>
            <input type="file" name="tfoto" class="form-control" accept="image/*">

            <?php if($_GET['id'] && $d['foto_lahan']!=""){ ?>
              <p class="mt-2">Foto saat ini:</p>
              <img src="../assets/img/<?php echo $d['foto_lahan']; ?>" width="200">
            <?php } ?>
          </div>

          <div class="form-group">
            <label>Harga Sewa 6 Bulan</label>
            <input type="number" name="tharga6" class="form-control" value="<?php echo $d['harga_6_bulan']; ?>" required>
          </div>

          <div class="form-group">
            <label>Harga Sewa 1 Tahun</label>
            <input type="number" name="tharga1" class="form-control" value="<?php echo $d['harga_1_tahun']; ?>" required>
          </div>

          <button type="submit" name="csimpan" value="1" class="btn btn-primary">Simpan</button>
          <a href="./?page=lahan" class="btn btn-secondary">Kembali</a>

        </form>
      </div>
    </div>
  </div>
</div>
