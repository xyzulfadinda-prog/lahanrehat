
<?php
$id=$_GET['id'];

$d=$db->get("lahan", [
  'id_lahan' => $id
]);

if(empty($d) || $d['status_lahan']!="tersedia"){
    echo "<script>
        alert('Lahan tidak tersedia untuk disewa.');
        location='?page=cari-lahan';
    </script>";
    exit;
}

$total=0;
$durasi="";
$tanggal="";
$rencana="";
$sudah_hitung=false;
$pesan="";

if(isset($_POST['chitung'])){
    $durasi=$_POST['durasi_sewa'];
    $tanggal=$_POST['tanggal_mulai'];
    $rencana=$_POST['rencana_penggunaan'];

    if($durasi=="6_bulan"){
        $total=$d['harga_6_bulan'];
    }else{
        $total=$d['harga_1_tahun'];
    }

    $sudah_hitung=true;
}

if(isset($_POST['csimpan'])){
    $tdurasi=$_POST['durasi_sewa'];
    $ttanggal=$_POST['tanggal_mulai'];
    $trencana=$_POST['rencana_penggunaan'];

    if($tdurasi=="" || $ttanggal=="" || $trencana==""){
        $pesan="Semua data harus diisi terlebih dahulu.";
    }else{
        if($tdurasi=="6_bulan"){
            $total=$d['harga_6_bulan'];
        }else{
            $total=$d['harga_1_tahun'];
        }

        $db->insert("pengajuan_sewa",[
            'id_user' => $_SESSION['id_user'],
            'id_lahan' => $id,
            'durasi_sewa' => $tdurasi,
            'tanggal_mulai' => $ttanggal,
            'rencana_penggunaan' => $trencana,
            'total_biaya' => $total
        ]);

        echo "<script>
            alert('Pengajuan sewa berhasil dikirim');
            location='?page=dashboard';
        </script>";
    }
}
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3>Ajukan Sewa</h3>
    <p class="text-secondary">
      Form pengajuan penyewaan lahan.
    </p>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Form Pengajuan Sewa</h3>
      </div>

      <div class="card-body">

        <?php if($pesan!=""){ ?>
          <div class="alert alert-danger">
            <?php echo $pesan; ?>
          </div>
        <?php } ?>

        <form method="POST">

          <div class="mb-3">
            <label class="form-label">Kode Lahan</label>
            <input type="text" class="form-control"
                   value="<?php echo $d['kode_lahan']; ?>" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Lokasi Lahan</label>
            <input type="text" class="form-control"
                   value="<?php echo $d['lokasi']; ?>" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Durasi Sewa</label>
            <select class="form-select" name="durasi_sewa" required>
              <option value="">Pilih Durasi</option>
              <option value="6_bulan" <?php if($durasi=="6_bulan"){echo "selected";} ?>>
                6 Bulan
              </option>
              <option value="1_tahun" <?php if($durasi=="1_tahun"){echo "selected";} ?>>
                1 Tahun
              </option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Tanggal Mulai Sewa</label>
            <input type="date" class="form-control"
                   name="tanggal_mulai"
                   value="<?php echo $tanggal; ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Rencana Penggunaan Lahan</label>
            <textarea class="form-control" name="rencana_penggunaan"
                      rows="3" required><?php echo $rencana; ?></textarea>
          </div>

          <button type="submit" name="chitung"
                  class="btn btn-info mb-3">
            Hitung Biaya
          </button>

          <div class="mb-3">
            <label class="form-label">Total Biaya</label>
            <input type="text" class="form-control"
                   value="<?php if($total>0){echo 'Rp '.number_format($total,0,',','.');}else{echo 'Belum dihitung';} ?>"
                   readonly>
          </div>

          <?php if($sudah_hitung){ ?>
            <button type="submit" name="csimpan" value="1"
                    class="btn btn-primary">
              Kirim Pengajuan
            </button>
          <?php } ?>

          <a href="?page=detail-lahan&id=<?php echo $d['id_lahan']; ?>"
             class="btn btn-secondary">
            Kembali
          </a>

        </form>

      </div>
    </div>

  </div>
</div>
