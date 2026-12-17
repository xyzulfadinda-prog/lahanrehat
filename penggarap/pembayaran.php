
<?php
if(isset($_POST['csimpan'])){
    $id=$_POST['id_pengajuan'];
    $jenis=$_POST['jenis_pembayaran'];
    $metode=$_POST['metode_pembayaran'];

    $cek=$db->sql("SELECT * FROM pengajuan_sewa
                   WHERE id_pengajuan='$id'
                   AND id_user='".$_SESSION['id_user']."'
                   AND status_pengajuan='disetujui'");

    if(count($cek)>0){
        $pengajuan=$cek[0];
        $total=$pengajuan['total_biaya'];

        $riwayat=$db->sql("SELECT * FROM pembayaran
                           WHERE id_pengajuan='$id'");

        $terbayar=0;
        $menunggu=false;

        foreach($riwayat as $r){
            if($r['status_verifikasi']=="terverifikasi"){
                $terbayar += $r['jumlah_bayar'];
            }

            if($r['status_verifikasi']=="menunggu"){
                $menunggu=true;
            }
        }

        if($menunggu){
            echo "<script>
                alert('Pembayaran sebelumnya masih menunggu verifikasi admin.');
                location='?page=pembayaran';
            </script>";
        }else{

            $jumlah=0;

            if($jenis=="dp" && $terbayar==0){
                $jumlah=$total*0.5;
            }elseif($jenis=="lunas" && $terbayar==0){
                $jumlah=$total;
            }elseif($jenis=="pelunasan" && $terbayar>0 && $terbayar<$total){
                $jumlah=$total-$terbayar;
            }

            if($jumlah>0){

                $tfoto="";

                if($metode=="transfer"){
                    if($_FILES['tbukti']['name']==""){
                        echo "<script>
                            alert('Silakan upload bukti transfer.');
                            location='?page=pembayaran';
                        </script>";
                        exit;
                    }

                    $tfoto=time()."_".$_FILES['tbukti']['name'];

                    move_uploaded_file(
                        $_FILES['tbukti']['tmp_name'],
                        "../assets/img/".$tfoto
                    );
                }

                $db->insert("pembayaran",[
                    'id_pengajuan' => $id,
                    'jenis_pembayaran' => $jenis,
                    'metode_pembayaran' => $metode,
                    'jumlah_bayar' => $jumlah,
                    'bukti_transfer' => $tfoto
                ]);

                echo "<script>
                    alert('Pembayaran berhasil dikirim dan menunggu verifikasi admin.');
                    location='?page=pembayaran';
                </script>";

            }else{
                echo "<script>
                    alert('Pilihan pembayaran tidak sesuai.');
                    location='?page=pembayaran';
                </script>";
            }
        }
    }
}

$data = $db->sql("SELECT pengajuan_sewa.*, lahan.kode_lahan, lahan.lokasi
                  FROM pengajuan_sewa
                  JOIN lahan ON pengajuan_sewa.id_lahan = lahan.id_lahan
                  WHERE pengajuan_sewa.id_user = '".$_SESSION['id_user']."'
                  AND pengajuan_sewa.status_pengajuan = 'disetujui'");
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3>Pembayaran</h3>
    <p class="text-secondary">
      Informasi pembayaran sewa lahan.
    </p>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar Pengajuan yang Disetujui</h3>
      </div>

      <div class="card-body">
<div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Lahan</th>
              <th>Lokasi</th>
              <th>Total Biaya</th>
              <th>Sudah Dibayar</th>
              <th>Sisa Pembayaran</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $no=1;
            foreach($data as $d){

                $riwayat=$db->sql("SELECT * FROM pembayaran
                                   WHERE id_pengajuan='".$d['id_pengajuan']."'");

                $terbayar=0;
                $menunggu=false;

                foreach($riwayat as $r){
                    if($r['status_verifikasi']=="terverifikasi"){
                        $terbayar += $r['jumlah_bayar'];
                    }

                    if($r['status_verifikasi']=="menunggu"){
                        $menunggu=true;
                    }
                }

                $sisa=$d['total_biaya']-$terbayar;
            ?>

              <tr>
                <td><?php echo $no++; ?></td>

                <td><?php echo $d['kode_lahan']; ?></td>

                <td><?php echo $d['lokasi']; ?></td>

                <td>
                  Rp <?php echo number_format($d['total_biaya'],0,',','.'); ?>
                </td>

                <td>
                  Rp <?php echo number_format($terbayar,0,',','.'); ?>
                </td>

                <td>
                  Rp <?php echo number_format($sisa,0,',','.'); ?>
                </td>

                <td>
                  <?php
                  if($menunggu){
                      echo "<span class='badge text-bg-warning'>Menunggu Verifikasi</span>";
                  }elseif($sisa<=0){
                      echo "<span class='badge text-bg-success'>Lunas</span>";
                  }elseif($terbayar>0){
                      echo "<span class='badge text-bg-info'>Belum Lunas</span>";
                  }else{
                      echo "<span class='badge text-bg-secondary'>Belum Bayar</span>";
                  }
                  ?>
                </td>

                <td>
                  <?php if(!$menunggu && $sisa>0){ ?>

                    <form method="POST" enctype="multipart/form-data">

                      <input type="hidden" name="id_pengajuan"
                             value="<?php echo $d['id_pengajuan']; ?>">

                      <select name="jenis_pembayaran" class="form-select mb-2" required>

                        <?php if($terbayar==0){ ?>
                          <option value="dp">DP (50%)</option>
                          <option value="lunas">Lunas (100%)</option>
                        <?php }else{ ?>
                          <option value="pelunasan">Pelunasan</option>
                        <?php } ?>

                      </select>

                      <select name="metode_pembayaran" class="form-select mb-2" required>
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                      </select>

                      <input type="file" name="tbukti"
                             class="form-control mb-2">

                      <button type="submit" name="csimpan"
                              class="btn btn-success btn-sm">
                        Bayar
                      </button>

                    </form>

                  <?php }elseif($menunggu){ ?>

                    Menunggu verifikasi admin.

                  <?php }else{ ?>

                    Pembayaran selesai.

                  <?php } ?>
                </td>
              </tr>

            <?php } ?>
          </tbody>
        </table>
</div>
      </div>
    </div>

  </div>
</div>
