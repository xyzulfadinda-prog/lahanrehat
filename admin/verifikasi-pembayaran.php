<?php

$id = $_GET['id'];

if(!empty($id)){
    $p = $db->get("pembayaran",[
        'id_pembayaran' => $id
    ]);

    if($p['status_verifikasi'] == 'menunggu'){
        $db->save("pembayaran",[
            'status_verifikasi' => 'terverifikasi',
            'id_verifikator' => $_SESSION['id_user'],
            'tanggal_verifikasi' => date('Y-m-d H:i:s')
        ],[
            'id_pembayaran' => $id
        ]);

        // hitung total pembayaran yang sudah terverifikasi
        $pengajuan = $db->get("pengajuan_sewa",[
            'id_pengajuan' => $p['id_pengajuan']
        ]);

        $bayar = $db->getWhere("pembayaran",[
            'id_pengajuan' => $p['id_pengajuan'],
            'status_verifikasi' => 'terverifikasi'
        ]);

        $terbayar = 0;
        foreach($bayar as $b){
            $terbayar += $b['jumlah_bayar'];
        }

        $ada = $db->countWhere("penyewaan",[
            'id_pengajuan' => $p['id_pengajuan']
        ]);

        // jika sudah lunas, buat data penyewaan dan ubah status lahan
        if($terbayar >= $pengajuan['total_biaya'] && $ada == 0){
            if($pengajuan['durasi_sewa'] == '6_bulan'){
                $selesai = date('Y-m-d', strtotime($pengajuan['tanggal_mulai'].' +6 months'));
            }else{
                $selesai = date('Y-m-d', strtotime($pengajuan['tanggal_mulai'].' +1 year'));
            }

            $db->insert("penyewaan",[
                'id_pengajuan' => $p['id_pengajuan'],
                'tanggal_mulai' => $pengajuan['tanggal_mulai'],
                'tanggal_selesai' => $selesai,
                'total_biaya' => $pengajuan['total_biaya']
            ]);

            $db->save("lahan",[
                'status_lahan' => 'disewa'
            ],[
                'id_lahan' => $pengajuan['id_lahan']
            ]);
        }
    }

    echo "<script>window.location.assign('./?page=pembayaran');</script>";
}

?>
