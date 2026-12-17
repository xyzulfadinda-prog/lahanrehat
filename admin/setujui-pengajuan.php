
<?php

$id = $_GET['id'];

if(!empty($id)){
    $d = $db->get("pengajuan_sewa",[
        'id_pengajuan' => $id
    ]);

    $db->save("pengajuan_sewa",[
        'status_pengajuan' => 'disetujui',
        'tanggal_persetujuan' => date('Y-m-d H:i:s')
    ],[
        'id_pengajuan' => $id
    ]);

    $db->save("lahan",[
        'status_lahan' => 'dipesan'
    ],[
        'id_lahan' => $d['id_lahan']
    ]);

    echo "<script>window.location.assign('./?page=pengajuan');</script>";
}

?>
