
<?php
$tcari=$_POST['tcari'];

if(empty($tcari)){
  $data = $db->sql("SELECT * FROM lahan WHERE status_lahan='tersedia'");
}else{
  $data = $db->sql("SELECT * FROM lahan WHERE status_lahan='tersedia' AND (kode_lahan LIKE '%$tcari%' OR lokasi LIKE '%$tcari%')");
}
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3>Cari Lahan</h3>
    <p class="text-secondary">
      Daftar lahan kosong yang tersedia untuk disewa.
    </p>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Lahan Tersedia</h3>
      </div>

      <div class="card-body table-responsive">
<form method="post" action="#">
        <div class="input-group mb-3">
          <input type="text" name="tcari" class="form-control" placeholder="cari kode atau lokasi lahan"
          value="<?php echo $tcari; ?>">
          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
        </div>
      </form>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Kode Lahan</th>
              <th>Lokasi</th>
              <th>Luas</th>
              <th>Kondisi Tanah</th>
              <th>Sumber Air</th>
              <th>Akses Jalan</th>
              <th>Harga 6 Bulan</th>
              <th>Harga 1 Tahun</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $no=1;
            foreach($data as $d){
            ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td>
                <?php if($d['foto_lahan']!=""){ ?>
                  <img src="../assets/img/<?php echo $d['foto_lahan']; ?>"
                       width="100">
                <?php }else{ ?>
                  Belum ada foto
                <?php } ?>
              </td>
              <td><?php echo $d['kode_lahan']; ?></td>
              <td><?php echo $d['lokasi']; ?></td>
              <td><?php echo $d['luas_lahan']; ?> m²</td>
              <td><?php echo $d['kondisi_tanah']; ?></td>
              <td><?php echo $d['sumber_air']; ?></td>
              <td><?php echo $d['akses_jalan']; ?></td>
              <td>Rp <?php echo number_format($d['harga_6_bulan'],0,',','.'); ?></td>
              <td>Rp <?php echo number_format($d['harga_1_tahun'],0,',','.'); ?></td>
              <td>
                <a href="?page=detail-lahan&id=<?php echo $d['id_lahan']; ?>"
                  class="btn btn-info btn-sm">
                  Detail
                </a>
              </td>
            </tr>
            <?php
            }
            ?>

            <?php if(count($data)==0){ ?>
            <tr>
              <td colspan="11" class="text-center">
                <?php
                if(empty($tcari)){
                  echo "Belum ada lahan yang tersedia.";
                }else{
                  echo "Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font>";
                }
                ?>
              </td>
            </tr>
            <?php } ?>
          </tbody>

        </table>
      </div>
    </div>

  </div>
</div>
