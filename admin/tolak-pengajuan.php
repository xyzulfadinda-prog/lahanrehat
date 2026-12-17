
<?php

$id = $_GET['id'];

if(!empty($id)){
    $db->save("pengajuan_sewa",[
        'status_pengajuan' => 'ditolak',
        'tanggal_persetujuan' => date('Y-m-d H:i:s')
    ],[
        'id_pengajuan' => $id
    ]);

    echo "<script>window.location.assign('./?page=pengajuan');</script>";
}

?>
