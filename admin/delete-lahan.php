<?php
$id = $_GET['id'];
if(!empty($id)){
    $ada = $db->countWhere("pengajuan_sewa",['id_lahan'=>$id]);
    if($ada>0){
        echo "<script>alert('Lahan tidak bisa dihapus karena sudah memiliki data pengajuan sewa.');</script>";
    }else{
        $db->del("lahan",['id_lahan'=>$id]);
    }
    echo "<script>window.location.assign('./?page=lahan');</script>";
}
?>
